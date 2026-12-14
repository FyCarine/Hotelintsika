<?php

require_once __DIR__ . '/../vendor/autoload.php';

$configFile = __DIR__ . '/../app/config/config.php';

if (!file_exists($configFile)) {
    exit("Configuration introuvable.\n");
}

$config = require $configFile;

$dbPath = $config['database']['file_path'] ?? null;

if (!$dbPath || !file_exists($dbPath)) {
    exit("Base SQLite introuvable : vérifie database.file_path.\n");
}

try {
    $pdo = new PDO('sqlite:' . $dbPath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $sql = "
        SELECT id, name, deleted_at
        FROM products
        ORDER BY id DESC
    ";

    $products = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

    echo "\n===== ÉTAT DES PRODUITS =====\n\n";

    foreach ($products as $product) {
        echo "ID : " . $product['id'] . "\n";
        echo "Nom : " . $product['name'] . "\n";
        echo "Supprimé le : "
            . ($product['deleted_at'] ?? 'NULL (non supprimé)')
            . "\n";
        echo "-----------------------------\n";
    }

} catch (Throwable $e) {
    echo "Erreur : " . $e->getMessage() . "\n";
}
