<?php
$pageTitle = 'Détail du produit';

$product = $product ?? [];
$base = rtrim($base_url ?? '/', '/') . '/';

$productId = (int) ($product['id'] ?? 0);
$productName = $product['name'] ?? 'Produit sans nom';
$productCategory = $product['category_name'] ?? 'Sans catégorie';
$productPrice = (int) ($product['price'] ?? 0);
$isAvailable = (int) ($product['is_available'] ?? 0) === 1;
?>

<section class="products-page">

    <div class="products-heading">
        <div>
            <span class="products-eyebrow">GESTION DU CATALOGUE</span>
            <h1>Fiche produit.</h1>
            <p>Retrouvez toutes les informations de ce produit.</p>
        </div>

        <a href="<?= $escape($base) ?>products" class="products-secondary-button">
            ← Retour au catalogue
        </a>
    </div>

    <section class="product-detail-panel">

        <div class="product-detail-main">

            <div class="product-detail-visual">

                <?php if (!empty($product['image'])): ?>

                    <img
                        src="<?= $escape($base . ltrim($product['image'], '/')) ?>"
                        alt="<?= $escape($productName) ?>"
                    >

                <?php else: ?>

                    <div class="product-detail-placeholder">
                        <span>♧</span>
                        <small>Aucune image disponible</small>
                    </div>

                <?php endif; ?>

            </div>

            <div class="product-detail-intro">

                <span class="product-card-category">
                    <?= $escape($productCategory) ?>
                </span>

                <h2><?= $escape($productName) ?></h2>

                <strong class="product-detail-price">
                    <?= number_format($productPrice, 0, ',', ' ') ?>
                    <small>Ar</small>
                </strong>

                <?php if ($isAvailable): ?>
                    <span class="product-card-status available">
                        <span></span> Disponible
                    </span>
                <?php else: ?>
                    <span class="product-card-status unavailable">
                        <span></span> Indisponible
                    </span>
                <?php endif; ?>

            </div>

        </div>

        <div class="product-detail-divider"></div>

        <div class="product-detail-information">

            <div class="products-detail-heading">
                <div>
                    <span class="products-eyebrow">FICHE TECHNIQUE</span>
                    <h3>Informations du produit</h3>
                </div>
            </div>

            <div class="product-detail-grid">

                <div class="product-detail-item">
                    <span>Nom du produit</span>
                    <strong><?= $escape($productName) ?></strong>
                </div>

                <div class="product-detail-item">
                    <span>Catégorie</span>
                    <strong><?= $escape($productCategory) ?></strong>
                </div>

                <div class="product-detail-item">
                    <span>Prix</span>
                    <strong><?= number_format($productPrice, 0, ',', ' ') ?> Ar</strong>
                </div>

                <div class="product-detail-item">
                    <span>Disponibilité</span>
                    <strong><?= $isAvailable ? 'Disponible' : 'Indisponible' ?></strong>
                </div>

                <div class="product-detail-item product-detail-item-wide">
                    <span>Description</span>
                    <p><?= nl2br($escape($product['description'] ?: 'Aucune description renseignée.')) ?></p>
                </div>

                <div class="product-detail-item">
                    <span>Date de création</span>
                    <strong><?= $escape($product['created_at'] ?? 'Non renseignée') ?></strong>
                </div>

                <div class="product-detail-item">
                    <span>Dernière modification</span>
                    <strong><?= $escape($product['updated_at'] ?? 'Non renseignée') ?></strong>
                </div>

            </div>

        </div>

        <div class="product-detail-actions">

            <a
                href="<?= $escape($base) ?>products/<?= $productId ?>/edit"
                class="products-primary-button"
            >
                Modifier le produit <span>→</span>
            </a>

            <a href="<?= $escape($base) ?>products" class="products-reset-button">
                Retour au catalogue
            </a>

        </div>

    </section>

    <section class="product-delete-panel">

        <div>
            <span class="products-delete-icon">!</span>
            <div>
                <h2>Suppression du produit</h2>
                <p>
                    Le produit sera retiré du catalogue, mais ses références
                    historiques seront conservées.
                </p>
            </div>
        </div>

        <form
            method="POST"
            action="<?= $escape($base) ?>products/<?= $productId ?>/delete"
            onsubmit="return confirm('Voulez-vous vraiment supprimer ce produit ?');"
        >
            <button type="submit" class="products-danger-button">
                Supprimer ce produit
            </button>
        </form>

    </section>

</section>
