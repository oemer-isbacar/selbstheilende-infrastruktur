<?php
// Gemeinsame Funktionen: Datenbankverbindung
function db(): PDO {
    $c = parse_ini_file('/etc/shop/db.ini');
    return new PDO("mysql:host={$c['host']};dbname={$c['name']};charset=utf8mb4", $c['user'], $c['pass'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_TIMEOUT => 3]);
}
