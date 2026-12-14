<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Utils\Config;
use App\Utils\DatabaseFactory;

// Charge la config
$config = new Config(require __DIR__ . '/../app/config/config.php');

// Récupère le chemin de la base depuis la config
$dbPath = $config->get('database.file_path');

if ($dbPath === '') {
    die("Erreur : database.file_path n'est pas défini dans config.php\n");
}

// Supprime l'ancienne base si elle existe
if (file_exists($dbPath)) {
    unlink($dbPath);
    echo "Ancienne base supprimée : $dbPath\n";
}

// Crée la connexion (le fichier sera créé automatiquement)
$db = DatabaseFactory::create($config);

// Exécute schema.sql
$schema = file_get_contents(__DIR__ . '/../database/schema.sql');
if ($schema === false) {
    die("Erreur : impossible de lire schema.sql\n");
}
$db->runQuery($schema);
echo "✅ schema.sql exécuté\n";

// Exécute seed.sql
$seed = file_get_contents(__DIR__ . '/../database/seed.sql');
if ($seed === false) {
    die("Erreur : impossible de lire seed.sql\n");
}
$db->runQuery($seed);
echo "✅ seed.sql exécuté\n";

echo "🎉 Base de données initialisée : $dbPath\n";