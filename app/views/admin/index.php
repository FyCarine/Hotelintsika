<?php
$title = $title ?? 'Administration';
require __DIR__ . '/../layout/header.php';

$escape = static fn($value) => htmlspecialchars(
    (string) $value,
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8'
);

$totalUsers = count($users ?? []);
$activeUsers = 0;
$inactiveUsers = 0;

foreach (($users ?? []) as $u) {
    if ((int) $u['is_active'] === 1) {
        $activeUsers++;
    } else {
        $inactiveUsers++;
    }
}
?>

<section class="admin-page">

    <div class="admin-page-heading">
        <div>
            <span class="auth-eyebrow">ESPACE ADMINISTRATEUR</span>
            <h1>Administration</h1>
            <p>Gérez les comptes et consultez les utilisateurs de Hotelintsika.</p>
        </div>

        <div class="admin-heading-icon">⚙</div>
    </div>

    <div class="admin-stats-grid">

        <article class="admin-stat-card">
            <span class="admin-stat-label">Total utilisateurs</span>
            <strong><?= $totalUsers ?></strong>
            <span class="admin-stat-caption">Comptes enregistrés</span>
        </article>

        <article class="admin-stat-card">
            <span class="admin-stat-label">Comptes actifs</span>
            <strong><?= $activeUsers ?></strong>
            <span class="admin-stat-caption">Utilisateurs actifs</span>
        </article>

        <article class="admin-stat-card">
            <span class="admin-stat-label">Comptes inactifs</span>
            <strong><?= $inactiveUsers ?></strong>
            <span class="admin-stat-caption">Comptes désactivés</span>
        </article>

    </div>

    <section class="admin-panel">

        <div class="admin-panel-heading">
            <div>
                <h2>Comptes utilisateurs</h2>
                <p>Liste des comptes enregistrés dans l'application.</p>
            </div>

            <span class="admin-count">
                <?= $totalUsers ?> compte(s)
            </span>
        </div>

        <?php if (empty($users)): ?>

            <div class="admin-empty-state">
                <span class="admin-empty-icon">♙</span>
                <h3>Aucun utilisateur</h3>
                <p>Il n'y a pas encore de compte à afficher.</p>
            </div>

        <?php else: ?>

            <div class="admin-table-wrapper">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Utilisateur</th>
                            <th>Adresse e-mail</th>
                            <th>Rôle</th>
                            <th>Statut</th>
                            <th>Date de création</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($users as $u): ?>
                            <tr>
                                <td>
                                    <span class="admin-id">
                                        #<?= (int) $u['id'] ?>
                                    </span>
                                </td>

                                <td>
                                    <div class="admin-user-cell">
                                        <span class="admin-user-avatar">
                                            <?= $escape(strtoupper(substr($u['name'] ?? 'U', 0, 1))) ?>
                                        </span>

                                        <strong><?= $escape($u['name']) ?></strong>
                                    </div>
                                </td>

                                <td class="admin-email">
                                    <?= $escape($u['email']) ?>
                                </td>

                                <td>
                                    <span class="admin-role">
                                        <?= $escape($u['role_name']) ?>
                                    </span>
                                </td>

                                <td>
                                    <?php if ((int) $u['is_active'] === 1): ?>
                                        <span class="admin-status active">
                                            <span></span> Actif
                                        </span>
                                    <?php else: ?>
                                        <span class="admin-status inactive">
                                            <span></span> Inactif
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td class="admin-date">
                                    <?= $escape($u['created_at']) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        <?php endif; ?>

    </section>

</section>

<?php require __DIR__ . '/../layout/footer.php'; ?>
