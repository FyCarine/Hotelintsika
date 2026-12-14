<?php

declare(strict_types=1);

use App\Controller\AdminController;
use App\Controller\AuthController;
use App\Controller\DashboardController;
use App\Controller\HomeController;
use App\Controller\OrdersController;
use flight\Engine;

/**
 * @var Engine<object> $app
 */

// ============ HOME ============
$app->route('GET /', [HomeController::class, 'index']);

// ============ AUTH ============
$app->route('GET /login',      [AuthController::class, 'showLogin']);
$app->route('POST /login',     [AuthController::class, 'login']);
$app->route('GET /register',   [AuthController::class, 'showRegister']);
$app->route('POST /register',  [AuthController::class, 'register']);
$app->route('POST /logout',    [AuthController::class, 'logout']);

// ============ PROFIL ============
$app->route('GET /profile',           [AuthController::class, 'showProfile']);
$app->route('POST /profile',          [AuthController::class, 'updateProfile']);
$app->route('POST /profile/password', [AuthController::class, 'updatePassword']);

// ============ DASHBOARD ============
$app->route('GET /dashboard', [DashboardController::class, 'index']);

// ============ ADMIN ============
$app->route('GET /admin', [AdminController::class, 'index']);

$app->route('GET /orders', [OrdersController::class, 'index']);

$app->route('GET /forgot-password',  [AuthController::class, 'showForgot']);
$app->route('POST /forgot-password', [AuthController::class, 'sendResetLink']);
$app->route('GET /reset-password',   [AuthController::class, 'showReset']);
$app->route('POST /reset-password',  [AuthController::class, 'resetPassword']);

$app->route('GET /verify-email',       [AuthController::class, 'verifyEmail']);
$app->route('POST /resend-verification', [AuthController::class, 'resendVerification']);