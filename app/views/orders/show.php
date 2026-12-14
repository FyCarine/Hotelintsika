
<?php
$title = $title ?? 'Détail de la commande';

$order = $order ?? [];
$lines = $lines ?? [];
$history = $history ?? [];
$base = $base_url ?? '/';

$escape = $escape ?? static function ($value) {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
};

$orderId = (int) ($order['id'] ?? 0);
$status = $order['status'] ?? 'pending';

$statusLabels = [
    'pending' => 'En attente',
    'preparing' => 'En préparation',
    'ready' => 'Prête',
    'served' => 'Servie',
    'cancelled' => 'Annulée',
];

$statusLabel = $statusLabels[$status] ?? ucfirst($status);

$statusClass = [
    'pending' => 'pending',
    'preparing' => 'preparing',
    'ready' => 'ready',
    'served' => 'served',
    'cancelled' => 'cancelled',
][$status] ?? 'pending';

$isManager = in_array(
    $_SESSION['user']['role'] ?? '',
    ['gestionnaire', 'administrateur'],
    true
);

$isFinal = in_array($status, ['served', 'cancelled'], true);

$subtotal = 0;
foreach ($lines as $line) {
    $subtotal += (int) $line['quantity'] * (int) $line['unit_price'];
}
?>

<section class="order-detail-page">

    <!-- En-tête -->
    <div class="order-detail-heading">
        <div>
            <a href="<?= $escape($base . 'orders') ?>" class="order-back-link">
                <span>←</span> Retour aux commandes
            </a>

            <p class="order-eyebrow">Gestion des commandes</p>

            <div class="order-title-row">
                <h1>Commande #<?= $orderId ?></h1>
                <span class="order-status-badge <?= $escape($statusClass) ?>">
                    <?= $escape($statusLabel) ?>
                </span>
            </div>

            <p class="order-subtitle">
                Consultez les informations et le suivi de cette commande.
            </p>
        </div>
    </div>

    <!-- Messages -->
    <?php if (!empty($_SESSION['flash_success'])): ?>
        <div class="order-alert success">
            <span>✓</span>
            <?= $escape($_SESSION['flash_success']) ?>
        </div>
        <?php unset($_SESSION['flash_success']); ?>
    <?php endif; ?>

    <?php if (!empty($_SESSION['flash_error'])): ?>
        <div class="order-alert error">
            <span>!</span>
            <?= $escape($_SESSION['flash_error']) ?>
        </div>
        <?php unset($_SESSION['flash_error']); ?>
    <?php endif; ?>

    <!-- Informations principales -->
    <div class="order-detail-grid">

        <div class="order-detail-main">

            <!-- Informations client -->
            <article class="order-detail-card">
                <div class="order-card-heading">
                    <div>
                        <p class="order-eyebrow">Informations</p>
                        <h2>Client et commande</h2>
                    </div>
                    <span class="order-card-icon">♙</span>
                </div>

                <div class="order-info-grid">

                    <div class="order-info-item">
                        <span>Client</span>
                        <strong>
                            <?= $escape(
                                ($order['first_name'] ?? '') . ' ' .
                                ($order['last_name'] ?? '')
                            ) ?>
                        </strong>
                    </div>

                    <div class="order-info-item">
                        <span>Téléphone</span>
                        <strong><?= $escape($order['phone'] ?? '—') ?></strong>
                    </div>

                    <div class="order-info-item">
                        <span>Type de commande</span>
                        <strong>
                            <?= ($order['order_type'] ?? '') === 'sur_place'
                                ? 'Sur place'
                                : 'À emporter' ?>
                        </strong>
                    </div>

                    <div class="order-info-item">
                        <span>Créée par</span>
                        <strong><?= $escape($order['user_name'] ?? '—') ?></strong>
                    </div>

                    <div class="order-info-item order-info-full">
                        <span>Date de création</span>
                        <strong><?= $escape($order['created_at'] ?? '—') ?></strong>
                    </div>

                </div>
            </article>

            <!-- Produits commandés -->
            <article class="order-detail-card">
                <div class="order-card-heading">
                    <div>
                        <p class="order-eyebrow">Détail</p>
                        <h2>Produits commandés</h2>
                    </div>
                    <span class="order-card-count">
                        <?= count($lines) ?> produit(s)
                    </span>
                </div>

                <?php if (empty($lines)): ?>

                    <div class="order-empty-state">
                        <span>▤</span>
                        <p>Aucun produit enregistré dans cette commande.</p>
                    </div>

                <?php else: ?>

                    <div class="order-table-wrapper">
                        <table class="order-detail-table">
                            <thead>
                                <tr>
                                    <th>Produit</th>
                                    <th>Quantité</th>
                                    <th>Prix unitaire</th>
                                    <th class="text-right">Sous-total</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php foreach ($lines as $line): ?>
                                    <?php
                                    $quantity = (int) $line['quantity'];
                                    $unitPrice = (int) $line['unit_price'];
                                    $lineTotal = $quantity * $unitPrice;
                                    ?>

                                    <tr>
                                        <td>
                                            <strong>
                                                <?= $escape($line['product_name']) ?>
                                            </strong>
                                        </td>

                                        <td>
                                            <span class="order-quantity">
                                                × <?= $quantity ?>
                                            </span>
                                        </td>

                                        <td>
                                            <?= number_format($unitPrice, 0, ',', ' ') ?> Ar
                                        </td>

                                        <td class="text-right">
                                            <strong>
                                                <?= number_format($lineTotal, 0, ',', ' ') ?> Ar
                                            </strong>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                <?php endif; ?>
            </article>

            <!-- Historique -->
            <article class="order-detail-card">
                <div class="order-card-heading">
                    <div>
                        <p class="order-eyebrow">Suivi</p>
                        <h2>Historique des statuts</h2>
                    </div>
                    <span class="order-card-icon">◷</span>
                </div>

                <?php if (empty($history)): ?>

                    <div class="order-empty-state">
                        <span>◷</span>
                        <p>Aucun changement de statut enregistré.</p>
                    </div>

                <?php else: ?>

                    <div class="order-history-list">
                        <?php foreach ($history as $item): ?>
                            <div class="order-history-item">
                                <div class="order-history-marker"></div>

                                <div class="order-history-content">
                                    <strong>
                                        <?= $escape(
                                            $statusLabels[$item['new_status']]
                                            ?? $item['new_status']
                                        ) ?>
                                    </strong>

                                    <p>
                                        <?= $escape(
                                            $statusLabels[$item['old_status'] ?? '']
                                            ?? ($item['old_status'] ?? '—')
                                        ) ?>
                                        <span>→</span>
                                        <?= $escape(
                                            $statusLabels[$item['new_status']]
                                            ?? $item['new_status']
                                        ) ?>
                                    </p>

                                    <div class="order-history-meta">
                                        <span><?= $escape($item['user_name'] ?? '—') ?></span>
                                        <span><?= $escape($item['changed_at'] ?? '—') ?></span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                <?php endif; ?>
            </article>

        </div>

        <!-- Résumé et actions -->
        <aside class="order-detail-sidebar">

            <article class="order-detail-card order-total-card">
                <p class="order-eyebrow">Résumé financier</p>
                <h2>Récapitulatif</h2>

                <div class="order-total-row">
                    <span>Sous-total</span>
                    <strong><?= number_format($subtotal, 0, ',', ' ') ?> Ar</strong>
                </div>

                <div class="order-total-row">
                    <span>Remise</span>
                    <strong>
                        - <?= number_format((int) ($order['discount'] ?? 0), 0, ',', ' ') ?> Ar
                    </strong>
                </div>

                <div class="order-total-divider"></div>

                <div class="order-grand-total">
                    <span>Total à payer</span>
                    <strong>
                        <?= number_format((int) ($order['total_amount'] ?? 0), 0, ',', ' ') ?> Ar
                    </strong>
                </div>
            </article>

            <article class="order-detail-card order-actions-card">
                <p class="order-eyebrow">Gestion</p>
                <h2>Actions</h2>

                <?php if (!$isFinal): ?>

                    <form
                        method="post"
                        action="<?= $escape($base . 'orders/' . $orderId . '/status') ?>"
                        class="order-status-form"
                    >
                        <label for="orderStatus">Modifier le statut</label>

                        <select name="status" id="orderStatus" required>
                            <?php foreach ([
                                'pending' => 'En attente',
                                'preparing' => 'En préparation',
                                'ready' => 'Prête',
                                'served' => 'Servie',
                            ] as $value => $label): ?>
                                <option
                                    value="<?= $escape($value) ?>"
                                    <?= $status === $value ? 'selected' : '' ?>
                                >
                                    <?= $escape($label) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <button type="submit" class="order-primary-button">
                            Mettre à jour le statut
                        </button>
                    </form>

                    <?php if ($isManager): ?>
                        <div class="order-action-divider"></div>

                        <form
                            method="post"
                            action="<?= $escape($base . 'orders/' . $orderId . '/cancel') ?>"
                            onsubmit="return confirm('Annuler cette commande ?')"
                        >
                            <button type="submit" class="order-danger-button">
                                Annuler la commande
                            </button>
                        </form>
                    <?php endif; ?>

                <?php else: ?>

                    <div class="order-locked-message">
                        <span>✓</span>
                        <p>
                            Cette commande est terminée ou annulée.
                            Elle ne peut plus être modifiée.
                        </p>
                    </div>

                <?php endif; ?>
            </article>

        </aside>

    </div>

</section>
