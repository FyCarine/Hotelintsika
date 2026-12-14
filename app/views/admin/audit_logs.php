<?php
$title = $title ?? 'Journal d’activité';

require __DIR__ . '/../layout/header.php';

$logs = $logs ?? [];

$pagination = $pagination ?? [
    'page' => 1,
    'totalPages' => 1,
    'total' => 0,
];

$availableActions = $availableActions ?? [];
$currentAction = $currentAction ?? '';
$currentSearch = $currentSearch ?? '';

$escape = static fn($value) => htmlspecialchars(
    (string) $value,
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8'
);

$actionLabels = [
    'login_success' => 'Connexion réussie',
    'login_failed' => 'Échec de connexion',
    'logout' => 'Déconnexion',
    'create' => 'Création',
    'update' => 'Modification',
    'delete' => 'Suppression',
    'role_change' => 'Changement de rôle',
];

$actionClasses = [
    'login_success' => 'success',
    'login_failed' => 'danger',
    'logout' => 'neutral',
    'create' => 'success',
    'update' => 'warning',
    'delete' => 'danger',
    'role_change' => 'info',
];

$baseUrl = rtrim($base_url ?? '/', '/') . '/';
?>

<section class="admin-page">

    <div class="admin-page-heading">
        <div>
            <span class="auth-eyebrow">SUIVI ET SÉCURITÉ</span>
            <h1>Journal d'activité</h1>
            <p>Consultez l'historique des actions effectuées sur l'application.</p>
        </div>

        <div class="admin-heading-icon">◷</div>
    </div>

    <div class="admin-stats-grid admin-stats-single">

        <article class="admin-stat-card">
            <span class="admin-stat-label">Événements enregistrés</span>
            <strong><?= (int) $pagination['total'] ?></strong>
            <span class="admin-stat-caption">Résultats correspondant aux filtres actuels</span>
        </article>

    </div>

    <section class="admin-panel admin-filter-panel">

        <div class="admin-panel-heading">
            <div>
                <h2>Filtrer les événements</h2>
                <p>Recherchez une action ou un utilisateur.</p>
            </div>
        </div>

        <form method="GET" action="<?= $escape($baseUrl) ?>admin/journal">

            <div class="admin-filter-grid">

                <div class="form-group">
                    <label for="search">Recherche</label>

                    <input
                        type="text"
                        id="search"
                        name="search"
                        placeholder="Utilisateur ou description..."
                        value="<?= $escape($currentSearch) ?>"
                    >
                </div>

                <div class="form-group">
                    <label for="action">Type d'action</label>

                    <select id="action" name="action">
                        <option value="">Toutes les actions</option>

                        <?php foreach ($availableActions as $item): ?>
                            <?php $value = $item['action']; ?>

                            <option
                                value="<?= $escape($value) ?>"
                                <?= $currentAction === $value ? 'selected' : '' ?>
                            >
                                <?= $escape($actionLabels[$value] ?? $value) ?>
                            </option>

                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="admin-filter-actions">
                    <button type="submit" class="admin-button">
                        Rechercher <span>→</span>
                    </button>

                    <a
                        href="<?= $escape($baseUrl) ?>admin/journal"
                        class="admin-reset-button"
                    >
                        Réinitialiser
                    </a>
                </div>

            </div>

        </form>

    </section>

    <section class="admin-panel">

        <div class="admin-panel-heading">
            <div>
                <h2>Historique des activités</h2>
                <p>Les événements les plus récents apparaissent en premier.</p>
            </div>

            <span class="admin-count">
                <?= (int) $pagination['total'] ?> résultat(s)
            </span>
        </div>

        <?php if (empty($logs)): ?>

            <div class="admin-empty-state">
                <span class="admin-empty-icon">◷</span>
                <h3>Aucun événement trouvé</h3>
                <p>Essayez de modifier vos critères de recherche.</p>
            </div>

        <?php else: ?>

            <div class="admin-table-wrapper">

                <table class="admin-table audit-table">

                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Utilisateur</th>
                            <th>Action</th>
                            <th>Description</th>
                            <th>Adresse IP</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($logs as $log): ?>

                            <?php
                            $action = $log['action'] ?? '';
                            $actionLabel = $actionLabels[$action] ?? $action;
                            $actionClass = $actionClasses[$action] ?? 'neutral';
                            ?>

                            <tr>

                                <td class="admin-date">
                                    <?= $escape($log['created_at'] ?? '') ?>
                                </td>

                                <td>
                                    <?php if (!empty($log['user_name'])): ?>

                                        <div class="admin-audit-user">
                                            <strong>
                                                <?= $escape($log['user_name']) ?>
                                            </strong>

                                            <small>
                                                <?= $escape($log['user_email'] ?? '') ?>
                                            </small>
                                        </div>

                                    <?php else: ?>

                                        <span class="admin-muted">
                                            Utilisateur inconnu / non connecté
                                        </span>

                                    <?php endif; ?>
                                </td>

                                <td>
                                    <span class="audit-action <?= $escape($actionClass) ?>">
                                        <?= $escape($actionLabel) ?>
                                    </span>
                                </td>

                                <td class="audit-description">
                                    <?= $escape($log['description'] ?? '') ?>

                                    <?php if (!empty($log['entity_type'])): ?>
                                        <small>
                                            Élément : <?= $escape($log['entity_type']) ?>

                                            <?php if (!empty($log['entity_id'])): ?>
                                                #<?= (int) $log['entity_id'] ?>
                                            <?php endif; ?>
                                        </small>
                                    <?php endif; ?>
                                </td>

                                <td class="admin-date">
                                    <?= $escape($log['ip_address'] ?? '—') ?>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php endif; ?>

        <?php if ($pagination['totalPages'] > 1): ?>

            <div class="admin-pagination">

                <span>
                    Page <?= (int) $pagination['page'] ?>
                    sur <?= (int) $pagination['totalPages'] ?>
                </span>

                <div class="admin-pagination-actions">

                    <?php
                    $query = [
                        'action' => $currentAction,
                        'search' => $currentSearch,
                    ];
                    ?>

                    <?php if ($pagination['page'] > 1): ?>

                        <?php
                        $query['page'] = $pagination['page'] - 1;
                        ?>

                        <a href="<?= $escape($baseUrl) ?>admin/journal?<?= $escape(http_build_query($query)) ?>">
                            ← Précédent
                        </a>

                    <?php endif; ?>

                    <?php if ($pagination['page'] < $pagination['totalPages']): ?>

                        <?php
                        $query['page'] = $pagination['page'] + 1;
                        ?>

                        <a href="<?= $escape($baseUrl) ?>admin/journal?<?= $escape(http_build_query($query)) ?>">
                            Suivant →
                        </a>

                    <?php endif; ?>

                </div>

            </div>

        <?php endif; ?>

    </section>

</section>

<?php require __DIR__ . '/../layout/footer.php'; ?>
