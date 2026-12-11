<?php
$errors = $errors ?? [];
$filters = $filters ?? [];
$products = $products ?? [];
$categories = $categories ?? [];
$currentPage = $currentPage ?? 1;
$totalPages = $totalPages ?? 1;
$total = $total ?? 0;
?>

<div class="page-header">
    <div>
        <h1>Produits</h1>
        <p>Gérez les produits de votre établissement.</p>
    </div>

    <a href="<?= $escape('/products/create') ?>" class="btn btn-primary">
        Ajouter un produit
    </a>
</div>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <?php foreach ($errors as $error): ?>
            <p><?= $escape($error) ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="card">
    <form method="GET" action="<?= $escape('/products') ?>" class="filters-form">
        <div class="form-group">
            <label for="search">Rechercher</label>
            <input
                type="text"
                id="search"
                name="search"
                value="<?= $escape($filters['search'] ?? '') ?>"
                placeholder="Nom du produit..."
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
                <option value="1" <?= ($filters['availability'] ?? '') === '1' ? 'selected' : '' ?>>
                    Disponible
                </option>
                <option value="0" <?= ($filters['availability'] ?? '') === '0' ? 'selected' : '' ?>>
                    Indisponible
                </option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Filtrer</button>
        <a href="<?= $escape('/products') ?>" class="btn btn-secondary">Réinitialiser</a>
    </form>
</div>

<div class="card">
    <p><?= (int) $total ?> produit(s) trouvé(s)</p>

    <?php if (empty($products)): ?>
        <p>Aucun produit trouvé.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Produit</th>
                        <th>Catégorie</th>
                        <th>Prix</th>
                        <th>Disponibilité</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td><?= $escape($product['name']) ?></td>
                            <td><?= $escape($product['category_name']) ?></td>
                            <td><?= number_format((int) $product['price'], 0, ',', ' ') ?> Ar</td>
                            <td>
                                <?php if ((int) $product['is_available'] === 1): ?>
                                    <span class="badge badge-success">Disponible</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">Indisponible</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="<?= $escape('/products/' . $product['id']) ?>">Détails</a>
                                |
                                <a href="<?= $escape('/products/' . $product['id'] . '/edit') ?>">Modifier</a>

                                <form
                                    method="POST"
                                    action="<?= $escape('/products/' . $product['id'] . '/delete') ?>"
                                    onsubmit="return confirm('Voulez-vous vraiment supprimer ce produit ?');"
                                    style="display:inline;"
                                >
                                    <button type="submit" class="btn-link">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php if ($totalPages > 1): ?>
            <div class="pagination">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <?php
                    $queryParams = array_merge($filters, ['page' => $i]);
                    $url = '/products?' . http_build_query($queryParams);
                    ?>
                    <a
                        href="<?= $escape($url) ?>"
                        class="<?= $i === $currentPage ? 'active' : '' ?>"
                    >
                        <?= $i ?>
                    </a>
                <?php endfor; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>