<?php

declare(strict_types=1);

use App\Controller\AdminController;
use App\Controller\AuthController;
use App\Controller\DashboardController;
use App\Controller\HomeController;
use App\Controller\OrderController;
use flight\Engine;
use App\Controller\CategoryController;
use App\Controller\ProductController;
use App\Controller\AuditLogController;

/**
 * @var Engine<object> $app
 */

use App\Controller\PostController;
use App\Middleware\SecurityHeadersMiddleware;
use App\Utils\DatabaseFactory;
use flight\net\Router;
use App\Controller\CustomerController;
// ============ HOME ============
$app->route('GET /', [HomeController::class, 'index']);

// ============ AUTH ============
$app->route('GET /login',      [AuthController::class, 'showLogin']);
$app->route('POST /login',     [AuthController::class, 'login']);
$app->route('GET /register',   [AuthController::class, 'showRegister']);
$app->route('POST /register',  [AuthController::class, 'register']);
$app->route('POST /logout',    [AuthController::class, 'logout']);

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
        // Routes des produits
        $router->get('/products', [ProductController::class, 'index']);
        $router->get('/products/create', [ProductController::class, 'create']);
        $router->post('/products', [ProductController::class, 'store']);

        $router->get('/products/@id:[0-9]+', [ProductController::class, 'show']);
        $router->get('/products/@id:[0-9]+/edit', [ProductController::class, 'edit']);
        $router->post('/products/@id:[0-9]+', [ProductController::class, 'update']);
        $router->post('/products/@id:[0-9]+/delete', [ProductController::class, 'destroy']);
        // ==============================
        // CATÉGORIES
        // ==============================

        $router->get('/categories', [
            CategoryController::class,
            'index'
        ]);

        $router->get('/categories/create', [
            CategoryController::class,
            'create'
        ]);

        $router->post('/categories', [
            CategoryController::class,
            'store'
        ]);

        $router->get('/categories/@id:[0-9]+/edit', [
            CategoryController::class,
            'edit'
        ]);

        $router->post('/categories/@id:[0-9]+', [
            CategoryController::class,
            'update'
        ]);

        $router->post('/categories/@id:[0-9]+/delete', [
            CategoryController::class,
            'destroy'
        ]);

    }
// ============ PROFIL ============
$app->route('GET /profile',           [AuthController::class, 'showProfile']);
$app->route('POST /profile',          [AuthController::class, 'updateProfile']);
$app->route('POST /profile/password', [AuthController::class, 'updatePassword']);

// ============ DASHBOARD ============
$app->route('GET /dashboard', [DashboardController::class, 'index']);

// ============ ADMIN ============
$app->route('GET /admin', [AdminController::class, 'index']);
$app->route(
    'GET /admin/journal',
    [AuditLogController::class, 'index']
);

$app->route('GET /orders',       [OrderController::class, 'index']);
$app->route('GET /orders/create', [OrderController::class, 'create']);
$app->route('GET /orders/@id',   [OrderController::class, 'show']);
$app->route('POST /orders',       [OrderController::class, 'store']);
$app->route('POST /orders/@id/status', [OrderController::class, 'updateStatus']);
$app->route('POST /orders/@id/cancel', [OrderController::class, 'cancel']);
$app->route('GET /orders', [OrdersController::class, 'index']);

$app->route('GET /forgot-password',  [AuthController::class, 'showForgot']);
$app->route('POST /forgot-password', [AuthController::class, 'sendResetLink']);
$app->route('GET /reset-password',   [AuthController::class, 'showReset']);
$app->route('POST /reset-password',  [AuthController::class, 'resetPassword']);

$app->route('GET /verify-email',       [AuthController::class, 'verifyEmail']);
$app->route('POST /resend-verification', [AuthController::class, 'resendVerification']);
