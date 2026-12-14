<?php

declare(strict_types=1);

namespace App\Model;

use flight\database\SimplePdo;

class EmailVerification
{
    private SimplePdo $db;

    public function __construct(SimplePdo $db)
    {
        $this->db = $db;
    }

    public function invalidateOldTokens(int $userId): void
    {
        $this->db->runQuery(
            'UPDATE email_verifications SET used_at = ? WHERE user_id = ? AND used_at IS NULL',
            [time(), $userId]
        );
    }

    public function create(int $userId, string $tokenHash, int $expiresAt): int
    {
        $this->db->runQuery(
            'INSERT INTO email_verifications (user_id, token_hash, expires_at) VALUES (?, ?, ?)',
            [$userId, $tokenHash, $expiresAt]
        );
        return (int) $this->db->lastInsertId();
    }

    public function findValidByHash(string $tokenHash): ?array
    {
        $row = $this->db->fetchRow(
            'SELECT * FROM email_verifications WHERE token_hash = ? AND used_at IS NULL AND expires_at > ?',
            [$tokenHash, time()]
        );
        return $row === null ? null : $row->getData();
    }

    public function consume(int $id): bool
    {
        return $this->db->runQuery(
            'UPDATE email_verifications SET used_at = ? WHERE id = ? AND used_at IS NULL',
            [time(), $id]
        )->rowCount() === 1;
    }
}