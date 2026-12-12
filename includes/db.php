<?php
// De connectie met de database, op één plek. Zie Les 10.
try {
    $pdo = new PDO(
        'mysql:host=127.0.0.1;dbname=php_authenticatie;charset=utf8mb4',
        'root',
        '',
        [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC],
    );
} catch (PDOException $e) {
    http_response_code(500);
    exit('Geen verbinding met de database');
}
