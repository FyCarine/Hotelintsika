<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Service\StatsService;
use flight\database\SimplePdo;
use PHPUnit\Framework\TestCase;

class StatsServiceTest extends TestCase
{
    public function testDashboardRevenueSumsOrderAmountsLessDiscountsAndExcludesCancelled(): void
    {
        $db = new SimplePdo('sqlite::memory:');
        $db->exec('CREATE TABLE orders (id INTEGER PRIMARY KEY, total_amount INTEGER, discount INTEGER, status TEXT, created_at TEXT)');
        $db->exec("INSERT INTO orders (total_amount, discount, status, created_at) VALUES (10000, 1000, 'completed', '2026-12-09'), (5000, 500, 'pending', '2026-12-09'), (9000, 0, 'cancelled', '2026-12-09')");

        $stats = (new StatsService($db))->getDashboardStats();

        $this->assertSame(13500, $stats['totalRevenue']);
    }
}
