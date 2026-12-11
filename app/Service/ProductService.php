<?php

declare(strict_types=1);

namespace App\Service;

use App\Model\Product;

class ProductService
{
    private Product $product;

    private int $perPage = 10;

    public function __construct(Product $product)
    {
        $this->product = $product;
    }

    /**
     * Liste des produits avec pagination et filtres.
     */
    public function getProducts(int $page = 1, array $filters = []): array
    {
        $total = $this->product->countProducts($filters);
        $totalPages = max(1, (int) ceil($total / $this->perPage));

        $page = min(max(1, $page), $totalPages);

        return [
            'products' => $this->product->getPaginated($page, $this->perPage, $filters),
            'categories' => $this->product->getCategories(),
            'filters' => $filters,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'total' => $total,
        ];
    }

    /**
     * Détails d'un produit.
     */
    public function getProductDetails(int $id): ?array
    {
        if ($id <= 0) {
            return null;
        }

        return $this->product->findById($id);
    }

    /**
     * Données nécessaires au formulaire.
     */
    public function getFormData(): array
    {
        return [
            'categories' => $this->product->getCategories(),
        ];
    }

    /**
     * Création d'un produit.
     */
    public function createProduct(array $data): array
    {
        $errors = $this->product->validate($data);

        if (!empty($errors)) {
            return [
                'success' => false,
                'errors' => $errors,
            ];
        }

        $success = $this->product->create($data);

        return [
            'success' => $success,
            'errors' => $success ? [] : [
                'general' => 'Impossible de créer le produit.',
            ],
        ];
    }

    /**
     * Modification d'un produit.
     */
    public function updateProduct(int $id, array $data): array
    {
        $product = $this->getProductDetails($id);

        if ($product === null) {
            return [
                'success' => false,
                'notFound' => true,
                'errors' => ['general' => 'Produit introuvable.'],
            ];
        }

        $errors = $this->product->validate($data, $id);

        if (!empty($errors)) {
            return [
                'success' => false,
                'errors' => $errors,
            ];
        }

        $success = $this->product->updateProductData($id, $data);

        return [
            'success' => $success,
            'errors' => $success ? [] : [
                'general' => 'Impossible de modifier le produit.',
            ],
        ];
    }

    /**
     * Suppression logique d'un produit.
     */
    public function deleteProduct(int $id): array
    {
        if ($this->getProductDetails($id) === null) {
            return [
                'success' => false,
                'notFound' => true,
                'errors' => ['general' => 'Produit introuvable.'],
            ];
        }

        $success = $this->product->softDelete($id);

        return [
            'success' => $success,
            'errors' => $success ? [] : [
                'general' => 'Impossible de supprimer le produit.',
            ],
        ];
    }
}