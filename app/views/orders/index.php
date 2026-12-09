<?php
$title = $title ?? 'Commandes en cours';
require __DIR__ . '/../layout/header.php';
?>

<div class="card">
    <h1>Commandes en cours</h1>
    <p class="muted">Commandes à préparer ou à servir.</p>

    <?php if (empty($orders)): ?>
        <p>Aucune commande en cours pour le moment.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Client</th>
                    <th>Type</th>
                    <th>Statut</th>
                    <th>Montant</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $o): ?>
                    <tr>
                        <td><?= (int) $o['id'] ?></td>
                        <td><?= htmlspecialchars($o['first_name'] . ' ' . $o['last_name']) ?></td>
                        <td><?= $o['order_type'] === 'sur_place' ? 'Sur place' : 'À emporter' ?></td>
                        <td><?= htmlspecialchars($o['status']) ?></td>
                        <td><?= number_format((int) $o['total_amount'] - (int) $o['discount'], 0, ',', ' ') ?> Ar</td>
                        <td class="muted"><?= htmlspecialchars($o['created_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>