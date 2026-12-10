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

        $name = trim($data['name'] ?? '');
        $description = trim($data['description'] ?? '');

        if ($name === '') {
            $errors['name'] = 'Le nom de la catégorie est obligatoire.';
        } elseif (mb_strlen($name) > 100) {
            $errors['name'] = 'Le nom ne doit pas dépasser 100 caractères.';
        } else {
            $sql = 'SELECT id FROM categories WHERE name = :name';
            $params = [':name' => $name];

            if ($excludeId !== null) {
                $sql .= ' AND id != :id';
                $params[':id'] = $excludeId;
            }

            $sql .= ' LIMIT 1';

            $existing = $this->db->fetchRow($sql, $params);

            if ($existing !== false && $existing !== null) {
                $errors['name'] = 'Cette catégorie existe déjà.';
            }
        }

        if (mb_strlen($description) > 500) {
            $errors['description'] = 'La description ne doit pas dépasser 500 caractères.';
        }

        return $errors;
    }

    /**
     * Récupère toutes les catégories avec le nombre de produits associés.
     */
    public function getAll(): array
    {
        $sql = "
            SELECT
                c.id,
                c.name,
                c.description,
                c.created_at,
                c.updated_at,
                COUNT(p.id) AS product_count
            FROM categories c
            LEFT JOIN products p ON p.category_id = c.id
            GROUP BY c.id
            ORDER BY c.name ASC
        ";

        $rows = $this->db->fetchAll($sql);

        return $this->normalizeRows($rows);
    }

    /**
     * Récupère une catégorie par son identifiant.
     */
    public function findById(int $id): ?array
    {
        $sql = "
            SELECT
                c.id,
                c.name,
                c.description,
                c.created_at,
                c.updated_at,
                COUNT(p.id) AS product_count
            FROM categories c
            LEFT JOIN products p ON p.category_id = c.id
            WHERE c.id = :id
            GROUP BY c.id
            LIMIT 1
        ";

        $row = $this->db->fetchRow($sql, [':id' => $id]);

        if (!$row) {
            return null;
        }

        return $this->normalizeRow($row);
    }

    /**
     * Crée une catégorie.
     */
    public function create(array $data): bool
    {
        $sql = "
            INSERT INTO categories (name, description, created_at, updated_at)
            VALUES (:name, :description, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP)
        ";

        $stmt = $this->db->runQuery($sql, [
            ':name' => trim($data['name']),
            ':description' => trim($data['description'] ?? ''),
        ]);

        return $stmt !== false;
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

        $stmt = $this->db->runQuery($sql, [
            ':name' => trim($data['name']),
            ':description' => trim($data['description'] ?? ''),
            ':id' => $id,
        ]);

        return $stmt !== false;
    }

    /**
     * Vérifie si une catégorie possède des produits.
     */
    public function hasProducts(int $id): bool
    {
        $row = $this->db->fetchRow(
            'SELECT COUNT(*) AS total FROM products WHERE category_id = :id',
            [':id' => $id]
        );

        return (int) ($row['total'] ?? 0) > 0;
    }

    /**
     * Supprime une catégorie sans produits associés.
     */
    public function deleteCategory(int $id): bool
    {
        if ($this->hasProducts($id)) {
            return false;
        }

        $stmt = $this->db->runQuery(
            'DELETE FROM categories WHERE id = :id',
            [':id' => $id]
        );

        return $stmt !== false;
    }

    /**
     * Convertit les résultats SimplePdo en tableaux.
     */
    private function normalizeRows(array $rows): array
    {
        $result = [];

        foreach ($rows as $row) {
            $result[] = $this->normalizeRow($row);
        }

        return $result;
    }

    private function normalizeRow($row): array
    {
        if ($row instanceof \flight\util\Collection) {
            return $row->getData();
        }

        return (array) $row;
    }
}
