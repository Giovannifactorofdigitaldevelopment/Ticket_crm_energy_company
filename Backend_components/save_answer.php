<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

// solo utenti autenticati (stessa sessione di main071giova.php)
if (empty($_SESSION["auth"])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Non autorizzato']);
    exit;
}

// dati JSON inviati da send_answer(): { ID, risposte_stringa }
// risposte_stringa = "nome;messaggio;data|nome;messaggio;data|..." (data in formato AAAA-MM-GG)
$dati = json_decode(file_get_contents('php://input'), true);
if (!is_array($dati) || !isset($dati['ID']) || !is_numeric($dati['ID']) || !isset($dati['risposte_stringa']) || !is_string($dati['risposte_stringa'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Dati non validi']);
    exit;
}
$id = (int)$dati['ID'];

// split: prima le risposte ("|"), poi i campi di ciascuna (";"): devono essere esattamente nome, messaggio, data
$righe = [];
foreach (explode('|', $dati['risposte_stringa']) as $riga) {
    $campi = explode(';', $riga);
    if (count($campi) !== 3) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Formato risposta non valido']);
        exit;
    }
    list($nome, $testo, $data_completa) = array_map('trim', $campi);
    // il client (send_answer() in main071.php) appende il destinatario scelto alla data con "::"
    // (es. "2026-11-02::PIETRO"), cosi' la riapertura del ticket puo' ripopolare select_recipient_text_<idx>:
    // va isolato prima di validare il formato, altrimenti il confronto sotto fallisce sempre su qualunque
    // risposta con un destinatario selezionato (obbligatorio lato client), rifiutando ogni salvataggio
    $suffisso_destinatario = '';
    $data = $data_completa;
    $pos_sep = strpos($data_completa, '::');
    if ($pos_sep !== false) {
        $data = substr($data_completa, 0, $pos_sep);
        $suffisso_destinatario = substr($data_completa, $pos_sep);
    }
    $d = DateTime::createFromFormat('Y-m-d', $data);
    if ($nome === '' || $testo === '' || !$d || $d->format('Y-m-d') !== $data) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Nome, messaggio o data non validi']);
        exit;
    }
    $righe[] = $nome . ';' . $testo . ';' . $data . $suffisso_destinatario;
}
$nuove_risposte = implode('|', $righe);

$servername = "31.11.38.21"; // O l'IP del NAS
$username = "Sql1912322";       // Utente MariaDB
$password = "1173151Asx.x37"; // Password definita nell'installazione MariaDB
$dbname = "Sql1912322_3";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8mb4", $username, $password);
    $conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

    // le nuove risposte vengono accodate a quelle gia' presenti nel campo risposte
    $conn->beginTransaction();

    $stmt = $conn->prepare("SELECT risposte FROM Tickets WHERE ID = :id FOR UPDATE");
    $stmt->execute([':id' => $id]);
    $ticket = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$ticket) {
        $conn->rollBack();
        http_response_code(404);
        echo json_encode(['success' => false, 'error' => 'Ticket non trovato']);
        exit;
    }

    $esistenti = (string)$ticket['risposte'];
    $risposte = ($esistenti !== '') ? $esistenti . '|' . $nuove_risposte : $nuove_risposte;

    $upd = $conn->prepare("UPDATE Tickets SET risposte = :risposte WHERE ID = :id");
    $upd->execute([':risposte' => $risposte, ':id' => $id]);
    $conn->commit();

    // si restituisce la stringa "risposte" davvero salvata sul DB (non solo quella appena inviata):
    // il client la usa per risincronizzare la propria copia locale invece di continuare a concatenarci
    // sopra, evitando che il conteggio diverga se nel frattempo un altro utente ha risposto allo stesso ticket
    echo json_encode(['success' => true, 'ID' => $id, 'risposte' => $risposte]);
} catch (PDOException $e) {
    if (isset($conn) && $conn->inTransaction()) $conn->rollBack();
    error_log('save_answer.php: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Errore database']);
}
