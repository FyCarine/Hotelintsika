<?php

$pdo = new PDO('sqlite:' . __DIR__ . '/database.sqlite');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$tables = [
    'password_resets',
    'email_verifications',
    'order_status_history'
];

echo "===== VÉRIFICATION DES TABLES =====\n\n";

foreach ($tables as $table) {
    $stmt = $pdo->prepare("
        SELECT name
        FROM sqlite_master
        WHERE type = 'table' AND name = ?
    ");

    $stmt->execute([$table]);

    echo $table . ' : '
        . ($stmt->fetch() ? 'OK' : 'ABSENTE')
        . "\n";
}

echo "\n===== COLONNE USERS =====\n";

$columns = $pdo->query("PRAGMA table_info(users)")
               ->fetchAll(PDO::FETCH_ASSOC);

foreach ($columns as $column) {
    if ($column['name'] === 'email_verified_at') {
        echo "email_verified_at : OK\n";
    }
}
