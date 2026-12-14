<?php

declare(strict_types=1);

namespace App\Model;

use flight\database\SimplePdo;

class OrderStatusHistory
{
    private SimplePdo $db;

    public function __construct(SimplePdo $db)
    {
        $this->db = $db;
    }

    public function add(int $orderId, ?string $oldStatus, string $newStatus, int $changedBy): void
    {
        $this->db->runQuery(
            'INSERT INTO order_status_history (order_id, old_status, new_status, changed_by) VALUES (?, ?, ?, ?)',
            [$orderId, $oldStatus, $newStatus, $changedBy]
        );
    }

    public function findByOrder(int $orderId): array
    {
        $rows = $this->db->fetchAll(
            'SELECT h.*, u.name AS user_name
             FROM order_status_history h
             JOIN users u ON u.id = h.changed_by
             WHERE h.order_id = ?
             ORDER BY h.id ASC',
            [$orderId]
        );

        $result = [];
        foreach ($rows as $row) {
            $result[] = $row instanceof \flight\util\Collection ? $row->getData() : $row;
        }
        return $result;
    }
}