<?php

declare(strict_types=1);

namespace App\Service;

use flight\database\SimplePdo;

class StatsService
{
    private SimplePdo $db;

    public function __construct(SimplePdo $db)
    {
        $this->db = $db;
    }

    public function getDashboardStats(): array
    {
        return [
            'totalOrders'   => $this->count('SELECT COUNT(*) AS n FROM orders'),
            'todayOrders'   => $this->count("SELECT COUNT(*) AS n FROM orders WHERE DATE(created_at) = DATE('now')"),
            'pendingOrders' => $this->count("SELECT COUNT(*) AS n FROM orders WHERE status IN ('pending', 'preparing', 'ready')"),
            'totalRevenue'  => $this->sum("SELECT COALESCE(SUM(total_amount - discount), 0) AS s FROM orders WHERE status != 'cancelled'"),
        ];
    }

    public function getTopProducts(int $limit = 5): array
    {
        $rows = $this->db->fetchAll(
            'SELECT p.name, SUM(ol.quantity) AS qty
             FROM order_lines ol
             JOIN products p ON p.id = ol.product_id
             GROUP BY p.id
             ORDER BY qty DESC
             LIMIT ?',
            [$limit]
        );

        $result = [];
        foreach ($rows as $row) {
            $result[] = $row instanceof \flight\util\Collection ? $row->getData() : $row;
        }
        return $result;
    }

    public function getRecentPendingOrders(int $limit = 5): array
    {
        $rows = $this->db->fetchAll(
            "SELECT o.id, o.status, o.total_amount, o.discount, o.created_at,
                    c.first_name, c.last_name
             FROM orders o
             JOIN customers c ON c.id = o.customer_id
             WHERE o.status IN ('pending', 'preparing', 'ready')
             ORDER BY o.id DESC
             LIMIT ?",
            [$limit]
        );

        $result = [];
        foreach ($rows as $row) {
            $result[] = $row instanceof \flight\util\Collection ? $row->getData() : $row;
        }
        return $result;
    }

private function count(string $sql): int
{
    $row = $this->db->fetchRow($sql);
    if ($row === null) {
        return 0;
    }

    $data = $row->getData();
    return isset($data['n']) ? (int) $data['n'] : 0;
}

private function sum(string $sql): int
{
    $row = $this->db->fetchRow($sql);
    if ($row === null) {
        return 0;
    }

    $data = $row->getData();
    return isset($data['s']) ? (int) $data['s'] : 0;
}
}
