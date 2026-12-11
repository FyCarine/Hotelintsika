<?php

declare(strict_types=1);

namespace App\Model;

use flight\database\SimplePdo;

class Order
{
    private SimplePdo $db;

    public function __construct(SimplePdo $db)
    {
        $this->db = $db;
    }

    public function findAll(): array
    {
        $rows = $this->db->fetchAll(
            'SELECT o.*, c.first_name, c.last_name, u.name AS user_name
             FROM orders o
             JOIN customers c ON c.id = o.customer_id
             JOIN users u ON u.id = o.user_id
             ORDER BY o.id DESC'
        );
        return $this->toArray($rows);
    }

    public function findById(int $id): ?array
    {
        $row = $this->db->fetchRow(
            'SELECT o.*, c.first_name, c.last_name, c.phone, c.email, u.name AS user_name
             FROM orders o
             JOIN customers c ON c.id = o.customer_id
             JOIN users u ON u.id = o.user_id
             WHERE o.id = ? LIMIT 1',
            [$id]
        );
        return $row === null ? null : $row->getData();
    }

    public function findByUser(int $userId): array
    {
        $rows = $this->db->fetchAll(
            'SELECT o.*, c.first_name, c.last_name
             FROM orders o
             JOIN customers c ON c.id = o.customer_id
             WHERE o.user_id = ?
             ORDER BY o.id DESC',
            [$userId]
        );
        return $this->toArray($rows);
    }

    /**
     * Crée une commande. Utilise runQuery() car SimplePdo n'a pas de run().
     */
    public function create(
        int $customerId,
        int $userId,
        string $orderType,
        string $status = 'pending',
        int $totalAmount = 0,
        int $discount = 0
    ): int {
        $this->db->runQuery(
            'INSERT INTO orders (customer_id, user_id, order_type, status, total_amount, discount)
             VALUES (?, ?, ?, ?, ?, ?)',
            [$customerId, $userId, $orderType, $status, $totalAmount, $discount]
        );
        return (int) $this->db->lastInsertId();
    }

    public function updateStatus(int $id, string $status): bool
    {
        $affected = $this->db->update(
            'orders',
            ['status' => $status],
            'id = ?',
            [$id]
        );
        return $affected > 0;
    }

    public function updateTotals(int $id, int $totalAmount, int $discount): bool
    {
        $affected = $this->db->update(
            'orders',
            ['total_amount' => $totalAmount, 'discount' => $discount],
            'id = ?',
            [$id]
        );
        return $affected > 0;
    }

    public function updateType(int $id, string $orderType): bool
    {
        $affected = $this->db->update(
            'orders',
            ['order_type' => $orderType],
            'id = ?',
            [$id]
        );
        return $affected > 0;
    }

    private function toArray(array $rows): array
    {
        $result = [];
        foreach ($rows as $row) {
            $result[] = $row instanceof \flight\util\Collection ? $row->getData() : $row;
        }
        return $result;
    }
}