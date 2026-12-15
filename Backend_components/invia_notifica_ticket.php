<?php

session_start();
require __DIR__ . '/config.php';

header('Content-Type: application/json; charset=utf-8');

use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;

if (empty($_SESSION['auth'])) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'Sessione non valida, effettuare il login']);
    exit;
}

if (!csrf_valido($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => 'Token di sicurezza non valido, ricaricare la pagina']);
    exit;
}

$phpmailer_dir = __DIR__ . '/PHPMailer/src/';

$required_files = [
    $phpmailer_dir . 'Exception.php',
    $phpmailer_dir . 'PHPMailer.php',
    $phpmailer_dir . 'SMTP.php',
];

foreach ($required_files as $file) {
    if (!is_file($file)) {
        http_response_code(500);

        echo json_encode([
            'status' => 'error',
            'message' => 'Libreria PHPMailer non disponibile.'
        ]);

        exit;
    }
}

require_once $phpmailer_dir . 'Exception.php';
require_once $phpmailer_dir . 'PHPMailer.php';
require_once $phpmailer_dir . 'SMTP.php';

$destinatari = json_decode($_POST['destinatari'] ?? '', true);
$subject = (string) ($_POST['subject'] ?? '');
$testo = (string) ($_POST['testo'] ?? '');

if (!is_array($destinatari) || count($destinatari) === 0) {
    http_response_code(400);

    echo json_encode([
        'status' => 'error',
        'message' => 'Nessun destinatario specificato.'
    ]);

    exit;
}

$inviate = 0;
$errori = [];

foreach ($destinatari as $dest) {
    if (!is_array($dest)) {
    $errori[] = 'Formato destinatario non valido.';
    continue;
}
    $nome_destinatario = trim((string) ($dest['nome'] ?? ''));
    $email = trim((string) ($dest['email'] ?? ''));

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errori[] = "Email non valida per '$nome_destinatario'.";
        continue;
    }

    try {
        $mail = new PHPMailer(true);

        // Usa mail() locale
        $mail->isMail();

        $mail->CharSet = 'UTF-8';
        $mail->setFrom(
            'gestionale@enjoyenergia.it',
            'Ticket creato'
        );

        $mail->addAddress($email, $nome_destinatario);
        $mail->Subject = $subject;
        $mail->Body = $testo;
        $mail->isHTML(false);

        $mail->send();

        $inviate++;

        error_log(
            "Email inviata a {$email} - Subject: {$subject}"
        );
    } catch (Exception $e) {
        error_log(
            "Errore PHPMailer per {$email}: {$e->getMessage()}"
        );

        $errori[] = "Errore invio a '$nome_destinatario': " . $e->getMessage();
    }
}

if ($inviate === 0) {
    http_response_code(500);

    echo json_encode([
        'status' => 'error',
        'message' => 'Nessuna email inviata.',
        'errori' => $errori
    ]);

    exit;
}

echo json_encode([
    'status' => 'ok',
    'inviate' => $inviate,
    'errori' => $errori
]);