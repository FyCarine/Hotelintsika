<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Utils\Config;
use App\Utils\DatabaseFactory;

$config = new Config(require __DIR__ . '/../app/config/config.php');
$dbPath = $config->get('database.file_path');

if ($dbPath === '') {
    die("Erreur : database.file_path n'est pas défini dans config.php\n");
}

// Supprime l'ancienne base
if (file_exists($dbPath)) {
    unlink($dbPath);
    echo "Ancienne base supprimée : $dbPath\n";
}

$db = DatabaseFactory::create($config);

/**
 * Exécute un fichier SQL instruction par instruction.
 */
function executeSqlFile($db, string $file): void
{
    $sql = file_get_contents($file);
    if ($sql === false) {
        die("Erreur : impossible de lire $file\n");
    }

    // Retire les commentaires (ligne commençant par --)
    $sql = preg_replace('/^\s*--.*$/m', '', $sql);

    // Découpe sur les points-virgules
    $statements = array_filter(array_map('trim', explode(';', $sql)));

    $count = 0;
    foreach ($statements as $stmt) {
        if ($stmt === '') {
            continue;
        }
        try {
            $db->runQuery($stmt);
            $count++;
        } catch (\PDOException $e) {
            echo "❌ Erreur sur l'instruction :\n" . substr($stmt, 0, 100) . "...\n";
            echo "   " . $e->getMessage() . "\n";
            throw $e;
        }
    }

    echo "✅ $file : $count instruction(s) exécutée(s)\n";
}

try {
    executeSqlFile($db, __DIR__ . '/../database/schema.sql');
    executeSqlFile($db, __DIR__ . '/../database/seed.sql');
    echo "🎉 Base initialisée : $dbPath\n";
} catch (\Throwable $e) {
    echo "💥 Échec : " . $e->getMessage() . "\n";
    exit(1);
}
