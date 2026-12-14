<?php

declare(strict_types=1);

/**
 * Header commun Hotelintsika.
 */

$title = $title ?? 'Hotelintsika';
$base_url = rtrim($base_url ?? '/', '/') . '/';

$sessionUser = $_SESSION['user'] ?? null;
$role = $sessionUser['role'] ?? null;
$isLoggedIn = !empty($sessionUser);

$isManager = in_array(
    $role,
    ['gestionnaire', 'administrateur'],
    true
);

$isAdmin = $role === 'administrateur';
$isEmailVerified = !empty($sessionUser['email_verified_at']);

$escape = static function ($value): string {
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
};

$homeUrl = $base_url;

/*
|--------------------------------------------------------------------------
| Détection de la page active
|--------------------------------------------------------------------------
*/

$currentPath = parse_url(
    $_SERVER['REQUEST_URI'] ?? '/',
    PHP_URL_PATH
);

$currentPath = rtrim((string) $currentPath, '/') ?: '/';

$isActive = static function (
    string $url,
    bool $exact = false
) use ($currentPath): string {

    $targetPath = parse_url($url, PHP_URL_PATH);
    $targetPath = rtrim((string) $targetPath, '/') ?: '/';

    if ($currentPath === $targetPath) {
        return 'active';
    }

    if (
        !$exact &&
        $targetPath !== '/' &&
        strpos($currentPath, $targetPath . '/') === 0
    ) {
        return 'active';
    }

    return '';
};

/*
|--------------------------------------------------------------------------
| Navigation selon le rôle
|--------------------------------------------------------------------------
*/

$navigation = [
    [
        'label' => 'Accueil',
        'url' => $homeUrl,
        'icon' => '⌂',
        'exact' => true,
    ],
];

if ($isLoggedIn) {

    if ($role === 'utilisateur') {
        $navigation[] = [
            'label' => 'Mes commandes',
            'url' => $base_url . 'orders',
            'icon' => '▤',
        ];
    }

    if ($isManager) {

        
    if ($isManager) {

        $navigation[] = [
            'label' => 'Clients',
            'url' => $base_url . 'customers',
            'icon' => '♙',
        ];

        $navigation[] = [
            'label' => 'Produits',
            'url' => $base_url . 'products',
            'icon' => '□',
        ];

        $navigation[] = [
            'label' => 'Catégories',
            'url' => $base_url . 'categories',
            'icon' => '▧',
        ];

        $navigation[] = [
            'label' => 'Commandes',
            'url' => $base_url . 'orders',
            'icon' => '▤',
        ];

        $navigation[] = [
            'label' => 'Journal d’activité',
            'url' => $base_url . 'admin/journal',
            'icon' => '◷',
            'exact' => true,
        ];
    }

    }

    if ($isAdmin) {
        $navigation[] = [
            'label' => 'Administration',
            'url' => $base_url . 'admin',
            'icon' => '⚙',
            'exact' => true,
        ];
    }

    $navigation[] = [
        'label' => 'Profil',
        'url' => $base_url . 'profile',
        'icon' => '♙',
    ];
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= $escape($title) ?> — Hotelintsika</title>

    <link
        rel="stylesheet"
        href="<?= $escape($base_url) ?>assets/css/app.css"
    >
</head>

<body>

<div class="app-shell">

    <?php if ($isLoggedIn): ?>

        <aside class="sidebar">

            <a href="<?= $escape($homeUrl) ?>" class="brand">
                Hotelintsika<span>.</span>
            </a>

            <p class="sidebar-label">MENU PRINCIPAL</p>

            <nav class="sidebar-navigation">

                <?php foreach ($navigation as $item): ?>

                    <a
                        href="<?= $escape($item['url']) ?>"
                        class="nav-link <?= $isActive(
                            $item['url'],
                            $item['exact'] ?? false
                        ) ?>"
                    >
                        <span class="nav-icon" aria-hidden="true">
                            <?= $escape($item['icon']) ?>
                        </span>

                        <span><?= $escape($item['label']) ?></span>
                    </a>

                <?php endforeach; ?>

            </nav>

            <div class="sidebar-bottom">

                <form
                    method="post"
                    action="<?= $escape($base_url) ?>logout"
                >
                    <button type="submit" class="btn btn-secondary">
                        Déconnexion
                    </button>
                </form>

            </div>

        </aside>

    <?php endif; ?>

    <div class="main-area">

        <header class="topbar">

            <a href="<?= $escape($homeUrl) ?>" class="topbar-brand">
                Hotelintsika<span>.</span>
            </a>

            <div class="topbar-actions">

                <?php if ($isLoggedIn): ?>

                    <a
                        href="<?= $escape($base_url) ?>profile"
                        class="btn btn-secondary btn-sm"
                    >
                        Mon compte
                    </a>

                <?php else: ?>

                    <a
                        href="<?= $escape($base_url) ?>login"
                        class="btn btn-secondary btn-sm"
                    >
                        Connexion
                    </a>

                    <a
                        href="<?= $escape($base_url) ?>register"
                        class="btn btn-sm"
                    >
                        Inscription
                    </a>

                <?php endif; ?>

            </div>

        </header>

        <?php if ($isLoggedIn && !$isEmailVerified): ?>

            <div class="alert email-verification-warning">

                <span>
                    Votre adresse e-mail n'est pas vérifiée.
                </span>

                <form
                    method="post"
                    action="<?= $escape($base_url) ?>resend-verification"
                >
                    <button type="submit" class="btn btn-sm">
                        Renvoyer le lien
                    </button>
                </form>

            </div>

        <?php endif; ?>

        <main class="page-content">
