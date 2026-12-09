<?php

declare(strict_types=1);

namespace App\Model\Auth;

use flight\database\SimplePdo;

class User
{
    private SimplePdo $db;

    public function __construct(SimplePdo $db)
    {
        $this->db = $db;
    }

public function findByEmail(string $email): ?array
{
    $row = $this->db->fetchRow(
        'SELECT u.*, r.name AS role_name
         FROM users u
         JOIN roles r ON r.id = u.role_id
         WHERE u.email = ? AND u.is_active = 1
         LIMIT 1',
        [$email]
    );

    if ($row === null) {
        return null;
    }

    return $row->getData();
}

public function findById(int $id): ?array
{
    $row = $this->db->fetchRow(
        'SELECT u.*, r.name AS role_name
         FROM users u
         JOIN roles r ON r.id = u.role_id
         WHERE u.id = ? LIMIT 1',
        [$id]
    );

    if ($row === null) {
        return null;
    }

    return $row->getData();
}

    public function create(string $name, string $email, string $hash, int $roleId = 1): bool
    {
        return $this->db->run(
            'INSERT INTO users (role_id, name, email, password)
             VALUES (?, ?, ?, ?)',
            [$roleId, $name, $email, $hash]
        )->rowCount() > 0;
    }

    public function updatePassword(int $id, string $hash): bool
    {
        return $this->db->run(
            'UPDATE users SET password = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?',
            [$hash, $id]
        )->rowCount() > 0;
    }

    public function updateProfile(int $id, string $name, string $email): bool
    {
        return $this->db->run(
            'UPDATE users SET name = ?, email = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?',
            [$name, $email, $id]
        )->rowCount() > 0;
    }
}