<?php

declare(strict_types=1);

namespace App\Service;

use flight\database\SimplePdo;

class OrderService
{
    private SimplePdo $db;

    public function __construct(SimplePdo $db)
    {
        $this->db = $db;
    }

    public function getPendingOrders(): array
    {
        $rows = $this->db->fetchAll(
            "SELECT o.id, o.status, o.order_type, o.total_amount, o.discount, o.created_at,
                    c.first_name, c.last_name
             FROM orders o
             JOIN customers c ON c.id = o.customer_id
             WHERE o.status IN ('pending', 'preparing', 'ready')
             ORDER BY o.id DESC"
        );

        $result = [];
        foreach ($rows as $row) {
            $result[] = $row instanceof \flight\util\Collection ? $row->getData() : $row;
        }
        return $result;
    }
}