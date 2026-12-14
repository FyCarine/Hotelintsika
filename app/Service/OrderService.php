<?php

declare(strict_types=1);

namespace App\Service;

use App\Model\Order;
use App\Model\OrderLine;
use App\Model\OrderStatusHistory;

class OrderService
{
    private Order $orderModel;
    private OrderLine $lineModel;

    private OrderStatusHistory $historyModel;

    public function __construct(Order $orderModel, OrderLine $lineModel, OrderStatusHistory $historyModel)
    {
        $this->orderModel = $orderModel;
        $this->lineModel = $lineModel;
        $this->historyModel = $historyModel;
    }

    private const TRANSITIONS = [
    'pending'   => ['preparing', 'cancelled'],
    'preparing' => ['ready', 'cancelled'],
    'ready'     => ['served', 'cancelled'],
    'served'    => [],  // terminal
    'cancelled' => [],  // terminal
];
    /**
     * Crée une commande complète avec ses lignes et calcule le total.
     *
     * @param array{customer_id:int, user_id:int, order_type:string, discount:int, lines:array} $data
     * @return int|string  ID de la commande ou message d'erreur
     */
    public function createOrder(array $data)
    {
        $errors = $this->validate($data);
        if (!empty($errors)) {
            return implode(' ', $errors);
        }

        $orderId = $this->orderModel->create(
            (int) $data['customer_id'],
            (int) $data['user_id'],
            $data['order_type'],
            'pending',
            0,
            (int) ($data['discount'] ?? 0)
        );

        foreach ($data['lines'] as $line) {
            $this->lineModel->create(
                $orderId,
                (int) $line['product_id'],
                (int) $line['quantity'],
                (int) $line['unit_price']
            );
        }

        $this->recalculateTotal($orderId);

        return $orderId;
    }

    /**
     * Recalcule le total d'une commande à partir de ses lignes.
     */
    public function recalculateTotal(int $orderId): void
    {
        $lines = $this->lineModel->findByOrder($orderId);
        $total = 0;
        foreach ($lines as $line) {
            $total += (int) $line['quantity'] * (int) $line['unit_price'];
        }

        $order = $this->orderModel->findById($orderId);
        $discount = (int) ($order['discount'] ?? 0);
        $finalTotal = max(0, $total - $discount);

        $this->orderModel->updateTotals($orderId, $finalTotal, $discount);
    }

    /**
     * Règles de validation d'une commande.
     *
     * @param array $data
     * @return string[]
     */
    public function validate(array $data): array
    {
        $errors = [];

        if (empty($data['customer_id'])) {
            $errors[] = 'Client requis.';
        }
        if (!in_array($data['order_type'] ?? '', ['sur_place', 'a_emporter'], true)) {
            $errors[] = 'Type de commande invalide.';
        }
        if (empty($data['lines']) || !is_array($data['lines'])) {
            $errors[] = 'Au moins un produit requis.';
        } else {
            foreach ($data['lines'] as $i => $line) {
                if (empty($line['product_id'])) {
                    $errors[] = 'Ligne ' . ($i + 1) . ' : produit requis.';
                }
                if ((int) ($line['quantity'] ?? 0) < 1) {
                    $errors[] = 'Ligne ' . ($i + 1) . ' : quantité invalide.';
                }
                if ((int) ($line['unit_price'] ?? 0) <= 0) {
                    $errors[] = 'Ligne ' . ($i + 1) . ' : prix unitaire invalide.';
                }
            }
        }

        $discount = (int) ($data['discount'] ?? 0);
        if ($discount < 0) {
            $errors[] = 'Remise négative impossible.';
        }

        return $errors;
    }

    /**
     * Un statut est-il modifiable ?
     */
    public function canEdit(string $status): bool
    {
        return !in_array($status, ['served', 'cancelled'], true);
    }

    /**
     * Un statut peut-il être annulé ?
     */
    public function canCancel(string $status): bool
    {
        return !in_array($status, ['served', 'cancelled'], true);
    }

    /**
     * Change le statut d'une commande en respectant les règles.
     */
    public function changeStatus(int $orderId, string $newStatus, int $changedBy): ?string
{
    $allowed = ['pending', 'preparing', 'ready', 'served', 'cancelled'];
    if (!in_array($newStatus, $allowed, true)) {
        return 'Statut invalide.';
    }

    $order = $this->orderModel->findById($orderId);
    if ($order === null) {
        return 'Commande introuvable.';
    }

    $current = $order['status'];

    // Vérifier la transition autorisée
    if (!in_array($newStatus, self::TRANSITIONS[$current] ?? [], true)) {
        return "Transition non autorisée : {$current} → {$newStatus}.";
    }

    // Mettre à jour + enregistrer l'historique
    $this->orderModel->updateStatus($orderId, $newStatus);
    $this->historyModel->add($orderId, $current, $newStatus, $changedBy);

    return null;
}
    /**
     * Annule une commande (statut cancelled, historique conservé).
     */
    public function cancel(int $orderId): ?string
    {
        $order = $this->orderModel->findById($orderId);
        if ($order === null) {
            return 'Commande introuvable.';
        }
        if (!$this->canCancel($order['status'])) {
            return 'Cette commande ne peut plus être annulée.';
        }

        $this->orderModel->updateStatus($orderId, 'cancelled');
        return null;
    }
}