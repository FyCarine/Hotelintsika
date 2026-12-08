
<?php

$dbPath = __DIR__ . '/database.sqlite';

try {
    // Connexion à SQLite
    $pdo = new PDO('sqlite:' . $dbPath);

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Activation des clés étrangères
    $pdo->exec('PRAGMA foreign_keys = ON');

    // Lecture du fichier schema.sql
    $schema = file_get_contents(__DIR__ . '/schema.sql');

    if ($schema === false) {
        throw new Exception("Impossible de lire schema.sql");
    }

    // Création des tables
    $pdo->exec($schema);

    // Lecture du fichier seed.sql
    $seed = file_get_contents(__DIR__ . '/seed.sql');

    if ($seed === false) {
        throw new Exception("Impossible de lire seed.sql");
    }

    // Insertion des données de démonstration
    $pdo->exec($seed);

    echo "Base de données créée avec succès !";

} catch (PDOException $e) {
    die("Erreur SQLite : " . $e->getMessage());
} catch (Exception $e) {
    die("Erreur : " . $e->getMessage());
}
