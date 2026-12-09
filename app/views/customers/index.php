
<?php $pageTitle = 'Liste des clients'; ?>

<div class="card">
    <h1>Liste des clients</h1>

    <p class="muted">
        Nombre total de clients : <?= $escape($totalCustomers) ?>
    </p>

    <p>
        <a href="<?= $escape($base_url) ?>customers/create">
            + Ajouter un client
        </a>
    </p>

    <?php if (empty($customers)): ?>
        <p>Aucun client enregistré.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($customers as $customer): ?>
                <li>
                    <a href="<?= $escape($base_url) ?>customers/<?= $escape($customer['id']) ?>">
                        <?= $escape($customer['first_name']) ?>
                        <?= $escape($customer['last_name']) ?>
                    </a>

                    — <?= $escape($customer['phone'] ?: 'Téléphone non renseigné') ?>
                    — <?= $escape($customer['email'] ?: 'Email non renseigné') ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <div class="actions">
        <?php if ($currentPage > 1): ?>
            <a href="?page=<?= $currentPage - 1 ?>">Précédent</a>
        <?php endif; ?>

        <span>Page <?= $escape($currentPage) ?> / <?= $escape($totalPages) ?></span>

        <?php if ($currentPage < $totalPages): ?>
            <a href="?page=<?= $currentPage + 1 ?>">Suivant</a>
        <?php endif; ?>
    </div>
</div>
