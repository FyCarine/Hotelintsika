<?php

namespace App\Controller;

use App\Middleware\AuthMiddleware;
use App\Service\AuditLogService;
use flight\Engine;

class AuditLogController
{
    private Engine $app;
    private AuditLogService $auditLogService;

    public function __construct(
        Engine $app,
        AuditLogService $auditLogService
    ) {
        $this->app = $app;
        $this->auditLogService = $auditLogService;
    }

    public function index(): void
    {
        AuthMiddleware::requireRole(
            $this->app,
            ['gestionnaire', 'administrateur']
        );

        $page = max(1, (int) ($_GET['page'] ?? 1));
        $action = trim($_GET['action'] ?? '');
        $search = trim($_GET['search'] ?? '');

        $result = $this->auditLogService->getLogs(
            $page,
            20,
            $action,
            $search
        );

        $this->app->render('admin/audit_logs', [
            'pageTitle' => 'Journal d’activité',
            'logs' => $result['logs'],
            'pagination' => $result,
            'availableActions' => $this->auditLogService->getAvailableActions(),
            'currentAction' => $action,
            'currentSearch' => $search,
        ]);
    }
}
