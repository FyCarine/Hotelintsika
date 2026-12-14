<?php

$dbPath = __DIR__ . '/database.sqlite';
$migrationPath = dirname(__DIR__) . '/migrations/001_create_audit_logs.sql';

if (!file_exists($dbPath)) {
    exit("Erreur : base de données introuvable.\n");
}

if (!file_exists($migrationPath)) {
    exit("Erreur : fichier de migration introuvable.\n");
}

try {
    $pdo = new PDO('sqlite:' . $dbPath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $sql = file_get_contents($migrationPath);

    if ($sql === false) {
        throw new RuntimeException("Impossible de lire le fichier SQL.");
    }

    $pdo->exec($sql);

    echo "Migration Audit Log exécutée avec succès !\n";

    $result = $pdo->query("
        SELECT name
        FROM sqlite_master
        WHERE type = 'table'
          AND name = 'audit_logs'
    ");

    if ($result->fetch()) {
        echo "La table audit_logs existe bien.\n";
    }

} catch (Throwable $e) {
    echo "Erreur : " . $e->getMessage() . "\n";
    exit(1);
}
