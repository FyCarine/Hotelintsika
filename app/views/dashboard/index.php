<?php
$title = $title ?? 'Tableau de bord';
require __DIR__ . '/../layout/header.php';
?>

<div class="card">
    <h1>Tableau de bord</h1>
    <p class="muted">
        Bienvenue <?= htmlspecialchars($_SESSION['user']['name'] ?? '') ?>
        — rôle : <strong><?= htmlspecialchars($_SESSION['user']['role'] ?? '') ?></strong>
    </p>

    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1rem; margin-top: 1.5rem;">
        <div class="card" style="margin:0">
            <p class="muted" style="margin:0">Total commandes</p>
            <p style="font-size:1.8rem; font-weight:700; margin:0"><?= (int) $totalOrders ?></p>
        </div>
        <div class="card" style="margin:0">
            <p class="muted" style="margin:0">Commandes du jour</p>
            <p style="font-size:1.8rem; font-weight:700; margin:0"><?= (int) $todayOrders ?></p>
        </div>
        <div class="card" style="margin:0">
            <p class="muted" style="margin:0">En cours</p>
            <p style="font-size:1.8rem; font-weight:700; margin:0"><?= (int) $pendingOrders ?></p>
        </div>
        <div class="card" style="margin:0">
            <p class="muted" style="margin:0">Chiffre d'affaires</p>
            <p style="font-size:1.8rem; font-weight:700; margin:0"><?= number_format((int) $totalRevenue, 0, ',', ' ') ?> Ar</p>
        </div>
    </div>
</div>

<?php if (!empty($topProducts)): ?>
    <div class="card">
        <h2>Plats les plus vendus</h2>
        <table>
            <thead><tr><th>Plat</th><th>Quantité vendue</th></tr></thead>
            <tbody>
                <?php foreach ($topProducts as $p): ?>
                    <tr>
                        <td><?= htmlspecialchars($p['name']) ?></td>
                        <td><?= (int) $p['qty'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<div class="card">
    <h2>Commandes en cours</h2>
    <?php if (empty($recentOrders)): ?>
        <p>Aucune commande en cours.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr><th>#</th><th>Client</th><th>Statut</th><th>Montant</th><th>Date</th></tr>
            </thead>
            <tbody>
                <?php foreach ($recentOrders as $o): ?>
                    <tr>
                        <td><?= (int) $o['id'] ?></td>
                        <td><?= htmlspecialchars($o['first_name'] . ' ' . $o['last_name']) ?></td>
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