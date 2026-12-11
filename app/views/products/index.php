
<?php
$pageTitle = 'Produits';

$errors = $errors ?? [];
$filters = $filters ?? [];
$products = $products ?? [];
$categories = $categories ?? [];
$currentPage = $currentPage ?? 1;
$totalPages = $totalPages ?? 1;
$total = $total ?? 0;
?>

<div class="customers-page">

    <div class="page-heading">
        <div>
            <span class="eyebrow">GESTION DU MENU</span>
            <h1>Produits</h1>
            <p>Gérez les plats, boissons et autres produits de votre établissement.</p>
        </div>

        <a href="<?= $escape($base_url) ?>products/create"
           class="btn-primary">
            <span>+</span>
            Ajouter un produit
        </a>
    </div>

    <div class="customers-summary">
        <div class="summary-icon">♧</div>
        <div>
            <span>Total des produits</span>
            <strong><?= (int) $total ?></strong>
        </div>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="error">
            <?php foreach ($errors as $error): ?>
                <p><?= $escape($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- FILTRES -->
    <section class="customers-section product-filters-section">

        <div class="section-heading">
            <h2>Rechercher un produit</h2>
            <p>Filtrez les produits selon vos besoins.</p>
        </div>

        <form method="GET"
              action="<?= $escape($base_url) ?>products"
              class="product-filters">

            <div class="form-group">
                <label for="search">Nom du produit</label>
                <input
                    type="text"
                    id="search"
                    name="search"
                    value="<?= $escape($filters['search'] ?? '') ?>"
                    placeholder="Ex : Riz au poulet..."
                >
            </div>

            <div class="form-group">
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

            <div class="form-group">
                <label for="availability">Disponibilité</label>
                <select id="availability" name="availability">
                    <option value="">Toutes</option>
                    <option value="1"
                        <?= ($filters['availability'] ?? '') === '1' ? 'selected' : '' ?>>
                        Disponible
                    </option>
                    <option value="0"
                        <?= ($filters['availability'] ?? '') === '0' ? 'selected' : '' ?>>
                        Indisponible
                    </option>
                </select>
            </div>

            <div class="product-filter-actions">
                <button type="submit" class="btn-primary">
                    Filtrer
                </button>

                <a href="<?= $escape($base_url) ?>products"
                   class="filter-reset">
                    Réinitialiser
                </a>
            </div>

        </form>

    </section>

    <!-- PRODUITS -->
    <section class="customers-section products-section">

        <div class="section-heading">
            <h2>Catalogue des produits</h2>
            <p><?= (int) $total ?> produit(s) trouvé(s).</p>
        </div>

        <?php if (empty($products)): ?>

            <div class="empty-state">
                <h3>Aucun produit trouvé</h3>
                <p>Essayez de modifier vos filtres ou ajoutez un produit.</p>
            </div>

        <?php else: ?>

            <div class="management-grid products-grid">

                <?php foreach ($products as $product): ?>

                    <article class="management-card product-card">

                        <div class="product-image">

                            <?php if (!empty($product['image'])): ?>

                                <img
                                    src="<?= $escape($base_url . ltrim($product['image'], '/')) ?>"
                                    alt="<?= $escape($product['name']) ?>"
                                >

                            <?php else: ?>

                                <div class="product-image-placeholder">
                                    <span>♧</span>
                                    <small>Aucune image</small>
                                </div>

                            <?php endif; ?>

                            <?php if ((int) $product['is_available'] === 1): ?>
                                <span class="product-status available">
                                    Disponible
                                </span>
                            <?php else: ?>
                                <span class="product-status unavailable">
                                    Indisponible
                                </span>
                            <?php endif; ?>

                        </div>

                        <div class="product-card-content">

                            <span class="product-category">
                                <?= $escape($product['category_name'] ?? 'Sans catégorie') ?>
                            </span>

                            <h3><?= $escape($product['name']) ?></h3>

                            <div class="product-card-bottom">

                                <strong class="product-price">
                                    <?= number_format((int) $product['price'], 0, ',', ' ') ?>
                                    <small>Ar</small>
                                </strong>

                                <a href="<?= $escape($base_url) ?>products/<?= (int) $product['id'] ?>"
                                   class="product-details-link">
                                    Détails →
                                </a>

                            </div>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

            <!-- PAGINATION -->
            <?php if ($totalPages > 1): ?>

                <div class="pagination">

                    <?php if ($currentPage > 1): ?>
                        <?php
                        $previousParams = array_merge($filters, [
                            'page' => $currentPage - 1
                        ]);
                        ?>
                        <a href="<?= $escape($base_url . 'products?' . http_build_query($previousParams)) ?>"
                           class="btn-page">
                            ← Précédent
                        </a>
                    <?php endif; ?>

                    <span>
                        Page <?= (int) $currentPage ?>
                        / <?= (int) $totalPages ?>
                    </span>

                    <?php if ($currentPage < $totalPages): ?>
                        <?php
                        $nextParams = array_merge($filters, [
                            'page' => $currentPage + 1
                        ]);
                        ?>
                        <a href="<?= $escape($base_url . 'products?' . http_build_query($nextParams)) ?>"
                           class="btn-page">
                            Suivant →
                        </a>
                    <?php endif; ?>

                </div>

            <?php endif; ?>

        <?php endif; ?>

    </section>

</div>
