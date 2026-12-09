<?php

declare(strict_types=1);

namespace App\Controller;

use App\Middleware\AuthMiddleware;
use App\Service\OrderService;
use flight\Engine;

class OrdersController
{
    /** @var Engine<object> */
    private $app;
    private OrderService $orderService;

    public function __construct(Engine $app, OrderService $orderService)
    {
        $this->app = $app;
        $this->orderService = $orderService;
    }

    public function index(): void
    {
        AuthMiddleware::requireRole($this->app, ['utilisateur', 'gestionnaire', 'administrateur']);

        $this->app->render('orders/index', [
            'title'  => 'Commandes en cours',
            'orders' => $this->orderService->getPendingOrders(),
        ]);
    }
}