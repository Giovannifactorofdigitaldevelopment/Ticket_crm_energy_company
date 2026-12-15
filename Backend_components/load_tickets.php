<?php
$host   = '31.11.38.21';
$user   = 'Sql1912322';
$pass   = '1173151Asx.x37';
$dbname = 'Sql1912322_3';

header('Content-Type: application/json');

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->query(
          "SELECT
            ID,
            titolo_ticket,
            descrizione_ticket,
            data,
            remind_data,
            stato,
            destinazione,
            destinatari,
            gravita,
            risposte,
            mail_reminder,
            chiusura
            FROM Tickets"
    );

    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $json = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);

    if ($json === false) {
        http_response_code(500);
        echo json_encode(["error" => "Errore di codifica JSON: " . json_last_error_msg()]);
    } else {
        echo $json;
    }

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["error" => $e->getMessage()]);
}
?>
