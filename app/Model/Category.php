<?php

declare(strict_types=1);

namespace App\Model;

use flight\ActiveRecord;
use flight\database\SimplePdo;
use PDO;

class Category extends ActiveRecord
{
    private SimplePdo $db;

    public function __construct(SimplePdo $databaseConnection)
    {
        parent::__construct($databaseConnection, 'categories');
        $this->db = $databaseConnection;
    }

    /**
     * Valide les données d'une catégorie.
     */
    public function validate(array $data, ?int $excludeId = null): array
    {
        $errors = [];

        $name = trim((string) ($data['name'] ?? ''));
        $description = trim((string) ($data['description'] ?? ''));

        if ($name === '') {
            $errors['name'] = 'Le nom de la catégorie est obligatoire.';
        } elseif (mb_strlen($name) > 100) {
            $errors['name'] = 'Le nom ne doit pas dépasser 100 caractères.';
        } else {
            $sql = "SELECT id FROM categories WHERE name = :name";
            $params = [':name' => $name];

            if ($excludeId !== null) {
                $sql .= " AND id != :id";
                $params[':id'] = $excludeId;
            }

            $query = $this->db->prepare($sql);
            $query->execute($params);

            if ($query->fetch(PDO::FETCH_ASSOC)) {
                $errors['name'] = 'Cette catégorie existe déjà.';
            }
        }

        if (mb_strlen($description) > 500) {
            $errors['description'] = 'La description ne doit pas dépasser 500 caractères.';
        }

        return $errors;
    }

    /**
     * Récupère toutes les catégories.
     */
    public function getAll(): array
    {
        $sql = "
            SELECT
                c.*,
                COUNT(p.id) AS product_count
            FROM categories c
            LEFT JOIN products p ON p.category_id = c.id
            GROUP BY c.id
            ORDER BY c.name ASC
        ";

        $query = $this->db->query($sql);

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Recherche une catégorie par son identifiant.
     */
    public function findById(int $id): ?array
    {
        $sql = "
            SELECT
                c.*,
                COUNT(p.id) AS product_count
            FROM categories c
            LEFT JOIN products p ON p.category_id = c.id
            WHERE c.id = :id
            GROUP BY c.id
        ";

        $query = $this->db->prepare($sql);
        $query->execute([':id' => $id]);

        $category = $query->fetch(PDO::FETCH_ASSOC);

        return $category ?: null;
    }

    /**
     * Crée une catégorie.
     */
    public function create(array $data): bool
    {
        $sql = "
            INSERT INTO categories (
                name,
                description,
                created_at,
                updated_at
            )
            VALUES (
                :name,
                :description,
                CURRENT_TIMESTAMP,
                CURRENT_TIMESTAMP
            )
        ";

        $query = $this->db->prepare($sql);

        return $query->execute([
            ':name' => trim((string) $data['name']),
            ':description' => trim((string) ($data['description'] ?? '')),
        ]);
    }

    /**
     * Modifie une catégorie.
     */
    public function updateCategoryData(int $id, array $data): bool
    {
        $sql = "
            UPDATE categories
            SET
                name = :name,
                description = :description,
                updated_at = CURRENT_TIMESTAMP
            WHERE id = :id
        ";

        $query = $this->db->prepare($sql);

        return $query->execute([
            ':name' => trim((string) $data['name']),
            ':description' => trim((string) ($data['description'] ?? '')),
            ':id' => $id,
        ]);
    }

    /**
     * Vérifie si une catégorie contient des produits actifs.
     */
    public function hasProducts(int $id): bool
    {
        $sql = "
            SELECT COUNT(*) AS total
            FROM products
            WHERE category_id = :id
            AND deleted_at IS NULL
        ";

        $query = $this->db->prepare($sql);
        $query->execute([':id' => $id]);

        $result = $query->fetch(PDO::FETCH_ASSOC);

        return (int) ($result['total'] ?? 0) > 0;
    }

    /**
     * Supprime une catégorie vide.
     */
    public function deleteCategory(int $id): bool
    {
        if ($this->hasProducts($id)) {
            return false;
        }

        $sql = "DELETE FROM categories WHERE id = :id";

        $query = $this->db->prepare($sql);

        return $query->execute([':id' => $id]);
    }
}