
<?php $pageTitle = 'Détail du client'; ?>

<div class="customers-page">

    <div class="page-heading">
        <div>
            <span class="eyebrow">GESTION COMMERCIALE</span>
            <h1>Profil du client</h1>
            <p>Consultez les informations de votre client.</p>
        </div>

        <a href="<?= $escape($base_url) ?>customers" class="btn-secondary">
            ← Retour à la liste
        </a>
    </div>

    <section class="customer-profile">

        <div class="profile-header">
            <div class="profile-avatar">
                <?= $escape(strtoupper(substr($customer['first_name'], 0, 1))) ?>
            </div>

            <div>
                <span class="eyebrow">FICHE CLIENT</span>
                <h2>
                    <?= $escape($customer['first_name']) ?>
                    <?= $escape($customer['last_name']) ?>
                </h2>
                <p>Client enregistré dans Hotelintsika</p>
            </div>
        </div>

        <div class="profile-divider"></div>

        <h3 class="profile-section-title">Informations personnelles</h3>

        <div class="profile-details">

            <div class="detail-item">
                <span>Prénom</span>
                <strong><?= $escape($customer['first_name']) ?></strong>
            </div>

            <div class="detail-item">
                <span>Nom</span>
                <strong><?= $escape($customer['last_name']) ?></strong>
            </div>

            <div class="detail-item">
                <span>Téléphone</span>
                <strong><?= $escape($customer['phone'] ?: 'Non renseigné') ?></strong>
            </div>

            <div class="detail-item">
                <span>Adresse email</span>
                <strong><?= $escape($customer['email'] ?: 'Non renseigné') ?></strong>
            </div>

            <div class="detail-item">
                <span>Date d'inscription</span>
                <strong><?= $escape($customer['created_at']) ?></strong>
            </div>

        </div>

        <div class="profile-actions">
            <a href="<?= $escape($base_url) ?>customers/<?= $escape($customer['id']) ?>/edit"
               class="btn-primary">
                Modifier le client
            </a>

            <a href="<?= $escape($base_url) ?>customers/<?= $escape($customer['id']) ?>/delete"
               class="btn-danger-outline">
                Supprimer
            </a>
        </div>

    </section>

</div>
