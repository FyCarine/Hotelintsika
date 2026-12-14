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
        $this->db->runQuery(
            'INSERT INTO users (role_id, name, email, password)
             VALUES (?, ?, ?, ?)',
            [$roleId, $name, $email, $hash]
        );
        return true; // si runQuery n'a pas lancé d'exception, l'INSERT a réussi
    }

    public function updatePassword(int $id, string $hash): bool
    {
        $affected = $this->db->runQuery(
            'UPDATE users SET password = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?',
            [$hash, $id]
        )->rowCount();
        return $affected > 0;
    }

    public function updateProfile(int $id, string $name, string $email): bool
    {
        $affected = $this->db->runQuery(
            'UPDATE users SET name = ?, email = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?',
            [$name, $email, $id]
        )->rowCount();
        return $affected > 0;
    }

    public function markEmailVerified(int $id): bool
    {
        $affected = $this->db->runQuery(
            'UPDATE users SET email_verified_at = CURRENT_TIMESTAMP, updated_at = CURRENT_TIMESTAMP WHERE id = ?',
            [$id]
        )->rowCount();
        return $affected > 0;
    }
}