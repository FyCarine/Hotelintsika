<?php

declare(strict_types=1);

namespace App\Controller;

use App\Middleware\AuthMiddleware;
use App\Service\UserService;
use flight\Engine;

class AdminController
{
    /** @var Engine<object> */
    private $app;
    private UserService $userService;

    public function __construct(Engine $app, UserService $userService)
    {
        $this->app = $app;
        $this->userService = $userService;
    }

    public function index(): void
    {
        AuthMiddleware::requireRole($this->app, ['administrateur']);

        $this->app->render('admin/index', [
            'title' => 'Administration',
            'users' => $this->userService->getAllUsers(),
        ]);
    }
}