<?php
// Nimmt eine Bestellung entgegen (POST) und antwortet mit JSON
require __DIR__ . '/inc.php';
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['fehler' => 'Nur POST erlaubt']);
    exit;
}

$felder = ['kunde_name', 'strasse', 'plz', 'ort', 'email', 'produkt_id', 'menge'];
foreach ($felder as $f) {
    if (!isset($_POST[$f]) || $_POST[$f] === '') {
        http_response_code(400);
        echo json_encode(['fehler' => "Feld fehlt: $f"]);
        exit;
    }
}

try {
    $db = db();
    $p = $db->prepare('SELECT preis FROM produkte WHERE id = ?');
    $p->execute([(int)$_POST['produkt_id']]);
    $preis = $p->fetchColumn();
    if ($preis === false) {
        http_response_code(400);
        echo json_encode(['fehler' => 'Unbekanntes Produkt']);
        exit;
    }
    $menge = max(1, (int)$_POST['menge']);
    $s = $db->prepare('INSERT INTO bestellungen (kunde_name, strasse, plz, ort, email, produkt_id, menge, summe, quelle)
                       VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
    $s->execute([$_POST['kunde_name'], $_POST['strasse'], $_POST['plz'], $_POST['ort'], $_POST['email'],
                 (int)$_POST['produkt_id'], $menge, $preis * $menge, $_POST['quelle'] ?? 'web']);
    echo json_encode(['ok' => true, 'id' => (int)$db->lastInsertId(), 'server' => gethostname()]);
} catch (Throwable $e) {
    http_response_code(503);
    echo json_encode(['fehler' => 'Datenbank nicht erreichbar']);
}
