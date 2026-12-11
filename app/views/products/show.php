<?php
$pageTitle = 'Détail du produit';
$product = $product ?? [];
?>
<div class="customers-page">
    <div class="page-heading">
        <div>
            <span class="eyebrow">GESTION DU CATALOGUE</span>
            <h1>Fiche produit</h1>
            <p>Consultez les informations détaillées de ce produit.</p>
        </div>
        <a href="<?= $escape($base_url) ?>products" class="btn-secondary">← Retour à la liste</a>
    </div>

    <section class="customer-profile">
        <div class="product-detail-header">
            <?php if (!empty($product['image'])): ?>
                <img class="product-detail-image" src="<?= $escape($product['image']) ?>" alt="<?= $escape($product['name']) ?>">
            <?php else: ?>
                <div class="product-detail-placeholder">▣</div>
            <?php endif; ?>
            <div class="product-detail-title">
                <span class="eyebrow"><?= $escape($product['category_name']) ?></span>
                <h2><?= $escape($product['name']) ?></h2>
                <strong class="product-price"><?= number_format((int) $product['price'], 0, ',', ' ') ?> Ar</strong>
                <span class="status-pill <?= (int) $product['is_available'] === 1 ? 'status-available' : 'status-unavailable' ?>">
                    <?= (int) $product['is_available'] === 1 ? 'Disponible' : 'Indisponible' ?>
                </span>
            </div>
        </div>

        <div class="profile-divider"></div>
        <h3 class="profile-section-title">Informations du produit</h3>
        <div class="profile-details">
            <div class="detail-item">
                <span>Catégorie</span>
                <strong><?= $escape($product['category_name']) ?></strong>
            </div>
            <div class="detail-item">
                <span>Prix</span>
                <strong><?= number_format((int) $product['price'], 0, ',', ' ') ?> Ar</strong>
            </div>
            <div class="detail-item detail-wide">
                <span>Description</span>
                <strong><?= nl2br($escape($product['description'] ?: 'Aucune description renseignée.')) ?></strong>
            </div>
            <div class="detail-item">
                <span>Date de création</span>
                <strong><?= $escape($product['created_at'] ?? 'Non renseignée') ?></strong>
            </div>
            <div class="detail-item">
                <span>Dernière modification</span>
                <strong><?= $escape($product['updated_at'] ?? 'Non renseignée') ?></strong>
            </div>
        </div>

        <div class="profile-actions">
            <a href="<?= $escape($base_url) ?>products/<?= (int) $product['id'] ?>/edit" class="btn-primary">Modifier le produit</a>
            <a href="<?= $escape($base_url) ?>products" class="btn-cancel">Retour au catalogue</a>
        </div>
    </section>

    <section class="delete-card product-delete-panel">
        <h2>Suppression du produit</h2>
        <p class="delete-description">Le produit sera retiré du catalogue, mais ses références historiques seront conservées.</p>
        <form method="POST"
              action="<?= $escape($base_url) ?>products/<?= (int) $product['id'] ?>/delete"
              class="delete-actions"
              onsubmit="return confirm('Voulez-vous vraiment supprimer ce produit ?');">
            <button type="submit" class="btn-danger">Supprimer ce produit</button>
        </form>
    </section>
</div>
