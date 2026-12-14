<?php
$title = 'Accueil';

$sessionUser = $_SESSION['user'] ?? null;
$isLoggedIn = !empty($sessionUser);
$role = $sessionUser['role'] ?? null;

$base = rtrim($base_url ?? '/', '/') . '/';

$escape = static function ($value): string {
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
};

$isManager = in_array(
    $role,
    ['gestionnaire', 'administrateur'],
    true
);

$isAdmin = $role === 'administrateur';

require __DIR__ . '/layout/header.php';
?>

<section class="home-page">

    <div class="home-hero">
        <div class="home-hero-content">

            <span class="home-eyebrow">HOTELINTSIKA · GESTION</span>

            <h1>
                <?= $isLoggedIn
                    ? 'Bienvenue dans votre espace.'
                    : 'Bienvenue sur Hotelintsika.' ?>
            </h1>

            <p>
                Gérez votre gargote simplement, retrouvez vos informations
                et accédez rapidement à vos fonctionnalités.
            </p>

            <?php if (!$isLoggedIn): ?>
                <div class="home-hero-actions">
                    <a href="<?= $escape($base) ?>login" class="home-primary-button">
                        Se connecter <span>→</span>
                    </a>

                    <a href="<?= $escape($base) ?>register" class="home-secondary-button">
                        Créer un compte
                    </a>
                </div>
            <?php endif; ?>

        </div>

        <div class="home-hero-decoration" aria-hidden="true">
            <span>H.</span>
        </div>
    </div>

    <?php if ($isLoggedIn): ?>

        <div class="home-section-heading">
            <div>
                <span class="home-eyebrow">ACCÈS RAPIDE</span>
                <h2>Que souhaitez-vous faire ?</h2>
            </div>
        </div>

        <div class="home-shortcuts">

            <?php if ($isManager): ?>

                <a href="<?= $escape($base) ?>customers" class="home-shortcut">
                    <span class="home-shortcut-icon">♙</span>
                    <span class="home-shortcut-text">
                        <strong>Clients</strong>
                        <small>Gérer votre clientèle</small>
                    </span>
                    <span class="home-shortcut-arrow">↗</span>
                </a>

                <a href="<?= $escape($base) ?>products" class="home-shortcut">
                    <span class="home-shortcut-icon">□</span>
                    <span class="home-shortcut-text">
                        <strong>Produits</strong>
                        <small>Consulter les produits</small>
                    </span>
                    <span class="home-shortcut-arrow">↗</span>
                </a>

                <a href="<?= $escape($base) ?>categories" class="home-shortcut">
                    <span class="home-shortcut-icon">▧</span>
                    <span class="home-shortcut-text">
                        <strong>Catégories</strong>
                        <small>Organiser les produits</small>
                    </span>
                    <span class="home-shortcut-arrow">↗</span>
                </a>

                <a href="<?= $escape($base) ?>admin/journal" class="home-shortcut">
                    <span class="home-shortcut-icon">◷</span>
                    <span class="home-shortcut-text">
                        <strong>Journal d'activité</strong>
                        <small>Consulter les événements</small>
                    </span>
                    <span class="home-shortcut-arrow">↗</span>
                </a>

                <?php if ($isAdmin): ?>
                    <a href="<?= $escape($base) ?>admin" class="home-shortcut">
                        <span class="home-shortcut-icon">⚙</span>
                        <span class="home-shortcut-text">
                            <strong>Administration</strong>
                            <small>Gérer les utilisateurs</small>
                        </span>
                        <span class="home-shortcut-arrow">↗</span>
                    </a>
                <?php endif; ?>

            <?php elseif ($role === 'utilisateur'): ?>

                <a href="<?= $escape($base) ?>orders" class="home-shortcut">
                    <span class="home-shortcut-icon">▤</span>
                    <span class="home-shortcut-text">
                        <strong>Mes commandes</strong>
                        <small>Consulter vos commandes</small>
                    </span>
                    <span class="home-shortcut-arrow">↗</span>
                </a>

            <?php endif; ?>

            <a href="<?= $escape($base) ?>profile" class="home-shortcut">
                <span class="home-shortcut-icon">♙</span>
                <span class="home-shortcut-text">
                    <strong>Mon profil</strong>
                    <small>Gérer votre compte</small>
                </span>
                <span class="home-shortcut-arrow">↗</span>
            </a>

        </div>

    <?php else: ?>

        <div class="home-intro">
            <span class="home-intro-icon">✦</span>
            <div>
                <h2>Une gestion plus simple au quotidien.</h2>
                <p>
                    Hotelintsika vous accompagne dans l'organisation
                    et la gestion de votre gargote.
                </p>
            </div>
        </div>

    <?php endif; ?>

</section>

<?php require __DIR__ . '/layout/footer.php'; ?>
