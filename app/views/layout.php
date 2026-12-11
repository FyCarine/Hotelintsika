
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

<?php
/**
 * Layout principal.
 * Variables attendues :
 *   - $title   (string|null)
 *   - $content (string)  HTML de la vue enfant (obligatoire)
 */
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

    <!-- Navigation ordinateur -->
    <aside class="sidebar">

        <a href="/" class="brand">
            Hotelintsika.
        </a>

        <nav>
            <a href="/" class="nav-link <?= $isActive('/') ?>">
                Accueil
            </a>

            <a href="/customers" class="nav-link <?= $isActive('/customers') ?>">
                Clients
            </a>

            <a href="/products" class="nav-link <?= $isActive('/products') ?>">
                Produits
            </a>

            <a href="/orders" class="nav-link <?= $isActive('/orders') ?>">
                Commandes
            </a>
        </nav>

        <div class="sidebar-bottom">
            <a href="/profile" class="nav-link <?= $isActive('/profile') ?>">
                Mon profil
            </a>
        </div>

    </aside>

    <!-- Zone principale -->
    <div class="main-area">

        <header class="topbar">
            <div>
                <span class="muted">Bienvenue sur</span>
                <strong>Hotelintsika</strong>
            </div>

            <a href="/profile" class="btn btn-sm">
                Mon compte
            </a>
        </header>

        <main class="page-content">
            <?= $content ?>
        </main>

    </div>

</div>

<!-- Navigation mobile -->
<nav class="mobile-nav">

    <a href="/" class="<?= $isActive('/') ?>">
        <span>⌂</span>
        Accueil
    </a>

    <a href="/customers" class="<?= $isActive('/customers') ?>">
        <span>♙</span>
        Clients
    </a>

    <a href="/categories" class="<?= $isActive('/categories') ?>">
        <span>▣</span>
        Produits
    </a>

    <a href="/products" class="<?= $isActive('/products') ?>">
        <span>▣</span>
        Produits
    </a>

    <a href="/orders" class="<?= $isActive('/orders') ?>">
        <span>🛒</span>
        Commandes
    </a>

</nav>

</body>
</html>
