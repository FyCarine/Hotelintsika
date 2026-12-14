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
