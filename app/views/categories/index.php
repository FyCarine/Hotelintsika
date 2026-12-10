<?php
$categories = $categories ?? [];
$errors = $errors ?? [];
?>

<div class="page-header">
    <div>
        <h1>Catégories</h1>
        <p>Gérez les catégories de vos produits.</p>
    </div>

    <a href="/categories/create" class="btn btn-primary">
        + Ajouter une catégorie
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
    <div class="card-header">
        <h2>Liste des catégories</h2>
        <span><?= count($categories) ?> catégorie(s)</span>
    </div>

    <?php if (empty($categories)): ?>
        <div class="empty-state">
            <p>Aucune catégorie enregistrée.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Description</th>
                        <th>Produits</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($categories as $category): ?>
                        <tr>
                            <td>
                                <strong>
                                    <?= $escape($category['name']) ?>
                                </strong>
                            </td>

                            <td>
                                <?= $escape($category['description'] ?? '') ?>
                            </td>

                            <td>
                                <?= (int) ($category['product_count'] ?? 0) ?>
                            </td>

                            <td class="actions">
                                <a
                                    href="/categories/<?= (int) $category['id'] ?>/edit"
                                    class="btn btn-secondary"
                                >
                                    Modifier
                                </a>

                                <form
                                    method="POST"
                                    action="/categories/<?= (int) $category['id'] ?>/delete"
                                    onsubmit="return confirm('Voulez-vous vraiment supprimer cette catégorie ?');"
                                >
                                    <button
                                        type="submit"
                                        class="btn btn-danger"
                                    >
                                        Supprimer
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>