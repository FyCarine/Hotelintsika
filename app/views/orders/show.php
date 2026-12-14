<?php
$title = $title ?? 'Commande';
require __DIR__ . '/../layout/header.php';
?>

<div class="card">
    <p class="muted">
        <a href="<?= htmlspecialchars($base_url ?? '/') ?>orders">← Retour aux commandes</a>
    </p>

    <h1>Commande #<?= (int) $order['id'] ?></h1>

    <?php if (!empty($_SESSION['flash_success'])): ?>
        <div class="flash success"><?= htmlspecialchars($_SESSION['flash_success']) ?></div>
        <?php unset($_SESSION['flash_success']); ?>
    <?php endif; ?>
    <?php if (!empty($_SESSION['flash_error'])): ?>
        <div class="flash error"><?= htmlspecialchars($_SESSION['flash_error']) ?></div>
        <?php unset($_SESSION['flash_error']); ?>
    <?php endif; ?>

    <p><strong>Client :</strong> <?= htmlspecialchars($order['first_name'] . ' ' . $order['last_name']) ?></p>
    <p><strong>Téléphone :</strong> <?= htmlspecialchars($order['phone'] ?? '—') ?></p>
    <p><strong>Type :</strong> <?= $order['order_type'] === 'sur_place' ? 'Sur place' : 'À emporter' ?></p>
    <p><strong>Statut :</strong> <?= htmlspecialchars($order['status']) ?></p>
    <p><strong>Créée par :</strong> <?= htmlspecialchars($order['user_name']) ?></p>
    <p><strong>Date :</strong> <?= htmlspecialchars($order['created_at']) ?></p>

    <h2>Lignes</h2>
    <?php if (empty($lines)): ?>
        <p>Aucune ligne.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr><th>Produit</th><th>Quantité</th><th>Prix unitaire</th><th>Sous-total</th></tr>
            </thead>
            <tbody>
                <?php foreach ($lines as $l): ?>
                    <tr>
                        <td><?= htmlspecialchars($l['product_name']) ?></td>
                        <td><?= (int) $l['quantity'] ?></td>
                        <td><?= number_format((int) $l['unit_price'], 0, ',', ' ') ?> Ar</td>
                        <td><?= number_format((int) $l['quantity'] * (int) $l['unit_price'], 0, ',', ' ') ?> Ar</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <h2>Totaux</h2>
    <p><strong>Remise :</strong> <?= number_format((int) $order['discount'], 0, ',', ' ') ?> Ar</p>
    <p><strong>Total :</strong> <?= number_format((int) $order['total_amount'], 0, ',', ' ') ?> Ar</p>

    <hr>

    <h2>Actions</h2>

    <?php if (!in_array($order['status'], ['served', 'cancelled'], true)): ?>
        <form method="post" action="<?= htmlspecialchars($base_url ?? '/') ?>orders/<?= (int) $order['id'] ?>/status" style="display:inline">
            <label>Nouveau statut
                <select name="status">
                    <option value="pending"   <?= $order['status']==='pending'   ? 'selected' : '' ?>>En attente</option>
                    <option value="preparing" <?= $order['status']==='preparing' ? 'selected' : '' ?>>En préparation</option>
                    <option value="ready"     <?= $order['status']==='ready'     ? 'selected' : '' ?>>Prête</option>
                    <option value="served">Servie</option>
                </select>
            </label>
            <button type="submit">Changer le statut</button>
        </form>

        <?php if (in_array($_SESSION['user']['role'], ['gestionnaire', 'administrateur'], true)): ?>
            <form method="post"
                  action="<?= htmlspecialchars($base_url ?? '/') ?>orders/<?= (int) $order['id'] ?>/cancel"
                  onsubmit="return confirm('Annuler cette commande ?')"
                  style="display:inline">
                <button type="submit" class="btn-danger">Annuler la commande</button>
            </form>
        <?php endif; ?>
    <?php else: ?>
        <p class="muted">Cette commande ne peut plus être modifiée.</p>
    <?php endif; ?>

    <h2>Historique</h2>
<?php if (empty($history)): ?>
    <p class="muted">Aucun changement de statut.</p>
<?php else: ?>
    <table>
        <thead><tr><th>Date</th><th>De</th><th>Vers</th><th>Par</th></tr></thead>
        <tbody>
            <?php foreach ($history as $h): ?>
                <tr>
                    <td class="muted"><?= htmlspecialchars($h['changed_at']) ?></td>
                    <td><?= htmlspecialchars($h['old_status'] ?? '—') ?></td>
                    <td><?= htmlspecialchars($h['new_status']) ?></td>
                    <td><?= htmlspecialchars($h['user_name']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>