
<?php

$dbPath = __DIR__ . '/database.sqlite';

try {
    $pdo = new PDO('sqlite:' . $dbPath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Récupérer les tables créées
    $tables = $pdo->query("
        SELECT name
        FROM sqlite_master
        WHERE type = 'table'
        AND name NOT LIKE 'sqlite_%'
        ORDER BY name
    ")->fetchAll(PDO::FETCH_COLUMN);

    echo "Tables créées :\n";

    foreach ($tables as $table) {
        echo "- " . $table . "\n";
    }

    // Vérifier quelques données
    $roles = $pdo->query("SELECT COUNT(*) FROM roles")->fetchColumn();
    $customers = $pdo->query("SELECT COUNT(*) FROM customers")->fetchColumn();
    $products = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
    $orders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();

    echo "\nDonnées enregistrées :\n";
    echo "Rôles : " . $roles . "\n";
    echo "Clients : " . $customers . "\n";
    echo "Produits : " . $products . "\n";
    echo "Commandes : " . $orders . "\n";

} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
