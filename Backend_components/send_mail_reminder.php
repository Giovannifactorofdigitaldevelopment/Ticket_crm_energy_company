<?php
session_start();
require __DIR__ . '/config.php'; // credenziali DB (DB_HOST, DB_NAME, DB_USER, DB_PASS): file escluso da Git
header('Content-Type: application/json; charset=utf-8');

// solo utenti autenticati (stessa sessione usata da main071giova.php)
if (!isset($_SESSION["auth"]) || !$_SESSION["auth"]) {
	echo json_encode(["status" => "error", "message" => "Accesso negato."]);
	exit;
}

$id_ticket = isset($_POST['id_ticket']) ? (int)$_POST['id_ticket'] : 0;
$destinatari = isset($_POST['destinatari']) ? json_decode($_POST['destinatari'], true) : null;

if ($id_ticket <= 0 || !is_array($destinatari) || count($destinatari) === 0) {
	echo json_encode(["status" => "error", "message" => "Parametri non validi."]);
	exit;
}

$servername = DB_HOST;
$username = DB_USER;
$password = DB_PASS;
$dbname = DB_NAME;

try {
	$conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
	$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

	// titolo_ticket e descrizione_ticket vengono letti dal DB al momento dell'invio, non dal client
	$stmt = $conn->prepare("SELECT titolo_ticket, descrizione_ticket, remind_data FROM Tickets WHERE ID = :id");
	$stmt->execute([':id' => $id_ticket]);
	$ticket = $stmt->fetch(PDO::FETCH_ASSOC);

	if (!$ticket) {
		echo json_encode(["status" => "error", "message" => "Ticket non trovato."]);
		exit;
	}

	$titolo_ticket = (string)$ticket['titolo_ticket'];
	$descrizione_ticket = (string)$ticket['descrizione_ticket'];

	$oggetto = mb_encode_mimeheader("URGENTE: " . $titolo_ticket, "UTF-8");
	$corpo = $descrizione_ticket;
	$headers = "From: Enjoy CRM <noreply@enjoyenergia.it>\r\n" .
		"Content-Type: text/plain; charset=UTF-8\r\n";

	$errori = [];
	$almeno_una_inviata = false;

	foreach ($destinatari as $destinatario) {
		$nome = isset($destinatario['nome']) ? trim($destinatario['nome']) : '';
		$email = isset($destinatario['email']) ? trim($destinatario['email']) : '';

		if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
			$errori[] = "Email non valida per '" . $nome . "'";
			continue;
		}

		if (mail($email, $oggetto, $corpo, $headers)) {
			$almeno_una_inviata = true;
		} else {
			$errori[] = "Invio fallito per '" . $nome . "' (" . $email . ")";
		}
	}

	if (!$almeno_una_inviata) {
		echo json_encode(["status" => "error", "message" => "Nessuna mail inviata.", "errori" => $errori]);
		exit;
	}

	// mail_reminder funge da flag "reminder gia' inviato": evita che remind_ticket() lo rispedisca
	// ad ogni refresh della pagina ticket per tutta la durata del ritardo
	$mail_reminder_value = date("Y-m-d H:i:s");
	$stmtUpdate = $conn->prepare("UPDATE Tickets SET mail_reminder = :mail_reminder WHERE ID = :id");
	$stmtUpdate->execute([':mail_reminder' => $mail_reminder_value, ':id' => $id_ticket]);

	echo json_encode([
		"status" => "ok",
		"mail_reminder" => $mail_reminder_value,
		"remind_data" => $ticket['remind_data'],
		"errori" => $errori
	]);

} catch (PDOException $e) {
	echo json_encode(["status" => "error", "message" => "Errore database."]);
}
$conn = null;
