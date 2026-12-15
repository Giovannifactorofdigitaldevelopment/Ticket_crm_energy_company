<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

// solo utenti autenticati (stessa sessione di main071.php)
if (empty($_SESSION["auth"])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Non autorizzato']);
    exit;
}

// dati JSON inviati da delete_archived_ticket(): { ID }
$dati = json_decode(file_get_contents('php://input'), true);
if (!is_array($dati) || !isset($dati['ID']) || !is_numeric($dati['ID'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Dati non validi']);
    exit;
}
$id = (int)$dati['ID'];

$servername = "31.11.38.21"; // O l'IP del NAS
$username = "Sql1912322";       // Utente MariaDB
$password = "1173151Asx.x37"; // Password definita nell'installazione MariaDB
$dbname = "Sql1912322_3";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8mb4", $username, $password);
    $conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

    $conn->beginTransaction();

    $stmt = $conn->prepare("SELECT chiusura FROM Tickets WHERE ID = :id FOR UPDATE");
    $stmt->execute([':id' => $id]);
    $ticket = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$ticket) {
        $conn->rollBack();
        http_response_code(404);
        echo json_encode(['success' => false, 'error' => 'Ticket non trovato']);
        exit;
    }
    // si cancella solo un ticket effettivamente archiviato: evita che una chiamata fuori sincrono
    // (es. ticket appena riaperto da un altro utente) elimini per errore un ticket ancora attivo
    if ((int)$ticket['chiusura'] !== 1) {
        $conn->rollBack();
        http_response_code(409);
        echo json_encode(['success' => false, 'error' => 'Il ticket non e\' archiviato']);
        exit;
    }

    $del = $conn->prepare("DELETE FROM Tickets WHERE ID = :id");
    $del->execute([':id' => $id]);
    $conn->commit();

    echo json_encode(['success' => true, 'ID' => $id]);
} catch (PDOException $e) {
    if (isset($conn) && $conn->inTransaction()) $conn->rollBack();
    error_log('cancel_ticket_archived.php: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Errore database']);
}
