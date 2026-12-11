<?php

declare(strict_types=1);

namespace App\Model;

use flight\ActiveRecord;
use flight\database\SimplePdo;
use PDO;

class Product extends ActiveRecord
{
    private SimplePdo $db;

    public function __construct(SimplePdo $databaseConnection)
    {
        parent::__construct($databaseConnection, 'products');
        $this->db = $databaseConnection;
    }

    /**
     * Valide les données d'un produit.
     */
    public function validate(array $data, ?int $excludeId = null): array
    {
        $errors = [];

        $name = trim((string) ($data['name'] ?? ''));
        $description = trim((string) ($data['description'] ?? ''));
        $price = $data['price'] ?? '';
        $categoryId = (int) ($data['category_id'] ?? 0);
        $image = trim((string) ($data['image'] ?? ''));

        if ($name === '') {
            $errors['name'] = 'Le nom du produit est obligatoire.';
        } elseif (mb_strlen($name) > 150) {
            $errors['name'] = 'Le nom ne doit pas dépasser 150 caractères.';
        }

        if ($description !== '' && mb_strlen($description) > 1000) {
            $errors['description'] = 'La description ne doit pas dépasser 1000 caractères.';
        }

        if ($price === '' || !is_numeric($price) || (int) $price != $price || (int) $price <= 0) {
            $errors['price'] = 'Le prix doit être un nombre entier supérieur à zéro.';
        }

        if ($categoryId <= 0 || !$this->categoryExists($categoryId)) {
            $errors['category_id'] = 'Veuillez sélectionner une catégorie valide.';
        }

        if (mb_strlen($image) > 500) {
            $errors['image'] = 'Le chemin de l’image ne doit pas dépasser 500 caractères.';
        }

        if (!in_array((string) ($data['is_available'] ?? '1'), ['0', '1'], true)) {
            $errors['is_available'] = 'La disponibilité sélectionnée est invalide.';
        }

        return $errors;
    }

    /**
     * Vérifie l'existence d'une catégorie.
     */
    public function categoryExists(int $categoryId): bool
    {
        $sql = "SELECT id FROM categories WHERE id = :id";

        $query = $this->db->prepare($sql);
        $query->execute([':id' => $categoryId]);

        return (bool) $query->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Récupère les catégories pour les formulaires.
     */
    public function getCategories(): array
    {
        $sql = "SELECT id, name FROM categories ORDER BY name ASC";

        $query = $this->db->query($sql);

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Compte les produits selon les filtres.
     */
    public function countProducts(array $filters = []): int
    {
        [$where, $params] = $this->buildFilters($filters);

        $sql = "SELECT COUNT(*) AS total FROM products p WHERE p.deleted_at IS NULL" . $where;

        $query = $this->db->prepare($sql);
        $query->execute($params);

        $result = $query->fetch(PDO::FETCH_ASSOC);

        return (int) ($result['total'] ?? 0);
    }

    /**
     * Récupère les produits avec pagination.
     */
    public function getPaginated(int $page = 1, int $perPage = 10, array $filters = []): array
    {
        $page = max(1, $page);
        $offset = ($page - 1) * $perPage;

        [$where, $params] = $this->buildFilters($filters);

        $sql = "
            SELECT
                p.*,
                c.name AS category_name
            FROM products p
            INNER JOIN categories c ON c.id = p.category_id
            WHERE p.deleted_at IS NULL
            $where
            ORDER BY p.created_at DESC, p.id DESC
            LIMIT :limit OFFSET :offset
        ";

        $query = $this->db->prepare($sql);

        foreach ($params as $key => $value) {
            $query->bindValue($key, $value);
        }

        $query->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $query->bindValue(':offset', $offset, PDO::PARAM_INT);

        $query->execute();

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Construit les filtres de recherche.
     */
    private function buildFilters(array $filters): array
    {
        $conditions = [];
        $params = [];

        $search = trim((string) ($filters['search'] ?? ''));

        if ($search !== '') {
            $conditions[] = "p.name LIKE :search";
            $params[':search'] = '%' . $search . '%';
        }

        $categoryId = (int) ($filters['category_id'] ?? 0);

        if ($categoryId > 0) {
            $conditions[] = "p.category_id = :category_id";
            $params[':category_id'] = $categoryId;
        }

        $availability = $filters['availability'] ?? '';

        if ($availability === '0' || $availability === '1') {
            $conditions[] = "p.is_available = :availability";
            $params[':availability'] = (int) $availability;
        }

        $where = '';

        if (!empty($conditions)) {
            $where = ' AND ' . implode(' AND ', $conditions);
        }

        return [$where, $params];
    }

    /**
     * Recherche un produit par son identifiant.
     */
    public function findById(int $id): ?array
    {
        $sql = "
            SELECT
                p.*,
                c.name AS category_name
            FROM products p
            INNER JOIN categories c ON c.id = p.category_id
            WHERE p.id = :id
            AND p.deleted_at IS NULL
            LIMIT 1
        ";

        $query = $this->db->prepare($sql);
        $query->execute([':id' => $id]);

        $product = $query->fetch(PDO::FETCH_ASSOC);

        return $product ?: null;
    }

    /**
     * Crée un produit.
     */
    public function create(array $data): bool
    {
        $sql = "
            INSERT INTO products (
                category_id,
                name,
                description,
                price,
                image,
                is_available,
                created_at,
                updated_at
            )
            VALUES (
                :category_id,
                :name,
                :description,
                :price,
                :image,
                :is_available,
                CURRENT_TIMESTAMP,
                CURRENT_TIMESTAMP
            )
        ";

        $query = $this->db->prepare($sql);

        return $query->execute([
            ':category_id' => (int) $data['category_id'],
            ':name' => trim((string) $data['name']),
            ':description' => trim((string) ($data['description'] ?? '')),
            ':price' => (int) $data['price'],
            ':image' => trim((string) ($data['image'] ?? '')) ?: null,
            ':is_available' => (int) ($data['is_available'] ?? 1),
        ]);
    }

    /**
     * Modifie un produit.
     */
    public function updateProductData(int $id, array $data): bool
    {
        $sql = "
            UPDATE products
            SET
                category_id = :category_id,
                name = :name,
                description = :description,
                price = :price,
                image = :image,
                is_available = :is_available,
                updated_at = CURRENT_TIMESTAMP
            WHERE id = :id
            AND deleted_at IS NULL
        ";

        $query = $this->db->prepare($sql);

        return $query->execute([
            ':category_id' => (int) $data['category_id'],
            ':name' => trim((string) $data['name']),
            ':description' => trim((string) ($data['description'] ?? '')),
            ':price' => (int) $data['price'],
            ':image' => trim((string) ($data['image'] ?? '')) ?: null,
            ':is_available' => (int) ($data['is_available'] ?? 1),
            ':id' => $id,
        ]);
    }

    /**
     * Suppression logique d'un produit.
     */
    public function softDelete(int $id): bool
    {
        $sql = "
            UPDATE products
            SET
                deleted_at = CURRENT_TIMESTAMP,
                updated_at = CURRENT_TIMESTAMP
            WHERE id = :id
            AND deleted_at IS NULL
        ";

        $query = $this->db->prepare($sql);

        return $query->execute([':id' => $id]);
    }
}
