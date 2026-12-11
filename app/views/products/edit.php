<?php
$pageTitle = 'Modifier un produit';
$errors = $errors ?? [];
$old = $old ?? [];
$product = $product ?? [];
$categories = $categories ?? [];
?>
<div class="customers-page">
    <div class="page-heading">
        <div>
            <span class="eyebrow">GESTION DU CATALOGUE</span>
            <h1>Modifier le produit</h1>
            <p>Actualisez les informations de ce produit.</p>
        </div>
        <a href="<?= $escape($base_url) ?>products/<?= (int) ($product['id'] ?? $old['id']) ?>" class="btn-secondary">← Retour au produit</a>
    </div>

    <section class="customer-form-card">
        <div class="form-heading">
            <h2>Informations du produit</h2>
            <p>Les champs marqués d'un * sont obligatoires.</p>
        </div>

        <?php if (!empty($errors['general'])): ?>
            <div class="form-notice form-notice-error"><?= $escape($errors['general']) ?></div>
        <?php endif; ?>

        <form method="POST"
              action="<?= $escape($base_url) ?>products/<?= (int) ($product['id'] ?? $old['id']) ?>"
              class="customer-form">
            <div class="form-grid">
                <div class="form-group">
                    <label for="name">Nom du produit *</label>
                    <input type="text" id="name" name="name" maxlength="150"
                           value="<?= $escape($old['name'] ?? $product['name'] ?? '') ?>" required>
                    <?php if (isset($errors['name'])): ?><p class="error"><?= $escape($errors['name']) ?></p><?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="category_id">Catégorie *</label>
                    <select id="category_id" name="category_id" required>
                        <option value="">Sélectionner une catégorie</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= (int) $category['id'] ?>"
                                <?= (string) ($old['category_id'] ?? $product['category_id'] ?? '') === (string) $category['id'] ? 'selected' : '' ?>>
                                <?= $escape($category['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errors['category_id'])): ?><p class="error"><?= $escape($errors['category_id']) ?></p><?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="price">Prix (Ar) *</label>
                    <input type="number" id="price" name="price" min="1" step="1"
                           value="<?= $escape($old['price'] ?? $product['price'] ?? '') ?>" required>
                    <?php if (isset($errors['price'])): ?><p class="error"><?= $escape($errors['price']) ?></p><?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="is_available">Disponibilité</label>
                    <select id="is_available" name="is_available">
                        <option value="1" <?= (string) ($old['is_available'] ?? $product['is_available'] ?? 1) === '1' ? 'selected' : '' ?>>Disponible</option>
                        <option value="0" <?= (string) ($old['is_available'] ?? $product['is_available'] ?? 1) === '0' ? 'selected' : '' ?>>Indisponible</option>
                    </select>
                    <?php if (isset($errors['is_available'])): ?><p class="error"><?= $escape($errors['is_available']) ?></p><?php endif; ?>
                </div>

                <div class="form-group form-span-2">
                    <label for="image">Image (URL ou chemin, facultatif)</label>
                    <input type="text" id="image" name="image" maxlength="500"
                           value="<?= $escape($old['image'] ?? $product['image'] ?? '') ?>">
                    <?php if (isset($errors['image'])): ?><p class="error"><?= $escape($errors['image']) ?></p><?php endif; ?>
                </div>

                <div class="form-group form-span-2">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="5" maxlength="1000"><?= $escape($old['description'] ?? $product['description'] ?? '') ?></textarea>
                    <?php if (isset($errors['description'])): ?><p class="error"><?= $escape($errors['description']) ?></p><?php endif; ?>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary">Enregistrer les modifications</button>
                <a href="<?= $escape($base_url) ?>products/<?= (int) ($product['id'] ?? $old['id']) ?>" class="btn-cancel">Annuler</a>
            </div>
        </form>
    </section>
</div>
