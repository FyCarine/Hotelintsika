<?php

declare(strict_types=1);

namespace App\Controller;

use App\Middleware\AuthMiddleware;
use App\Model\Order;
use App\Model\OrderLine;
use App\Service\OrderService;
use flight\database\SimplePdo;      // ← ajouter
use flight\Engine;
use App\Model\OrderStatusHistory;  // ← ajouter

class OrderController
{
    /** @var Engine<object> */
    private $app;
    private Order $orderModel;
    private OrderLine $lineModel;
    private OrderService $orderService;
    private OrderStatusHistory $historyModel;  // ← ajouter
    private SimplePdo $db;          // ← ajouter

    public function __construct(
        Engine $app,
        Order $orderModel,
        OrderLine $lineModel,
        OrderService $orderService,
        OrderStatusHistory $historyModel,  // ← ajouter
        SimplePdo $db               // ← ajouter
    ) {
        $this->app = $app;
        $this->orderModel = $orderModel;
        $this->lineModel = $lineModel;
        $this->orderService = $orderService;
        $this->historyModel = $historyModel;  // ← ajouter
        $this->db = $db;            // ← ajouter
    }

public function index(): void
{
    AuthMiddleware::requireRole($this->app, ['utilisateur', 'gestionnaire', 'administrateur']);

    $status = $_GET['status'] ?? '';
    $role   = $_SESSION['user']['role'];

    if ($role === 'utilisateur') {
        $orders = $this->orderModel->findByUser((int) $_SESSION['user']['id']);
    } else {
        $orders = $this->orderModel->findAll();
    }

    if ($status !== '') {
        $orders = array_values(array_filter($orders, fn($o) => $o['status'] === $status));
    }

    $this->app->render('orders/index', [
        'title'  => 'Commandes',
        'orders' => $orders,
        'status' => $status,
    ]);
}

    public function show($id): void
    {
        AuthMiddleware::requireRole($this->app, ['utilisateur', 'gestionnaire', 'administrateur']);

        $order = $this->orderModel->findById((int) $id);
        $history = $this->historyModel->findByOrder((int) $id);
// ... render avec 'history' => $history
        if ($order === null) {
            $this->app->halt(404, 'Commande introuvable');
            return;
        }

        // Un utilisateur ne voit que ses propres commandes
        if ($_SESSION['user']['role'] === 'utilisateur'
            && (int) $order['user_id'] !== (int) $_SESSION['user']['id']) {
            $this->app->halt(403, 'Accès refusé');
            return;
        }

        $lines = $this->lineModel->findByOrder((int) $id);

        $this->app->render('orders/show', [
            'title' => 'Commande #' . $id,
            'order' => $order,
            'lines' => $lines,
            'history' => $history,
        ]);
    }

public function create(): void
{
    AuthMiddleware::requireRole($this->app, ['utilisateur', 'gestionnaire', 'administrateur']);

    $customers = $this->db->fetchAll('SELECT id, first_name, last_name FROM customers WHERE deleted_at IS NULL ORDER BY last_name');
    $products = $this->db->fetchAll('SELECT id, name, price FROM products WHERE deleted_at IS NULL AND is_available = 1 ORDER BY name');

    $this->app->render('orders/create', [
        'title' => 'Nouvelle commande',
        'customers' => $this->toArray($customers),
        'products' => $this->toArray($products),
        'errors' => [],
    ]);
}

public function store(): void
{
    AuthMiddleware::requireRole($this->app, ['utilisateur', 'gestionnaire', 'administrateur']);

    $data = [
        'customer_id' => (int) ($_POST['customer_id'] ?? 0),
        'user_id' => (int) $_SESSION['user']['id'],
        'order_type' => $_POST['order_type'] ?? '',
        'discount' => (int) ($_POST['discount'] ?? 0),
        'lines' => [],
    ];

    // Récupérer les lignes du formulaire
    $productIds = $_POST['product_id'] ?? [];
    $quantities = $_POST['quantity'] ?? [];
    foreach ($productIds as $i => $pid) {
        if ((int) $pid > 0) {
            $product = $this->db->fetchRow('SELECT price FROM products WHERE id = ?', [(int) $pid]);
            $data['lines'][] = [
                'product_id' => (int) $pid,
                'quantity' => (int) ($quantities[$i] ?? 1),
                'unit_price' => (int) $product->getData()['price'],
            ];
        }
    }

    $result = $this->orderService->createOrder($data);

    if (is_int($result)) {
        $_SESSION['flash_success'] = 'Commande #' . $result . ' créée.';
        $this->app->redirect('/orders/' . $result);
        return;
    }

    // Erreur
    $customers = $this->db->fetchAll('SELECT id, first_name, last_name FROM customers WHERE deleted_at IS NULL');
    $products = $this->db->fetchAll('SELECT id, name, price FROM products WHERE deleted_at IS NULL AND is_available = 1');

    $this->app->render('orders/create', [
        'title' => 'Nouvelle commande',
        'customers' => $this->toArray($customers),
        'products' => $this->toArray($products),
        'errors' => [$result],
        'old' => $data,
    ]);
}

private function toArray(array $rows): array
{
    $result = [];
    foreach ($rows as $row) {
        $result[] = $row instanceof \flight\util\Collection ? $row->getData() : $row;
    }
    return $result;
}

public function updateStatus($id): void
{
    AuthMiddleware::requireRole($this->app, ['utilisateur', 'gestionnaire', 'administrateur']);

    $order = $this->orderModel->findById((int) $id);
    if ($order === null) {
        $this->app->halt(404);
        return;
    }

    // Un utilisateur ne modifie que ses propres commandes
    if ($_SESSION['user']['role'] === 'utilisateur'
        && (int) $order['user_id'] !== (int) $_SESSION['user']['id']) {
        $this->app->halt(403);
        return;
    }

    $newStatus = $_POST['status'] ?? '';
     $error = $this->orderService->changeStatus((int) $id, $newStatus, (int) $_SESSION['user']['id']);

    if ($error !== null) {
        $_SESSION['flash_error'] = $error;
    } else {
        $_SESSION['flash_success'] = 'Statut mis à jour.';
    }
    $this->app->redirect('/orders/' . $id);
}

public function cancel($id): void
{
    AuthMiddleware::requireRole($this->app, ['gestionnaire', 'administrateur']);

    $error = $this->orderService->cancel((int) $id);
    if ($error !== null) {
        $_SESSION['flash_error'] = $error;
    } else {
        $_SESSION['flash_success'] = 'Commande annulée.';
    }
    $this->app->redirect('/orders/' . $id);
}
}