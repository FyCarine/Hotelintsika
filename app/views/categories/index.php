
<?php
$pageTitle = 'Catégories';

$categories = $categories ?? [];
$errors = $errors ?? [];
?>

<div class="customers-page">

    <div class="page-heading">
        <div>
            <span class="eyebrow">GESTION DU MENU</span>
            <h1>Catégories</h1>
            <p>Organisez les produits de votre établissement.</p>
        </div>

        <a href="<?= $escape($base_url) ?>categories/create"
           class="btn-primary">
            <span>+</span>
            Ajouter une catégorie
        </a>
    </div>

    <div class="customers-summary">
        <div class="summary-icon">▦</div>
        <div>
            <span>Total des catégories</span>
            <strong><?= count($categories) ?></strong>
        </div>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="error">
            <?php foreach ($errors as $error): ?>
                <p><?= $escape($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <section class="customers-section">

        <div class="section-heading">
            <h2>Vos catégories</h2>
            <p>Retrouvez ici les différentes catégories de votre menu.</p>
        </div>

        <?php if (empty($categories)): ?>

            <div class="empty-state">
                <h3>Aucune catégorie enregistrée</h3>
                <p>Ajoutez votre première catégorie pour organiser vos produits.</p>
            </div>

        <?php else: ?>

            <div class="management-grid">

                <?php foreach ($categories as $category): ?>

                    <?php
                    $productCount = (int) ($category['product_count'] ?? 0);
                    ?>

                    <article class="management-card category-card">

                        <div class="management-card-top">
                            <div class="management-icon">▦</div>

                            <span class="management-count">
                                <?= $productCount ?>
                                produit<?= $productCount > 1 ? 's' : '' ?>
                            </span>
                        </div>

                        <div class="management-card-content">
                            <h3><?= $escape($category['name']) ?></h3>

                            <p>
                                <?= !empty($category['description'])
                                    ? $escape($category['description'])
                                    : 'Aucune description renseignée.' ?>
                            </p>
                        </div>

                        <div class="management-actions">

                            <a href="<?= $escape($base_url) ?>categories/<?= (int) $category['id'] ?>/edit"
                               class="management-edit">
                                Modifier
                            </a>

                            <?php if ($productCount === 0): ?>

                                <form method="POST"
                                      action="<?= $escape($base_url) ?>categories/<?= (int) $category['id'] ?>/delete"
                                      onsubmit="return confirm('Voulez-vous vraiment supprimer cette catégorie ?');">

                                    <button type="submit" class="management-delete">
                                        Supprimer
                                    </button>
                                </form>

                            <?php else: ?>

                                <span class="management-disabled"
                                      title="Cette catégorie contient des produits.">
                                    Suppression impossible
                                </span>

                            <?php endif; ?>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </section>

</div>
