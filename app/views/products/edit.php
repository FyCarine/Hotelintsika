<?php
$pageTitle = 'Modifier un produit';

$errors = $errors ?? [];
$old = $old ?? [];
$product = $product ?? [];
$categories = $categories ?? [];

$base = rtrim($base_url ?? '/', '/') . '/';
$productId = (int) ($product['id'] ?? $old['id'] ?? 0);
?>

<section class="products-page">

    <div class="products-heading">
        <div>
            <span class="products-eyebrow">GESTION DU CATALOGUE</span>
            <h1>Modifier le produit.</h1>
            <p>Actualisez les informations de ce produit.</p>
        </div>

        <a href="<?= $escape($base) ?>products/<?= $productId ?>" class="products-secondary-button">
            ← Retour à la fiche
        </a>
    </div>

    <section class="products-form-panel">

        <div class="products-panel-heading">
            <div>
                <h2>Informations du produit</h2>
                <p>Modifiez les champs souhaités puis enregistrez vos changements.</p>
            </div>

            <span class="products-required-note">* Champs obligatoires</span>
        </div>

        <?php if (!empty($errors['general'])): ?>
            <div class="products-alert">
                <?= $escape($errors['general']) ?>
            </div>
        <?php endif; ?>

        <form
            method="POST"
            action="<?= $escape($base) ?>products/<?= $productId ?>"
            class="products-form"
        >

            <div class="products-form-grid">

                <div class="products-field">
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
                        <p class="products-field-error"><?= $escape($errors['name']) ?></p>
                    <?php endif; ?>
                </div>

                <div class="products-field">
                    <label for="category_id">Catégorie *</label>
                    <select id="category_id" name="category_id" required>
                        <option value="">Sélectionner une catégorie</option>

                        <?php foreach ($categories as $category): ?>
                            <option
                                value="<?= (int) $category['id'] ?>"
                                <?= (string) ($old['category_id'] ?? $product['category_id'] ?? '') === (string) $category['id'] ? 'selected' : '' ?>
                            >
                                <?= $escape($category['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <?php if (isset($errors['category_id'])): ?>
                        <p class="products-field-error"><?= $escape($errors['category_id']) ?></p>
                    <?php endif; ?>
                </div>

                <div class="products-field">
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
                        <p class="products-field-error"><?= $escape($errors['price']) ?></p>
                    <?php endif; ?>
                </div>

                <div class="products-field">
                    <label for="is_available">Disponibilité</label>
                    <select id="is_available" name="is_available">
                        <option value="1" <?= (string) ($old['is_available'] ?? $product['is_available'] ?? 1) === '1' ? 'selected' : '' ?>>
                            Disponible
                        </option>
                        <option value="0" <?= (string) ($old['is_available'] ?? $product['is_available'] ?? 1) === '0' ? 'selected' : '' ?>>
                            Indisponible
                        </option>
                    </select>

                    <?php if (isset($errors['is_available'])): ?>
                        <p class="products-field-error"><?= $escape($errors['is_available']) ?></p>
                    <?php endif; ?>
                </div>

                <div class="products-field products-field-full">
                    <label for="image">Image du produit</label>
                    <input
                        type="text"
                        id="image"
                        name="image"
                        maxlength="500"
                        value="<?= $escape($old['image'] ?? $product['image'] ?? '') ?>"
                        placeholder="/assets/images/produit.jpg"
                    >
                    <small>URL ou chemin d'image. Ce champ est facultatif.</small>

                    <?php if (isset($errors['image'])): ?>
                        <p class="products-field-error"><?= $escape($errors['image']) ?></p>
                    <?php endif; ?>
                </div>

                <div class="products-field products-field-full">
                    <label for="description">Description</label>
                    <textarea
                        id="description"
                        name="description"
                        rows="5"
                        maxlength="1000"
                        placeholder="Décrivez le produit..."
                    ><?= $escape($old['description'] ?? $product['description'] ?? '') ?></textarea>

                    <?php if (isset($errors['description'])): ?>
                        <p class="products-field-error"><?= $escape($errors['description']) ?></p>
                    <?php endif; ?>
                </div>

            </div>

            <div class="products-form-actions">
                <button type="submit" class="products-primary-button">
                    Enregistrer les modifications <span>→</span>
                </button>

                <a href="<?= $escape($base) ?>products/<?= $productId ?>" class="products-reset-button">
                    Annuler
                </a>
            </div>

        </form>

    </section>

</section>
