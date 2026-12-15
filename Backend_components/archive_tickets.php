<?php
// Endpoint: archivia un ticket -> stato "CHIUSO" e chiusura attiva (1)
//           oppure lo ripristina -> stato "APERTO" e chiusura disattiva (0)
// Input  (POST, JSON): { "ID": <int>, "stato": "CHIUSO" | "APERTO" }
// Output (JSON):       { "success": true, "ID": <int> } | { "success": false, "error": "..." }
session_start();
require __DIR__ . '/config.php'; // credenziali DB (DB_HOST, DB_NAME, DB_USER, DB_PASS): file escluso da Git
header('Content-Type: application/json; charset=utf-8');

function risposta($codice, $dati) {
	http_response_code($codice);
	echo json_encode($dati);
	exit;
}

// solo utenti autenticati (stessa sessione usata da main071giova.php)
if (empty($_SESSION["auth"])) {
	risposta(401, ["success" => false, "error" => "Non autorizzato"]);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
	risposta(405, ["success" => false, "error" => "Metodo non consentito"]);
}

$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) {
	risposta(400, ["success" => false, "error" => "Payload non valido"]);
}

//validazione id 
$id = (int)($input['ID'] ?? 0);
if ($id <= 0) {
    risposta(400, ["success" => false, "error" => "ID non valido"]);
}

// validazione stato: "CHIUSO" = archivia, "APERTO" = ripristina
$nuovo_stato = strtoupper((string)($input['stato'] ?? ''));
if ($nuovo_stato !== 'CHIUSO' && $nuovo_stato !== 'APERTO') {
	risposta(400, ["success" => false, "error" => "Stato non valido"]);
}
// il ticket deve trovarsi nello stato opposto a quello richiesto
$stato_attuale = ($nuovo_stato === 'CHIUSO') ? 'APERTO' : 'CHIUSO';
$chiusura = ($nuovo_stato === 'CHIUSO') ? 1 : 0;

$servername = DB_HOST;
$username = DB_USER;
$password = DB_PASS;
$dbname = DB_NAME;

try {
	$conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8mb4", $username, $password, [
		PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
		PDO::ATTR_EMULATE_PREPARES => false
	]);

	// aggiorna solo se il ticket esiste ed e' nello stato opposto a quello richiesto
	$stmt = $conn->prepare("UPDATE Tickets SET stato = :stato, chiusura = :chiusura WHERE ID = :id AND UPPER(stato) = :stato_attuale");
	$stmt->execute([
		':stato'          => $nuovo_stato,
		':chiusura'       => $chiusura,
		':id'             => $id,
		':stato_attuale'  => $stato_attuale
	]);

	if ($stmt->rowCount() === 0) {
		risposta(404, ["success" => false, "error" => "Ticket non trovato o gia' nello stato richiesto"]);
	}

	risposta(200, ["success" => true, "ID" => $id]);
} catch (PDOException $e) {
	error_log("archive_tickets.php: " . $e->getMessage());
	risposta(500, ["success" => false, "error" => "Errore database"]);
}
