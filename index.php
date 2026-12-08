
<?php

require __DIR__ . '/vendor/autoload.php';

// Charger la connexion à la base de données
$pdo = require __DIR__ . '/database/connection.php';

// Enregistrer PDO dans Flight
Flight::set('db', $pdo);

// Route d'accueil
Flight::route('/', function () {
    echo 'Hello Hotelintsika !';
});

// Route de test de la base de données
Flight::route('/test-db', function () {
    $db = Flight::get('db');

    $products = $db->query('SELECT * FROM products')
                   ->fetchAll();

    Flight::json($products);
});

Flight::start();
