
<?php $pageTitle = 'Détail du client'; ?>

<div class="card">
    <h1>Détail du client</h1>

    <p><strong>Prénom :</strong> <?= $escape($customer['first_name']) ?></p>
    <p><strong>Nom :</strong> <?= $escape($customer['last_name']) ?></p>
    <p><strong>Téléphone :</strong> <?= $escape($customer['phone'] ?: 'Non renseigné') ?></p>
    <p><strong>Email :</strong> <?= $escape($customer['email'] ?: 'Non renseigné') ?></p>
    <p><strong>Créé le :</strong> <?= $escape($customer['created_at']) ?></p>

    <div class="actions">
        <a href="<?= $escape($base_url) ?>customers">Retour à la liste</a>

        <a href="<?= $escape($base_url) ?>customers/<?= $escape($customer['id']) ?>/edit">
            Modifier
        </a>

        <a class="danger" href="<?= $escape($base_url) ?>customers/<?= $escape($customer['id']) ?>/delete">
            Supprimer
        </a>
    </div>
</div>
