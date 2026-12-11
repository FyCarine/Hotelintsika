<?php
$product = $product ?? [];
?>

<div class="page-header">
    <div>
        <h1>Détails du produit</h1>
        <p>Informations complètes sur ce produit.</p>
    </div>

    <div>
        <a href="<?= $escape('/products/' . $product['id'] . '/edit') ?>" class="btn btn-primary">
            Modifier
        </a>
        <a href="<?= $escape('/products') ?>" class="btn btn-secondary">
            Retour
        </a>
    </div>
</div>

<div class="card">
    <?php if (!empty($product['image'])): ?>
        <div class="product-image">
            <img
                src="<?= $escape($product['image']) ?>"
                alt="<?= $escape($product['name']) ?>"
                style="max-width: 300px; height: auto;"
            >
        </div>
    <?php endif; ?>

    <h2><?= $escape($product['name']) ?></h2>

    <p>
        <strong>Catégorie :</strong>
        <?= $escape($product['category_name']) ?>
    </p>

    <p>
        <strong>Prix :</strong>
        <?= number_format((int) $product['price'], 0, ',', ' ') ?> Ar
    </p>

    <p>
        <strong>Description :</strong><br>
        <?= nl2br($escape($product['description'] ?? 'Aucune description')) ?>
    </p>

    <p>
        <strong>Disponibilité :</strong>
        <?= (int) $product['is_available'] === 1 ? 'Disponible' : 'Indisponible' ?>
    </p>

    <p>
        <strong>Créé le :</strong>
        <?= $escape($product['created_at'] ?? '') ?>
    </p>

    <p>
        <strong>Dernière modification :</strong>
        <?= $escape($product['updated_at'] ?? '') ?>
    </p>
</div>

<div class="card">
    <form
        method="POST"
        action="<?= $escape('/products/' . $product['id'] . '/delete') ?>"
        onsubmit="return confirm('Voulez-vous vraiment supprimer ce produit ?');"
    >
        <button type="submit" class="btn btn-danger">
            Supprimer ce produit
        </button>
    </form>
</div>