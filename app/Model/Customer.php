<?php

declare(strict_types=1);

namespace App\Model;

use flight\ActiveRecord;
use flight\database\SimplePdo;

class Customer extends ActiveRecord
{
    private SimplePdo $db;

    public function __construct(SimplePdo $databaseConnection)
    {
        parent::__construct($databaseConnection, 'customers');

        $this->db = $databaseConnection;
    }

    /**
     * Compte les clients qui ne sont pas supprimés.
     */
    public function countActive(): int
    {
        $query = $this->db->query(
            "SELECT COUNT(*) AS total
             FROM customers
             WHERE deleted_at IS NULL"
        );

        return (int) $query->fetch()['total'];
    }

    /**
     * Récupère les clients d'une page.
     */
    public function getPaginated(int $page, int $perPage): array
    {
        $offset = ($page - 1) * $perPage;

        $query = $this->db->query(
            "SELECT *
             FROM customers
             WHERE deleted_at IS NULL
             ORDER BY id DESC
             LIMIT $perPage OFFSET $offset"
        );

        return $query->fetchAll();
    }
}
