<?php
$errors = $errors ?? [];
$old = $old ?? [];
$categories = $categories ?? [];
?>

<div class="page-header">
    <div>
        <h1>Modifier un produit</h1>
        <p>Modifiez les informations du produit.</p>
    </div>
    <a href="<?= $escape('/products') ?>" class="btn btn-secondary">Retour</a>
</div>

<div class="card">
    <?php if (!empty($errors['general'])): ?>
        <div class="alert alert-danger"><?= $escape($errors['general']) ?></div>
    <?php endif; ?>

    <form
        method="POST"
        action="<?= $escape('/products/' . ($old['id'] ?? $product['id'])) ?>"
    >
        <div class="form-group">
            <label for="name">Nom du produit *</label>
            <input
                type="text"
                id="name"
                name="name"
                maxlength="150"
                value="<?= $escape($old['name'] ?? $product['name'] ?? '') ?>"
                required
            >
            <?php if (isset($errors['name'])): ?>
                <small class="text-danger"><?= $escape($errors['name']) ?></small>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="category_id">Catégorie *</label>
            <select id="category_id" name="category_id" required>
                <option value="">Sélectionner une catégorie</option>
                <?php foreach ($categories as $category): ?>
                    <option
                        value="<?= (int) $category['id'] ?>"
                        <?= (string) ($old['category_id'] ?? $product['category_id']) === (string) $category['id'] ? 'selected' : '' ?>
                    >
                        <?= $escape($category['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errors['category_id'])): ?>
                <small class="text-danger"><?= $escape($errors['category_id']) ?></small>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4" maxlength="1000"><?= $escape($old['description'] ?? $product['description'] ?? '') ?></textarea>
            <?php if (isset($errors['description'])): ?>
                <small class="text-danger"><?= $escape($errors['description']) ?></small>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="price">Prix (Ar) *</label>
            <input
                type="number"
                id="price"
                name="price"
                min="1"
                step="1"
                value="<?= $escape($old['price'] ?? $product['price'] ?? '') ?>"
                required
            >
            <?php if (isset($errors['price'])): ?>
                <small class="text-danger"><?= $escape($errors['price']) ?></small>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="image">Image (URL ou chemin, facultatif)</label>
            <input
                type="text"
                id="image"
                name="image"
                maxlength="500"
                value="<?= $escape($old['image'] ?? $product['image'] ?? '') ?>"
            >
            <?php if (isset($errors['image'])): ?>
                <small class="text-danger"><?= $escape($errors['image']) ?></small>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="is_available">Disponibilité</label>
            <select id="is_available" name="is_available">
                <option value="1" <?= (string) ($old['is_available'] ?? $product['is_available']) === '1' ? 'selected' : '' ?>>
                    Disponible
                </option>
                <option value="0" <?= (string) ($old['is_available'] ?? $product['is_available']) === '0' ? 'selected' : '' ?>>
                    Indisponible
                </option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
        <a href="<?= $escape('/products') ?>" class="btn btn-secondary">Annuler</a>
    </form>
</div>