
<?php $pageTitle = 'Accueil'; ?>

<div class="card">
    <h1>Bienvenue sur Hotelintsika</h1>
    <p>Application de gestion de gargote.</p>
    <p>
        <a href="<?= $escape($base_url) ?>customers">
            Gérer les clients
        </a>
    </p>
</div>
<?php
$title = $title ?? 'Accueil';
require __DIR__ . '/layout/header.php';
?>

<div class="card">
    <h1>Bienvenue sur Hotelintsika</h1>
    <p class="muted"><?= htmlspecialchars($message ?? 'Application de gestion de gargote') ?></p>

    <p class="mt-24">
        <?php if (empty($_SESSION['user'])): ?>
            <a href="<?= htmlspecialchars($base_url ?? '/') ?>login" class="btn">Se connecter</a>
            <a href="<?= htmlspecialchars($base_url ?? '/') ?>register" class="btn btn-secondary">Créer un compte</a>
        <?php else: ?>
            <a href="<?= htmlspecialchars($base_url ?? '/') ?>dashboard" class="btn">Aller au dashboard</a>
        <?php endif; ?>
    </p>

    <hr>

    <h2>À propos</h2>
    <p>Hotelintsika est une petite gargote proposant des plats malgaches traditionnels : riz au poulet, riz au zébu, boissons fraîches et desserts maison.</p>

    <p class="muted">Env : <code><?= htmlspecialchars($env ?? '') ?></code>
       — Debug : <code><?= !empty($debug) ? 'oui' : 'non' ?></code></p>
</div>

<?php require __DIR__ . '/layout/footer.php'; ?>
