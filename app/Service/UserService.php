<?php

declare(strict_types=1);

namespace App\Service;

use flight\database\SimplePdo;

class UserService
{
    private SimplePdo $db;

    public function __construct(SimplePdo $db)
    {
        $this->db = $db;
    }

    public function getAllUsers(): array
    {
        $rows = $this->db->fetchAll(
            'SELECT u.id, u.name, u.email, u.is_active, u.created_at, r.name AS role_name
             FROM users u
             JOIN roles r ON r.id = u.role_id
             ORDER BY u.id ASC'
        );

        $result = [];
        foreach ($rows as $row) {
            $result[] = $row instanceof \flight\util\Collection ? $row->getData() : $row;
        }
        return $result;
    }

    public function toggleActive(int $userId): bool
    {
        return $this->db->run(
            'UPDATE users SET is_active = CASE WHEN is_active = 1 THEN 0 ELSE 1 END, updated_at = CURRENT_TIMESTAMP WHERE id = ?',
            [$userId]
        )->rowCount() > 0;
    }
}