<?php

declare(strict_types=1);

namespace App\Middleware;

use flight\Engine;

class AuthMiddleware
{
    /**
     * @param Engine<object> $app
     */
    public static function requireLogin(Engine $app): void
    {
        if (empty($_SESSION['user'])) {
            $_SESSION['flash_error'] = 'Veuillez vous connecter.';
            $app->redirect('/login');
        }
    }

    /**
     * @param Engine<object> $app
     * @param string[]       $roles
     */
    public static function requireRole(Engine $app, array $roles): void
    {
        self::requireLogin($app);

        $role = $_SESSION['user']['role'] ?? null;
        if (!in_array($role, $roles, true)) {
            $app->halt(403, 'Accès refusé — rôle insuffisant.');
        }
    }

    public static function requireVerifiedEmail(Engine $app): void
{
    self::requireLogin($app);

    if (empty($_SESSION['user']['email_verified_at'])) {
        $_SESSION['flash_error'] = 'Veuillez vérifier votre adresse email avant de continuer.';
        $app->redirect('/profile');
    }
}
}