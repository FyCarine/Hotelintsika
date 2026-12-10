<?php
$errors = $errors ?? [];
$formData = $formData ?? [];
?>

<div class="page-header">
    <div>
        <h1>Ajouter une catégorie</h1>
        <p>Créer une nouvelle catégorie de produits.</p>
    </div>

    <a href="/categories" class="btn btn-secondary">
        Retour
    </a>
</div>

<div class="card">
    <form method="POST" action="/categories">
        <div class="form-group">
            <label for="name">Nom de la catégorie *</label>

            <input
                type="text"
                id="name"
                name="name"
                maxlength="100"
                required
                value="<?= $escape($formData['name'] ?? '') ?>"
                placeholder="Ex : Plats"
            >

            <?php if (isset($errors['name'])): ?>
                <small class="text-danger">
                    <?= $escape($errors['name']) ?>
                </small>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="description">Description</label>

            <textarea
                id="description"
                name="description"
                maxlength="500"
                rows="4"
                placeholder="Description de la catégorie"
            ><?= $escape($formData['description'] ?? '') ?></textarea>

            <?php if (isset($errors['description'])): ?>
                <small class="text-danger">
                    <?= $escape($errors['description']) ?>
                </small>
            <?php endif; ?>
        </div>

        <?php if (isset($errors['general'])): ?>
            <div class="alert alert-danger">
                <?= $escape($errors['general']) ?>
            </div>
        <?php endif; ?>

        <div class="form-actions">
            <a href="/categories" class="btn btn-secondary">
                Annuler
            </a>

            <button type="submit" class="btn btn-primary">
                Enregistrer
            </button>
        </div>
    </form>
</div>