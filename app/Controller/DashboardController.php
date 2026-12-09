<?php

declare(strict_types=1);

namespace App\Controller;

use App\Middleware\AuthMiddleware;
use App\Service\StatsService;
use flight\Engine;

class DashboardController
{
    /** @var Engine<object> */
    private $app;
    private StatsService $stats;

    public function __construct(Engine $app, StatsService $stats)
    {
        $this->app = $app;
        $this->stats = $stats;
    }

    public function index(): void
    {
        AuthMiddleware::requireRole($this->app, ['gestionnaire', 'administrateur']);

        $stats = $this->stats->getDashboardStats();

        $this->app->render('dashboard/index', [
            'title'         => 'Tableau de bord',
            'totalOrders'   => $stats['totalOrders'],
            'todayOrders'   => $stats['todayOrders'],
            'pendingOrders' => $stats['pendingOrders'],
            'totalRevenue'  => $stats['totalRevenue'],
            'topProducts'   => $this->stats->getTopProducts(),
            'recentOrders'  => $this->stats->getRecentPendingOrders(),
        ]);
    }
}