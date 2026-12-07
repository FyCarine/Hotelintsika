
<?php

// Charger automatiquement les dépendances Composer
require __DIR__ . '/vendor/autoload.php';

// Définir notre première route
Flight::route('/', function () {
    echo 'Hello Hotelintsika !';
});

// Démarrer FlightPHP
Flight::start();
