<?php

declare(strict_types=1);

$dbPath = __DIR__ . '/database.sqlite';

if (!file_exists($dbPath)) {
    exit("Erreur : base de données introuvable.\n");
}

try {
    $pdo = new PDO('sqlite:' . $dbPath);

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $pdo->exec('PRAGMA foreign_keys = ON');

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS audit_logs (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER,
            action TEXT NOT NULL,
            entity_type TEXT,
            entity_id INTEGER,
            description TEXT NOT NULL,
            ip_address TEXT,
            user_agent TEXT,
            created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id)
                ON DELETE SET NULL
        )
    ");

    $pdo->exec("
        CREATE INDEX IF NOT EXISTS idx_audit_logs_user_id
        ON audit_logs(user_id)
    ");

    $pdo->exec("
        CREATE INDEX IF NOT EXISTS idx_audit_logs_action
        ON audit_logs(action)
    ");

    $pdo->exec("
        CREATE INDEX IF NOT EXISTS idx_audit_logs_created_at
        ON audit_logs(created_at)
    ");

    echo "Table audit_logs créée avec succès !\n";

} catch (PDOException $e) {
    exit("Erreur : " . $e->getMessage() . "\n");
}
