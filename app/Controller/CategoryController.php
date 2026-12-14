<?php

declare(strict_types=1);

namespace App\Controller;

use App\Service\CategoryService;
use App\Service\AuditLogService;

use flight\Engine;
use App\Middleware\AuthMiddleware;

class CategoryController
{
    private Engine $app;
    private CategoryService $categoryService;
    private AuditLogService $auditLogService;

    public function __construct(
        Engine $app,
        CategoryService $categoryService,
        AuditLogService $auditLogService
    ) {
        $this->app = $app;
        $this->categoryService = $categoryService;
        $this->auditLogService = $auditLogService;
    }

    /**
     * Liste des catégories
     */
    public function index(): void
    {
    AuthMiddleware::requireRole($this->app, [
        'gestionnaire',
        'administrateur'
    ]);

        $data = $this->categoryService->getCategories();

        $this->app->render('categories/index', $data);
    }

    /**
     * Formulaire de création
     */
    public function create(): void
    {
    AuthMiddleware::requireRole($this->app, [
        'gestionnaire',
        'administrateur'
    ]);

        $this->app->render('categories/create', [
            'errors' => [],
            'formData' => []
        ]);
    }

    /**
     * Enregistrement d'une catégorie
     */
    public function store(): void
    {
    AuthMiddleware::requireRole($this->app, [
        'gestionnaire',
        'administrateur'
    ]);
        $result = $this->categoryService->createCategory($_POST);

        if (!$result['success']) {
            $this->app->render('categories/create', [
                'errors' => $result['errors'],
                'formData' => $_POST
            ]);
            return;
        }

        $this->app->redirect('/categories');
    }

    /**
     * Formulaire de modification
     */
    public function edit(string $id): void
    {
        $id = (int) $id;
        AuthMiddleware::requireRole($this->app, [
            'gestionnaire',
            'administrateur'
        ]);

        $category = $this->categoryService->getCategoryDetails($id);

        if ($category === null) {
            $this->app->notFound();
            return;
        }

        $this->app->render('categories/edit', [
            'category' => $category,
            'errors' => [],
            'formData' => $category
        ]);
    }

    /**
     * Mise à jour d'une catégorie
     */
    public function update(string $id): void
    {
        $id = (int) $id;
    AuthMiddleware::requireRole($this->app, [
        'gestionnaire',
        'administrateur'
    ]);

        $result = $this->categoryService->updateCategory($id, $_POST);

        if (!$result['success']) {
            if (!empty($result['notFound'])) {
                $this->app->notFound();
                return;
            }

            $category = $this->categoryService->getCategoryDetails($id);

            $this->app->render('categories/edit', [
                'category' => $category,
                'errors' => $result['errors'],
                'formData' => $_POST
            ]);
            return;
        }

        $this->app->redirect('/categories');
    }

    
    /**
     * Suppression d'une catégorie.
     */
    public function destroy(string $id): void
    {
        AuthMiddleware::requireRole($this->app, [
            'gestionnaire',
            'administrateur'
        ]);

        $categoryId = (int) $id;

        // Récupérer la catégorie avant sa suppression
        $category = $this->categoryService->getCategoryDetails($categoryId);

        if ($category === null) {
            $this->app->halt(404, 'Catégorie introuvable');
            return;
        }

        // Effectuer la suppression
        $result = $this->categoryService->deleteCategory($categoryId);

        if (!$result['success']) {
            $this->app->render('categories/index', [
                'categories' => $this->categoryService
                    ->getCategories()['categories'],
                'errors' => $result['errors']
            ]);

            return;
        }

        // Enregistrer la suppression dans le journal
        $this->auditLogService->log(
            (int) $_SESSION['user']['id'],
            'delete',
            'category',
            $categoryId,
            'Suppression de la catégorie : '
                . ($category['name'] ?? 'Catégorie')
                . ' (ID : ' . $categoryId . ')'
        );

        $this->app->redirect('/categories');
    }

}
