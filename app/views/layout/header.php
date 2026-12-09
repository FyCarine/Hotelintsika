<?php
/**
 * Header commun à toutes les pages.
 * Variables attendues (optionnelles) :
 *   - $title    (string)
 *   - $base_url (string)  → déjà fourni par Flight via flight.base_url
 */
$title = $title ?? 'Hotelintsika';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?> — Hotelintsika</title>
    <link rel="stylesheet" href="<?= htmlspecialchars($base_url ?? '/') ?>assets/css/style.css">
</head>
<body>
    <header>
        <div class="brand">Hotelintsika</div>
<nav>
    <a href="<?= htmlspecialchars($base_url ?? '/') ?>">Accueil</a>

    <?php if (!empty($_SESSION['user'])): ?>
        <?php $role = $_SESSION['user']['role'] ?? ''; ?>

        <?php if ($role === 'utilisateur'): ?>
            <a href="<?= htmlspecialchars($base_url ?? '/') ?>orders">Mes commandes</a>
        <?php endif; ?>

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
    <main>