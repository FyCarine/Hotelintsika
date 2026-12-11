<?php

declare(strict_types=1);

namespace App\Model;

use flight\database\SimplePdo;

class OrderLine
{
    private SimplePdo $db;

    public function __construct(SimplePdo $db)
    {
        $this->db = $db;
    }

    public function findByOrder(int $orderId): array
    {
        $rows = $this->db->fetchAll(
            'SELECT ol.*, p.name AS product_name
             FROM order_lines ol
             JOIN products p ON p.id = ol.product_id
             WHERE ol.order_id = ?
             ORDER BY ol.id ASC',
            [$orderId]
        );
        return $this->toArray($rows);
    }

    public function create(int $orderId, int $productId, int $quantity, int $unitPrice): int
    {
        $this->db->runQuery(
            'INSERT INTO order_lines (order_id, product_id, quantity, unit_price)
             VALUES (?, ?, ?, ?)',
            [$orderId, $productId, $quantity, $unitPrice]
        );
        return (int) $this->db->lastInsertId();
    }

    public function delete(int $lineId): bool
    {
        $affected = $this->db->delete('order_lines', 'id = ?', [$lineId]);
        return $affected > 0;
    }

    public function deleteByOrder(int $orderId): bool
    {
        $affected = $this->db->delete('order_lines', 'order_id = ?', [$orderId]);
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