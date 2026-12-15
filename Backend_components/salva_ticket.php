<?php
session_start();
require __DIR__ . '/config.php';

header('Content-Type: application/json; charset=utf-8');

if (empty($_SESSION['auth'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Sessione non valida, effettuare il login']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

if (!is_array($input)) {
    error_log('[salva_ticket] payload non valido: ' . file_get_contents('php://input'));
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Payload non valido']);
    exit;
}

if (!csrf_valido($input['csrf_token'] ?? null)) {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'Token di sicurezza non valido, ricaricare la pagina']);
    exit;
}

$titolo_ticket      = isset($input['titolo_ticket']) ? trim($input['titolo_ticket']) : '';
$descrizione_ticket = isset($input['descrizione_ticket']) ? trim($input['descrizione_ticket']) : '';
$data               = isset($input['data']) ? trim($input['data']) : '';
$remind_data        = isset($input['remind_data']) ? trim($input['remind_data']) : '';
$stato              = isset($input['stato']) ? trim($input['stato']) : '';
$destinazione       = isset($input['destinazione']) ? trim($input['destinazione']) : '';
$destinatari        = isset($input['destinatari']) ? trim($input['destinatari']) : '';
$gravita            = isset($input['gravita']) ? trim($input['gravita']) : '';
$risposte           = isset($input['risposte']) ? trim($input['risposte']) : '';
$mail_reminder      = isset($input['mail_reminder']) ? trim($input['mail_reminder']) : '';
$chiusura           = isset($input['chiusura']) ? trim($input['chiusura']) : '';

if ($titolo_ticket === '') {
    error_log('[salva_ticket] titolo_ticket mancante. Payload: ' . json_encode($input, JSON_UNESCAPED_UNICODE));
    http_response_code(422);
    echo json_encode(['success' => false, 'error' => 'titolo_ticket obbligatorio']);
    exit;
}

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    $stmt = $pdo->prepare(
        "INSERT INTO Tickets
            (titolo_ticket, descrizione_ticket, data, remind_data, stato, destinazione, destinatari, gravita, risposte, mail_reminder, chiusura)
         VALUES
            (:titolo_ticket, :descrizione_ticket, :data, :remind_data, :stato, :destinazione, :destinatari, :gravita, :risposte, :mail_reminder, :chiusura)"
    );

    $stmt->execute([
        ':titolo_ticket'      => $titolo_ticket,
        ':descrizione_ticket' => $descrizione_ticket,
        ':data'               => $data,
        ':remind_data'        => $remind_data,
        ':stato'              => $stato,
        ':destinazione'       => $destinazione,
        ':destinatari'        => $destinatari,
        ':gravita'            => $gravita,
        ':risposte'           => $risposte,
        ':mail_reminder'      => $mail_reminder,
        ':chiusura'           => $chiusura,
    ]);

    $newId = $pdo->lastInsertId();

    echo json_encode(['success' => true, 'ID' => $newId]);

} catch (PDOException $e) {
    error_log('[salva_ticket] Errore PDO: ' . $e->getMessage() . ' | Payload: ' . json_encode($input, JSON_UNESCAPED_UNICODE));
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Errore nel salvataggio del ticket']);
}
