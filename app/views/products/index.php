<?php
$pageTitle = 'Produits';

$errors = $errors ?? [];
$filters = $filters ?? [];
$products = $products ?? [];
$categories = $categories ?? [];
$currentPage = (int) ($currentPage ?? 1);
$totalPages = (int) ($totalPages ?? 1);
$total = (int) ($total ?? 0);

$base = rtrim($base_url ?? '/', '/') . '/';
?>

<section class="products-page">

    <div class="products-heading">
        <div>
            <span class="products-eyebrow">GESTION DU CATALOGUE</span>
            <h1>Nos produits.</h1>
            <p>Gérez les plats, boissons et autres produits de votre établissement.</p>
        </div>

        <a href="<?= $escape($base) ?>products/create" class="products-primary-button">
            <span>+</span> Ajouter un produit
        </a>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="products-alert">
            <?php foreach ($errors as $error): ?>
                <p><?= $escape($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="products-summary-grid">

        <article class="products-summary-card">
            <span class="products-summary-icon">▦</span>
            <div>
                <span class="products-summary-label">Produits trouvés</span>
                <strong><?= $total ?></strong>
            </div>
        </article>

        <article class="products-summary-card">
            <span class="products-summary-icon">◉</span>
            <div>
                <span class="products-summary-label">Catégories disponibles</span>
                <strong><?= count($categories) ?></strong>
            </div>
        </article>

    </div>

    <section class="products-panel">

        <div class="products-panel-heading">
            <div>
                <h2>Rechercher un produit</h2>
                <p>Affinez le catalogue selon vos critères.</p>
            </div>
        </div>

        <form
            method="GET"
            action="<?= $escape($base) ?>products"
            class="products-filter-form"
        >

            <div class="products-field">
                <label for="search">Nom du produit</label>
                <input
                    type="text"
                    id="search"
                    name="search"
                    value="<?= $escape($filters['search'] ?? '') ?>"
                    placeholder="Ex. : Riz au poulet..."
                >
            </div>

            <div class="products-field">
                <label for="category_id">Catégorie</label>
                <select id="category_id" name="category_id">
                    <option value="">Toutes les catégories</option>

                    <?php foreach ($categories as $category): ?>
                        <option
                            value="<?= (int) $category['id'] ?>"
                            <?= (string) ($filters['category_id'] ?? '') === (string) $category['id'] ? 'selected' : '' ?>
                        >
                            <?= $escape($category['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="products-field">
                <label for="availability">Disponibilité</label>
                <select id="availability" name="availability">
                    <option value="">Toutes</option>
                    <option value="1" <?= ($filters['availability'] ?? '') === '1' ? 'selected' : '' ?>>
                        Disponible
                    </option>
                    <option value="0" <?= ($filters['availability'] ?? '') === '0' ? 'selected' : '' ?>>
                        Indisponible
                    </option>
                </select>
            </div>

            <div class="products-filter-actions">
                <button type="submit" class="products-primary-button">
                    Filtrer <span>→</span>
                </button>

                <a href="<?= $escape($base) ?>products" class="products-reset-button">
                    Réinitialiser
                </a>
            </div>

        </form>

    </section>

    <section class="products-catalogue">

        <div class="products-catalogue-heading">
            <div>
                <span class="products-eyebrow">VOTRE MENU</span>
                <h2>Catalogue des produits</h2>
                <p><?= $total ?> produit(s) trouvé(s).</p>
            </div>
        </div>

        <?php if (empty($products)): ?>

            <div class="products-empty">
                <span class="products-empty-icon">▧</span>
                <h3>Aucun produit trouvé</h3>
                <p>Essayez de modifier vos filtres ou ajoutez un nouveau produit.</p>

                <a href="<?= $escape($base) ?>products/create" class="products-primary-button">
                    Ajouter un produit <span>→</span>
                </a>
            </div>

        <?php else: ?>

            <div class="products-grid">

                <?php foreach ($products as $product): ?>

                    <article class="product-card">

                        <a
                            href="<?= $escape($base) ?>products/<?= (int) $product['id'] ?>"
                            class="product-card-image-link"
                            aria-label="Voir <?= $escape($product['name']) ?>"
                        >
                            <div class="product-card-image">

                                <?php if (!empty($product['image'])): ?>

                                    <img
                                        src="<?= $escape($base . ltrim($product['image'], '/')) ?>"
                                        alt="<?= $escape($product['name']) ?>"
                                        loading="lazy"
                                    >

                                <?php else: ?>

                                    <div class="product-card-placeholder">
                                        <span>♧</span>
                                        <small>Aucune image</small>
                                    </div>

                                <?php endif; ?>

                                <?php if ((int) $product['is_available'] === 1): ?>
                                    <span class="product-card-status available">
                                        <span></span> Disponible
                                    </span>
                                <?php else: ?>
                                    <span class="product-card-status unavailable">
                                        <span></span> Indisponible
                                    </span>
                                <?php endif; ?>

                            </div>
                        </a>

                        <div class="product-card-content">

                            <span class="product-card-category">
                                <?= $escape($product['category_name'] ?? 'Sans catégorie') ?>
                            </span>

                            <h3><?= $escape($product['name']) ?></h3>

                            <div class="product-card-footer">

                                <strong class="product-card-price">
                                    <?= number_format((int) $product['price'], 0, ',', ' ') ?>
                                    <small>Ar</small>
                                </strong>

                                <a
                                    href="<?= $escape($base) ?>products/<?= (int) $product['id'] ?>"
                                    class="product-card-link"
                                >
                                    Détails <span>↗</span>
                                </a>

                            </div>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

            <?php if ($totalPages > 1): ?>

                <nav class="products-pagination" aria-label="Pagination">

                    <?php if ($currentPage > 1): ?>
                        <?php
                        $previousParams = array_merge($filters, [
                            'page' => $currentPage - 1
                        ]);
                        ?>

                        <a href="<?= $escape($base . 'products?' . http_build_query($previousParams)) ?>">
                            ← Précédent
                        </a>
                    <?php endif; ?>

                    <span>
                        Page <strong><?= $currentPage ?></strong>
                        sur <?= $totalPages ?>
                    </span>

                    <?php if ($currentPage < $totalPages): ?>
                        <?php
                        $nextParams = array_merge($filters, [
                            'page' => $currentPage + 1
                        ]);
                        ?>

                        <a href="<?= $escape($base . 'products?' . http_build_query($nextParams)) ?>">
                            Suivant →
                        </a>
                    <?php endif; ?>

                </nav>

            <?php endif; ?>

        <?php endif; ?>

    </section>

</section>
