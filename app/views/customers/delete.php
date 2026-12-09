
<?php $pageTitle = 'Supprimer un client'; ?>

<div class="customers-page">

    <div class="page-heading">
        <div>
            <span class="eyebrow">GESTION COMMERCIALE</span>
            <h1>Supprimer un client</h1>
            <p>Vérifiez les informations avant de continuer.</p>
        </div>
    </div>

    <section class="delete-card">

        <div class="delete-icon">
            !
        </div>

        <h2>Confirmer la suppression ?</h2>

        <p class="delete-description">
            Vous êtes sur le point de supprimer le client :
        </p>

        <div class="delete-customer">
            <div class="customer-avatar">
                <?= $escape(strtoupper(substr($customer['first_name'], 0, 1))) ?>
            </div>

            <div>
                <strong>
                    <?= $escape($customer['first_name']) ?>
                    <?= $escape($customer['last_name']) ?>
                </strong>

                <p><?= $escape($customer['email'] ?: 'Email non renseigné') ?></p>
            </div>
        </div>

        <p class="delete-warning">
            Le client sera masqué de la liste, mais ses anciennes commandes
            seront conservées.
        </p>

        <form
            method="POST"
            action="<?= $escape($base_url) ?>customers/<?= $escape($customer['id']) ?>/delete"
            class="delete-actions"
        >
            <button type="submit" class="btn-danger">
                Confirmer la suppression
            </button>

            <a href="<?= $escape($base_url) ?>customers/<?= $escape($customer['id']) ?>"
               class="btn-cancel">
                Annuler
            </a>
        </form>

    </section>

</div>
