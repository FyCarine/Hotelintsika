
<?php $pageTitle = 'Modifier un client'; ?>

<div class="customers-page">

    <div class="page-heading">
        <div>
            <span class="eyebrow">GESTION COMMERCIALE</span>
            <h1>Modifier un client</h1>
            <p>Actualisez les informations de votre client.</p>
        </div>

        <a href="<?= $escape($base_url) ?>customers/<?= $escape($customer['id']) ?>"
           class="btn-secondary">
            ← Retour au profil
        </a>
    </div>

    <section class="customer-form-card">

        <div class="form-heading">
            <h2>Informations personnelles</h2>
            <p>Les champs marqués d'un * sont obligatoires.</p>
        </div>

        <form method="POST"
              action="<?= $escape($base_url) ?>customers/<?= $escape($customer['id']) ?>/edit"
              class="customer-form">

            <div class="form-grid">

                <div class="form-group">
                    <label for="first_name">Prénom *</label>
                    <input
                        type="text"
                        id="first_name"
                        name="first_name"
                        value="<?= $escape($old['first_name'] ?? $customer['first_name']) ?>"
                        placeholder="Ex : Jean"
                        required
                    >
                    <?php if (isset($errors['first_name'])): ?>
                        <p class="error"><?= $escape($errors['first_name']) ?></p>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="last_name">Nom *</label>
                    <input
                        type="text"
                        id="last_name"
                        name="last_name"
                        value="<?= $escape($old['last_name'] ?? $customer['last_name']) ?>"
                        placeholder="Ex : Rakoto"
                        required
                    >
                    <?php if (isset($errors['last_name'])): ?>
                        <p class="error"><?= $escape($errors['last_name']) ?></p>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="phone">Téléphone</label>
                    <input
                        type="text"
                        id="phone"
                        name="phone"
                        value="<?= $escape($old['phone'] ?? $customer['phone'] ?? '') ?>"
                        placeholder="Ex : 034 00 000 00"
                    >
                </div>

                <div class="form-group">
                    <label for="email">Adresse email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="<?= $escape($old['email'] ?? $customer['email'] ?? '') ?>"
                        placeholder="Ex : jean@email.com"
                    >
                    <?php if (isset($errors['email'])): ?>
                        <p class="error"><?= $escape($errors['email']) ?></p>
                    <?php endif; ?>
                </div>

            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary">
                    Enregistrer les modifications
                </button>

                <a href="<?= $escape($base_url) ?>customers/<?= $escape($customer['id']) ?>"
                   class="btn-cancel">
                    Annuler
                </a>
            </div>

        </form>

    </section>

</div>
