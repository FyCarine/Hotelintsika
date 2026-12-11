<?php
$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$currentPath = rtrim($currentPath, '/') ?: '/';

$isActive = static function (string $path) use ($currentPath): string {
    return $currentPath === $path ||
        ($path !== '/' && strpos($currentPath, $path . '/') === 0)
        ? 'active'
        : '';
};
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $escape($pageTitle ?? 'Hotelintsika') ?> | Hotelintsika</title>
    <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <a href="/" class="brand">Hotelintsika.</a>
        <nav>
            <a href="/" class="nav-link <?= $isActive('/') ?>">⌂ <span>Accueil</span></a>
            <a href="/customers" class="nav-link <?= $isActive('/customers') ?>">♙ <span>Clients</span></a>
            <a href="/products" class="nav-link <?= $isActive('/products') ?>">▣ <span>Produits</span></a>
            <a href="/categories" class="nav-link <?= $isActive('/categories') ?>">▤ <span>Catégories</span></a>
            <a href="/orders" class="nav-link <?= $isActive('/orders') ?>">🛒 <span>Commandes</span></a>
        </nav>
        <div class="sidebar-bottom">
            <a href="/profile" class="nav-link <?= $isActive('/profile') ?>">♙ <span>Mon profil</span></a>
        </div>
    </aside>

    <div class="main-area">
        <header class="topbar">
            <div>
                <span class="muted">Bienvenue sur</span>
                <strong>Hotelintsika</strong>
            </div>
            <a href="/profile" class="btn btn-sm">Mon compte</a>
        </header>
        <main class="page-content">
            <?= $content ?>
        </main>
    </div>
</div>

<nav class="mobile-nav">
    <a href="/" class="<?= $isActive('/') ?>"><span>⌂</span><small>Accueil</small></a>
    <a href="/customers" class="<?= $isActive('/customers') ?>"><span>♙</span><small>Clients</small></a>
    <a href="/products" class="<?= $isActive('/products') ?>"><span>▣</span><small>Produits</small></a>
    <a href="/categories" class="<?= $isActive('/categories') ?>"><span>▤</span><small>Catégories</small></a>
    <a href="/orders" class="<?= $isActive('/orders') ?>"><span>🛒</span><small>Commandes</small></a>
</nav>
</body>
</html>
