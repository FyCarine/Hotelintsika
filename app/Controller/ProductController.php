<?php

declare(strict_types=1);

namespace App\Controller;

use App\Service\ProductService;
use App\Service\AuditLogService;
use flight\Engine;
use App\Middleware\AuthMiddleware;

class ProductController
{
    private Engine $app;
    private ProductService $productService;

    private AuditLogService $auditLogService;
   public function __construct(
        Engine $app,
        ProductService $productService,
        AuditLogService $auditLogService
    ) {
        $this->app = $app;
        $this->productService = $productService;
        $this->auditLogService = $auditLogService;
    }

    

    /**
     * Affiche la liste des produits.
     */
    public function index(): void
    {
        AuthMiddleware::requireRole($this->app, [
            'gestionnaire',
            'administrateur'
        ]);

        $page = max(1, (int) ($_GET['page'] ?? 1));

        $filters = [
            'search' => $_GET['search'] ?? '',
            'category_id' => $_GET['category_id'] ?? '',
            'availability' => $_GET['availability'] ?? '',
        ];

        $data = $this->productService->getProducts($page, $filters);

        $this->app->render('products/index', $data);
    }

    /**
     * Affiche les détails d'un produit.
     */
    public function show(string $id): void
    {
        AuthMiddleware::requireRole($this->app, [
            'gestionnaire',
            'administrateur'
        ]);

        $product = $this->productService->getProductDetails((int) $id);

        if ($product === null) {
            $this->app->halt(404, 'Produit introuvable');
            return;
        }

        $this->app->render('products/show', [
            'product' => $product,
        ]);
    }

    /**
     * Formulaire de création.
     */
    public function create(): void
    {
        AuthMiddleware::requireRole($this->app, [
            'gestionnaire',
            'administrateur'
        ]);

        $data = $this->productService->getFormData();

        $this->app->render('products/create', array_merge($data, [
            'errors' => [],
            'old' => [],
        ]));
    }

    /**
     * Enregistre un produit.
     */
    public function store(): void
    {
        AuthMiddleware::requireRole($this->app, [
            'gestionnaire',
            'administrateur'
        ]);

        $data = [
            'name' => $_POST['name'] ?? '',
            'category_id' => $_POST['category_id'] ?? '',
            'description' => $_POST['description'] ?? '',
            'price' => $_POST['price'] ?? '',
            'image' => $_POST['image'] ?? '',
            'is_available' => $_POST['is_available'] ?? '1',
        ];

        $result = $this->productService->createProduct($data);

        if (!$result['success']) {
            $formData = $this->productService->getFormData();

            $this->app->render('products/create', array_merge($formData, [
                'errors' => $result['errors'],
                'old' => $data,
            ]));

            return;
        }

        $this->app->redirect('/products');
    }

    /**
     * Formulaire de modification.
     */
    public function edit(string $id): void
    {
        AuthMiddleware::requireRole($this->app, [
            'gestionnaire',
            'administrateur'
        ]);

        $product = $this->productService->getProductDetails((int) $id);

        if ($product === null) {
            $this->app->halt(404, 'Produit introuvable');
            return;
        }

        $data = $this->productService->getFormData();

        $this->app->render('products/edit', array_merge($data, [
            'product' => $product,
            'errors' => [],
            'old' => $product,
        ]));
    }

    /**
     * Met à jour un produit.
     */
    public function update(string $id): void
    {
        AuthMiddleware::requireRole($this->app, [
            'gestionnaire',
            'administrateur'
        ]);

        $productId = (int) $id;

        $data = [
            'name' => $_POST['name'] ?? '',
            'category_id' => $_POST['category_id'] ?? '',
            'description' => $_POST['description'] ?? '',
            'price' => $_POST['price'] ?? '',
            'image' => $_POST['image'] ?? '',
            'is_available' => $_POST['is_available'] ?? '1',
        ];

        $result = $this->productService->updateProduct($productId, $data);

        if (!$result['success']) {
            if (!empty($result['notFound'])) {
                $this->app->halt(404, 'Produit introuvable');
                return;
            }

            $formData = $this->productService->getFormData();

            $this->app->render('products/edit', array_merge($formData, [
                'product' => array_merge(['id' => $productId], $data),
                'errors' => $result['errors'],
                'old' => $data,
            ]));

            return;
        }

        $this->app->redirect('/products/' . $productId);
    }

    
    /**
     * Supprime logiquement un produit.
     */
    public function destroy(string $id): void
    {
        AuthMiddleware::requireRole($this->app, [
            'gestionnaire',
            'administrateur'
        ]);

        $productId = (int) $id;

        // Récupérer le produit avant sa suppression
        $product = $this->productService->getProductDetails($productId);

        if ($product === null) {
            $this->app->halt(404, 'Produit introuvable');
            return;
        }

        // Effectuer la suppression logique
        $result = $this->productService->deleteProduct($productId);

        if (!$result['success']) {
            if (!empty($result['notFound'])) {
                $this->app->halt(404, 'Produit introuvable');
                return;
            }

            $this->app->halt(500, 'Impossible de supprimer le produit.');
            return;
        }

        // Enregistrer la suppression dans le journal
        $this->auditLogService->log(
            (int) $_SESSION['user']['id'],
            'delete',
            'product',
            $productId,
            'Suppression logique du produit : '
                . ($product['name'] ?? 'Produit')
                . ' (ID : ' . $productId . ')'
        );

        $this->app->redirect('/products');
    }

}