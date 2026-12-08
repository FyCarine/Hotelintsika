<?php
use flight\Engine;

/**
 * Application routes.
 *
 * @var \flight\net\Router $router
 * @var \flight\Engine<object> $app
 * @var \App\Utils\Config $config
 */

use App\Controller\HomeController;
use App\Controller\PostController;
use App\Middleware\SecurityHeadersMiddleware;
use App\Utils\DatabaseFactory;
use flight\net\Router;
use App\Controller\CustomerController;

$router->group('', function (Router $router) use ($config) {
    $router->get('/', [HomeController::class, 'index']);

    // Routes nécessitant une connexion à la base de données.
    if (DatabaseFactory::isEnabled($config)) {
        $router->get('/customers/@id:[0-9]+/delete', [CustomerController::class, 'confirmDelete']);
        $router->post('/customers/@id:[0-9]+/delete', [CustomerController::class, 'destroy']);
        $router->get('/customers/@id:[0-9]+/edit', [CustomerController::class, 'edit']);
        $router->post('/customers/@id:[0-9]+/edit', [CustomerController::class, 'update']);
        $router->get('/customers/create', [CustomerController::class, 'create']);
        $router->post('/customers', [CustomerController::class, 'store']);
        $router->get('/customers', [CustomerController::class, 'index']);
        $router->get('/customers/@id:[0-9]+', [CustomerController::class, 'show']);
        $router->get('/posts', [PostController::class, 'index']);
        $router->get('/posts/@id:[0-9]+', [PostController::class, 'show']);

        $router->get('/test-db', function () {
        $db = Flight::db();

        $products = $db->query('SELECT * FROM products')->fetchAll();

        Flight::json($products);
    });

        $router->group('/api', function (Router $router) {
            $router->get('/posts', [PostController::class, 'apiIndex']);
            $router->get('/posts/@id:[0-9]+', [PostController::class, 'apiShow']);
        });
    }
}, [SecurityHeadersMiddleware::class]);
