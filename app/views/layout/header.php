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

$canManage = in_array(
    $role,
    ['gestionnaire', 'administrateur'],
    true
);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?> — Hotelintsika</title>

    <link
        rel="stylesheet"
        href="<?= htmlspecialchars($base_url, ENT_QUOTES, 'UTF-8') ?>assets/css/app.css"
    >
</head>

<body>

<header>
    <div class="brand">
        Hotelintsika
    </div>

    <nav>
        <a href="<?= htmlspecialchars($base_url, ENT_QUOTES, 'UTF-8') ?>">
            Accueil
        </a>

        <?php if ($isLoggedIn): ?>

            <?php if ($role === 'utilisateur'): ?>
                <a href="<?= htmlspecialchars($base_url, ENT_QUOTES, 'UTF-8') ?>orders">
                    Mes commandes
                </a>
            <?php endif; ?>

            <?php if ($canManage): ?>
                <a href="<?= htmlspecialchars($base_url, ENT_QUOTES, 'UTF-8') ?>dashboard">
                    Dashboard
                </a>

                <a href="<?= htmlspecialchars($base_url, ENT_QUOTES, 'UTF-8') ?>customers">
                    Clients
                </a>

                <a href="<?= htmlspecialchars($base_url, ENT_QUOTES, 'UTF-8') ?>admin/journal">
                    Journal d’activité
                </a>
            <?php endif; ?>

            <a href="<?= htmlspecialchars($base_url, ENT_QUOTES, 'UTF-8') ?>profile">
                Profil
            </a>

            <form
                method="post"
                action="<?= htmlspecialchars($base_url, ENT_QUOTES, 'UTF-8') ?>logout"
                style="display:inline"
            >
                <button type="submit" class="btn-logout">
                    Déconnexion
                </button>
            </form>

        <?php else: ?>

            <a href="<?= htmlspecialchars($base_url, ENT_QUOTES, 'UTF-8') ?>login">
                Connexion
            </a>

            <a href="<?= htmlspecialchars($base_url, ENT_QUOTES, 'UTF-8') ?>register">
                Inscription
            </a>

        <?php endif; ?>
    </nav>
</header>

<main>
        <?php if (in_array($role, ['gestionnaire', 'administrateur'], true)): ?>
            <a href="<?= htmlspecialchars($base_url ?? '/') ?>dashboard">Dashboard</a>
        <?php endif; ?>

        <?php if (in_array($role, ['gestionnaire', 'administrateur'], true)): ?>
            <a href="<?= htmlspecialchars($base_url ?? '/') ?>customers">Clients</a>
        <?php endif; ?>

        <?php if ($role === 'administrateur'): ?>
            <a href="<?= htmlspecialchars($base_url ?? '/') ?>admin">Admin</a>
        <?php endif; ?>

        <a href="<?= htmlspecialchars($base_url ?? '/') ?>profile">Profil</a>

        <form method="post" action="<?= htmlspecialchars($base_url ?? '/') ?>logout" style="display:inline">
            <button type="submit" class="btn-logout">Déconnexion</button>
        </form>
    <?php else: ?>
        <a href="<?= htmlspecialchars($base_url ?? '/') ?>login">Connexion</a>
        <a href="<?= htmlspecialchars($base_url ?? '/') ?>register">Inscription</a>
    <?php endif; ?>
</nav>
    </header>

    
<?php if (!empty($_SESSION['user']) && empty($_SESSION['user']['email_verified_at'])): ?>
    <div style="background: #d29922; color: #0b0f14; padding: 10px 1.5rem; display: flex; justify-content: space-between; align-items: center; font-size: 0.9rem;">
        <span>⚠️ Votre adresse email n'est pas vérifiée.</span>
        <form method="post" action="<?= htmlspecialchars($base_url ?? '/') ?>resend-verification" style="margin: 0;">
            <button type="submit" style="margin: 0; padding: 6px 12px; background: #0b0f14; color: #fff; font-size: 0.85rem;">Renvoyer le lien</button>
        </form>
    </div>
<?php endif; ?>
    <main>
