<?php
$title = $title ?? 'Commandes';
require __DIR__ . '/../layout/header.php';
?>

<div class="card">
    <h1>Commandes</h1>

    <p>
        <a href="<?= htmlspecialchars($base_url ?? '/') ?>orders/create" class="btn">+ Nouvelle commande</a>
    </p>

    <!-- Filtre par statut -->
    <form method="get" action="<?= htmlspecialchars($base_url ?? '/') ?>orders" style="margin-bottom: 16px;">
        <label>Filtrer par statut
            <select name="status" onchange="this.form.submit()">
                <option value="">Tous</option>
                <option value="pending"   <?= ($status ?? '') === 'pending'   ? 'selected' : '' ?>>En attente</option>
                <option value="preparing" <?= ($status ?? '') === 'preparing' ? 'selected' : '' ?>>En préparation</option>
                <option value="ready"     <?= ($status ?? '') === 'ready'     ? 'selected' : '' ?>>Prête</option>
                <option value="served"    <?= ($status ?? '') === 'served'    ? 'selected' : '' ?>>Servie</option>
                <option value="cancelled" <?= ($status ?? '') === 'cancelled' ? 'selected' : '' ?>>Annulée</option>
            </select>
        </label>
    </form>

    <?php if (empty($orders)): ?>
        <p>Aucune commande pour le moment.
            <?php if (!empty($status)): ?>
                <a href="<?= htmlspecialchars($base_url ?? '/') ?>orders">Retirer le filtre</a>
            <?php endif; ?>
        </p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Client</th>
                    <th>Type</th>
                    <th>Statut</th>
                    <th>Total</th>
                    <th>Date</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $o): ?>
                    <tr>
                        <td><?= (int) $o['id'] ?></td>
                        <td><?= htmlspecialchars($o['first_name'] . ' ' . $o['last_name']) ?></td>
                        <td><?= $o['order_type'] === 'sur_place' ? 'Sur place' : 'À emporter' ?></td>
                        <td><?= htmlspecialchars($o['status']) ?></td>
                        <td><?= number_format((int) $o['total_amount'], 0, ',', ' ') ?> Ar</td>
                        <td class="muted"><?= htmlspecialchars($o['created_at']) ?></td>
                        <td><a href="<?= htmlspecialchars($base_url ?? '/') ?>orders/<?= (int) $o['id'] ?>">Voir</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>