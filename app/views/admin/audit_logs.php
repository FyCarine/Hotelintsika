<?php
$logs = $logs ?? [];
$pagination = $pagination ?? [
    'page' => 1,
    'totalPages' => 1,
    'total' => 0,
];
$availableActions = $availableActions ?? [];
$currentAction = $currentAction ?? '';
$currentSearch = $currentSearch ?? '';

$escape = $escape ?? static function ($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

$actionLabels = [
    'login_success' => 'Connexion réussie',
    'login_failed' => 'Échec de connexion',
    'logout' => 'Déconnexion',
    'create' => 'Création',
    'update' => 'Modification',
    'delete' => 'Suppression',
    'role_change' => 'Changement de rôle',
];

$baseUrl = $base_url ?? '';
?>

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Journal d’activité</h1>
            <p class="text-muted mb-0">
                Historique des actions effectuées sur l’application.
            </p>
        </div>
        <span class="badge bg-secondary">
            <?= (int) $pagination['total'] ?> enregistrement(s)
        </span>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="<?= $escape($baseUrl) ?>/admin/journal">
                <div class="row g-3">

                    <div class="col-md-5">
                        <label for="search" class="form-label">
                            Recherche
                        </label>
                        <input
                            type="text"
                            class="form-control"
                            id="search"
                            name="search"
                            placeholder="Utilisateur ou description..."
                            value="<?= $escape($currentSearch) ?>"
                        >
                    </div>

                    <div class="col-md-4">
                        <label for="action" class="form-label">
                            Type d’action
                        </label>
                        <select class="form-select" id="action" name="action">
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

                    <div class="col-md-3 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-primary">
                            Rechercher
                        </button>
                        <a
                            href="<?= $escape($baseUrl) ?>/admin/journal"
                            class="btn btn-outline-secondary"
                        >
                            Réinitialiser
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Date</th>
                        <th>Utilisateur</th>
                        <th>Action</th>
                        <th>Description</th>
                        <th>Adresse IP</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (empty($logs)): ?>
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                Aucun événement trouvé.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($logs as $log): ?>
                            <tr>
                                <td class="text-nowrap">
                                    <?= $escape($log['created_at']) ?>
                                </td>

                                <td>
                                    <?php if (!empty($log['user_name'])): ?>
                                        <strong>
                                            <?= $escape($log['user_name']) ?>
                                        </strong>
                                        <br>
                                        <small class="text-muted">
                                            <?= $escape($log['user_email'] ?? '') ?>
                                        </small>
                                    <?php else: ?>
                                        <span class="text-muted">
                                            Utilisateur inconnu / non connecté
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <span class="badge bg-secondary">
                                        <?= $escape(
                                            $actionLabels[$log['action']]
                                            ?? $log['action']
                                        ) ?>
                                    </span>
                                </td>

                                <td>
                                    <?= $escape($log['description']) ?>
                                    <?php if (!empty($log['entity_type'])): ?>
                                        <br>
                                        <small class="text-muted">
                                            Élément :
                                            <?= $escape($log['entity_type']) ?>
                                            <?php if (!empty($log['entity_id'])): ?>
                                                #<?= (int) $log['entity_id'] ?>
                                            <?php endif; ?>
                                        </small>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?= $escape($log['ip_address'] ?? '—') ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if ($pagination['totalPages'] > 1): ?>
            <div class="card-footer d-flex justify-content-between align-items-center">
                <span class="text-muted small">
                    Page <?= (int) $pagination['page'] ?>
                    sur <?= (int) $pagination['totalPages'] ?>
                </span>

                <div class="btn-group">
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
                        <a
                            class="btn btn-outline-secondary btn-sm"
                            href="<?= $escape($baseUrl) ?>/admin/journal?<?= $escape(http_build_query($query)) ?>"
                        >
                            Précédent
                        </a>
                    <?php endif; ?>

                    <?php if ($pagination['page'] < $pagination['totalPages']): ?>
                        <?php
                        $query['page'] = $pagination['page'] + 1;
                        ?>
                        <a
                            class="btn btn-outline-secondary btn-sm"
                            href="<?= $escape($baseUrl) ?>/admin/journal?<?= $escape(http_build_query($query)) ?>"
                        >
                            Suivant
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

</div>