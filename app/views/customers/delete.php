
<?php $pageTitle = 'Supprimer un client'; ?>

<div class="card">
    <h1>Supprimer un client</h1>

    <p>
        Voulez-vous vraiment supprimer le client
        <strong>
            <?= $escape($customer['first_name']) ?>
            <?= $escape($customer['last_name']) ?>
        </strong> ?
    </p>

    <p class="muted">
        Le client sera masqué de la liste, mais ses anciennes commandes seront conservées.
    </p>

    <form
        method="POST"
        action="<?= $escape($base_url) ?>customers/<?= $escape($customer['id']) ?>/delete"
    >
        <div class="actions">
            <button type="submit" class="danger">Confirmer la suppression</button>
            <a href="<?= $escape($base_url) ?>customers/<?= $escape($customer['id']) ?>">
                Annuler
            </a>
        </div>
    </form>
</div>
