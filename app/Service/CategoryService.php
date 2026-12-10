<?php

declare(strict_types=1);

namespace App\Service;

use App\Model\Category;

class CategoryService
{
    private Category $category;

    public function __construct(Category $category)
    {
        $this->category = $category;
    }

    /**
     * Récupère toutes les catégories.
     */
    public function getCategories(): array
    {
        return [
            'categories' => $this->category->getAll(),
        ];
    }

    /**
     * Récupère les détails d'une catégorie.
     */
    public function getCategoryDetails(int $id): ?array
    {
        if ($id <= 0) {
            return null;
        }

        return $this->category->findById($id);
    }

    /**
     * Crée une nouvelle catégorie.
     */
    public function createCategory(array $data): array
    {
        $errors = $this->category->validate($data);

        if (!empty($errors)) {
            return [
                'success' => false,
                'errors' => $errors,
            ];
        }

        $success = $this->category->create($data);

        return [
            'success' => $success,
            'errors' => $success
                ? []
                : ['general' => 'Impossible de créer la catégorie.'],
        ];
    }

    /**
     * Modifie une catégorie existante.
     */
    public function updateCategory(int $id, array $data): array
    {
        if ($id <= 0 || $this->category->findById($id) === null) {
            return [
                'success' => false,
                'notFound' => true,
                'errors' => [
                    'general' => 'Catégorie introuvable.',
                ],
            ];
        }

        $errors = $this->category->validate($data, $id);

        if (!empty($errors)) {
            return [
                'success' => false,
                'errors' => $errors,
            ];
        }

        $success = $this->category->updateCategoryData($id, $data);

        return [
            'success' => $success,
            'errors' => $success
                ? []
                : ['general' => 'Impossible de modifier la catégorie.'],
        ];
    }

    /**
     * Supprime une catégorie.
     */
    public function deleteCategory(int $id): array
    {
        $category = $this->category->findById($id);

        if ($id <= 0 || $category === null) {
            return [
                'success' => false,
                'notFound' => true,
                'errors' => [
                    'general' => 'Catégorie introuvable.',
                ],
            ];
        }

        if ($this->category->hasProducts($id)) {
            return [
                'success' => false,
                'errors' => [
                    'general' => 'Impossible de supprimer cette catégorie car elle contient encore des produits.',
                ],
            ];
        }

        $success = $this->category->deleteCategory($id);

        return [
            'success' => $success,
            'errors' => $success
                ? []
                : ['general' => 'Impossible de supprimer la catégorie.'],
        ];
    }
}
