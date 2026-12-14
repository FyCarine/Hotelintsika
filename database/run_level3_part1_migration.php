<?php

declare(strict_types=1);

$dbPath = __DIR__ . '/database.sqlite';

if (!file_exists($dbPath)) {
    exit("Erreur : base de données introuvable.\n");
}

try {
    $pdo = new PDO('sqlite:' . $dbPath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Activer les clés étrangères
    $pdo->exec('PRAGMA foreign_keys = ON');

    $pdo->beginTransaction();

    // 1. Table password_resets
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS password_resets (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER NOT NULL,
            token_hash TEXT NOT NULL,
            expires_at INTEGER NOT NULL,
            used_at INTEGER,
            created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id)
                REFERENCES users(id) ON DELETE CASCADE
        )
    ");

    $pdo->exec("
        CREATE INDEX IF NOT EXISTS idx_resets_token
        ON password_resets(token_hash)
    ");

    $pdo->exec("
        CREATE INDEX IF NOT EXISTS idx_resets_user
        ON password_resets(user_id)
    ");

    // 2. Table email_verifications
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS email_verifications (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER NOT NULL,
            token_hash TEXT NOT NULL,
            expires_at INTEGER NOT NULL,
            used_at INTEGER,
            created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id)
                REFERENCES users(id) ON DELETE CASCADE
        )
    ");

    $pdo->exec("
        CREATE INDEX IF NOT EXISTS idx_email_verif_token
        ON email_verifications(token_hash)
    ");

    $pdo->exec("
        CREATE INDEX IF NOT EXISTS idx_email_verif_user
        ON email_verifications(user_id)
    ");

    // 3. Table order_status_history
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS order_status_history (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            order_id INTEGER NOT NULL,
            old_status TEXT,
            new_status TEXT NOT NULL,
            changed_by INTEGER NOT NULL,
            changed_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (order_id)
                REFERENCES orders(id) ON DELETE CASCADE,
            FOREIGN KEY (changed_by)
                REFERENCES users(id) ON DELETE RESTRICT
        )
    ");

    $pdo->exec("
        CREATE INDEX IF NOT EXISTS idx_order_history_order
        ON order_status_history(order_id)
    ");

    // 4. Ajouter email_verified_at uniquement si absent
    $columns = $pdo->query("PRAGMA table_info(users)")
                   ->fetchAll(PDO::FETCH_ASSOC);

    $columnExists = false;

    foreach ($columns as $column) {
        if ($column['name'] === 'email_verified_at') {
            $columnExists = true;
            break;
        }
    }

    if (!$columnExists) {
        $pdo->exec("
            ALTER TABLE users
            ADD COLUMN email_verified_at TEXT
        ");

        echo "Colonne email_verified_at ajoutée.\n";
    } else {
        echo "Colonne email_verified_at déjà présente.\n";
    }

    $pdo->commit();

    echo "\nMigration exécutée avec succès !\n";

} catch (Throwable $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }

    echo "Erreur pendant la migration : "
        . $e->getMessage() . "\n";
    exit(1);
}
