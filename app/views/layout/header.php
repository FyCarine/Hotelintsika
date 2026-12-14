
<?php
/**
 * Header commun à toutes les pages.
 *
 * Variables :
 * - $title
 * - $base_url
 */

$title = $title ?? 'Hotelintsika';
$base_url = rtrim($base_url ?? '/', '/') . '/';

$role = $_SESSION['user']['role'] ?? null;
$isLoggedIn = !empty($_SESSION['user']);

$isManager = in_array(
    $role,
    ['gestionnaire', 'administrateur'],
    true
);

$isAdmin = $role === 'administrateur';

$isEmailVerified = !empty($_SESSION['user']['email_verified_at']);

$escape = static function (string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
};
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

<header>
    <div class="brand">
        <a href="<?= $escape($base_url) ?>">
            Hotelintsika
        </a>
    </div>

    <nav>
        <a href="<?= $escape($base_url) ?>">
            Accueil
        </a>

        <?php if ($isLoggedIn): ?>

            <?php if ($role === 'utilisateur'): ?>
                <a href="<?= $escape($base_url) ?>orders">
                    Mes commandes
                </a>
            <?php endif; ?>

            <?php if ($isManager): ?>
                <a href="<?= $escape($base_url) ?>dashboard">
                    Dashboard
                </a>

                <a href="<?= $escape($base_url) ?>customers">
                    Clients
                </a>

                <a href="<?= $escape($base_url) ?>admin/journal">
                    Journal d’activité
                </a>
            <?php endif; ?>

            <?php if ($isAdmin): ?>
                <a href="<?= $escape($base_url) ?>admin">
                    Administration
                </a>
            <?php endif; ?>

            <a href="<?= $escape($base_url) ?>profile">
                Profil
            </a>

            <form
                method="post"
                action="<?= $escape($base_url) ?>logout"
                style="display:inline"
            >
                <button type="submit" class="btn-logout">
                    Déconnexion
                </button>
            </form>

        <?php else: ?>

            <a href="<?= $escape($base_url) ?>login">
                Connexion
            </a>

            <a href="<?= $escape($base_url) ?>register">
                Inscription
            </a>

        <?php endif; ?>
    </nav>
</header>

<?php if ($isLoggedIn && !$isEmailVerified): ?>
    <div class="email-verification-warning">
        <span>
            ⚠️ Votre adresse email n'est pas vérifiée.
        </span>

        <form
            method="post"
            action="<?= $escape($base_url) ?>resend-verification"
            style="margin: 0;"
        >
            <button type="submit">
                Renvoyer le lien
            </button>
        </form>
    </div>
<?php endif; ?>

<main>
