<?php
require __DIR__ . '/../vendor/autoload.php';
$config = new App\Utils\Config(require __DIR__ . '/../app/config/config.php');
$db = App\Utils\DatabaseFactory::create($config);

$order = new App\Model\Order($db);
$line = new App\Model\OrderLine($db);

$id = $order->create(1, 1, 'sur_place', 'pending', 0, 0);
echo "Commande créée : #$id\n";

$line->create($id, 1, 2, 12000);
$line->create($id, 3, 1, 3000);

print_r($order->findById($id));
print_r($line->findByOrder($id));

$orderService = new App\Service\OrderService($order, $line);

// Test calcul total
$orderId2 = $orderService->createOrder([
    'customer_id' => 1,
    'user_id' => 1,
    'order_type' => 'sur_place',
    'discount' => 1000,
    'lines' => [
        ['product_id' => 1, 'quantity' => 2, 'unit_price' => 12000],
        ['product_id' => 3, 'quantity' => 1, 'unit_price' => 3000],
    ],
]);

echo "Commande #$orderId2 :\n";
print_r($order->findById($orderId2));
echo "Lignes :\n";
print_r($line->findByOrder($orderId2));

// Test annulation
$err = $orderService->cancel($orderId2);
echo $err === null ? "Annulée OK\n" : "Erreur : $err\n";