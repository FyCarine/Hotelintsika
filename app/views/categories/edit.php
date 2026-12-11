<?php
$pageTitle = 'Modifier une catégorie';
$errors = $errors ?? [];
$formData = $formData ?? $category ?? [];
?>
<div class="customers-page">
    <div class="page-heading">
        <div>
            <span class="eyebrow">GESTION DU CATALOGUE</span>
            <h1>Modifier la catégorie</h1>
            <p>Actualisez les informations de cette catégorie.</p>
        </div>
        <a href="<?= $escape($base_url) ?>categories" class="btn-secondary">← Retour à la liste</a>
    </div>

    <section class="customer-form-card">
        <div class="form-heading">
            <h2>Informations de la catégorie</h2>
            <p>Modifiez le nom ou la description de cette catégorie.</p>
        </div>

        <?php if (!empty($errors['general'])): ?>
            <div class="form-notice form-notice-error"><?= $escape($errors['general']) ?></div>
        <?php endif; ?>

        <form method="POST"
              action="<?= $escape($base_url) ?>categories/<?= (int) ($category['id'] ?? $formData['id']) ?>"
              class="customer-form">
            <div class="form-grid">
                <div class="form-group form-span-2">
                    <label for="name">Nom de la catégorie *</label>
                    <input type="text" id="name" name="name" maxlength="100"
                           value="<?= $escape($formData['name'] ?? '') ?>"
                           placeholder="Ex : Plats" required>
                    <?php if (isset($errors['name'])): ?>
                        <p class="error"><?= $escape($errors['name']) ?></p>
                    <?php endif; ?>
                </div>

                <div class="form-group form-span-2">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" maxlength="500" rows="5"><?= $escape($formData['description'] ?? '') ?></textarea>
                    <?php if (isset($errors['description'])): ?>
                        <p class="error"><?= $escape($errors['description']) ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary">Enregistrer les modifications</button>
                <a href="<?= $escape($base_url) ?>categories" class="btn-cancel">Annuler</a>
            </div>
        </form>
    </section>
</div>
