
<?php $pageTitle = 'Modifier un client'; ?>

<div class="card">
    <h1>Modifier un client</h1>

    <form method="POST" action="<?= $escape($base_url) ?>customers/<?= $escape($customer['id']) ?>/edit">
        <div>
            <label for="first_name">Prénom *</label><br>
            <input
                type="text"
                id="first_name"
                name="first_name"
                value="<?= $escape($old['first_name'] ?? '') ?>"
                required
            >
            <?php if (isset($errors['first_name'])): ?>
                <p class="error"><?= $escape($errors['first_name']) ?></p>
            <?php endif; ?>
        </div>

        <div>
            <label for="last_name">Nom *</label><br>
            <input
                type="text"
                id="last_name"
                name="last_name"
                value="<?= $escape($old['last_name'] ?? '') ?>"
                required
            >
            <?php if (isset($errors['last_name'])): ?>
                <p class="error"><?= $escape($errors['last_name']) ?></p>
            <?php endif; ?>
        </div>

        <div>
            <label for="phone">Téléphone</label><br>
            <input
                type="text"
                id="phone"
                name="phone"
                value="<?= $escape($old['phone'] ?? '') ?>"
            >
        </div>

        <div>
            <label for="email">Email</label><br>
            <input
                type="email"
                id="email"
                name="email"
                value="<?= $escape($old['email'] ?? '') ?>"
            >
            <?php if (isset($errors['email'])): ?>
                <p class="error"><?= $escape($errors['email']) ?></p>
            <?php endif; ?>
        </div>

        <div class="actions">
            <button type="submit">Enregistrer les modifications</button>
            <a href="<?= $escape($base_url) ?>customers/<?= $escape($customer['id']) ?>">
                Annuler
            </a>
        </div>
    </form>
</div>
