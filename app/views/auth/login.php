<?php
$title = $title ?? 'Connexion';
require __DIR__ . '/../layout/header.php';

$escape = static fn($value) => htmlspecialchars(
    (string) $value,
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8'
);
?>

<section class="auth-page">
    <div class="auth-card">
        <div class="auth-heading">
            <span class="auth-eyebrow">BIENVENUE SUR HOTELINTSIKA</span>
            <h1>Bon retour.</h1>
            <p>Connectez-vous pour accéder à votre espace.</p>
        </div>

        <?php if (!empty($flash_error)): ?>
            <div class="form-alert form-alert-error">
                <?= $escape($flash_error) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($flash_success)): ?>
            <div class="form-alert form-alert-success">
                <?= $escape($flash_success) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <ul class="form-alert form-alert-error">
                <?php foreach ($errors as $error): ?>
                    <li><?= $escape($error) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form method="post" action="<?= $escape($base_url ?? '/') ?>login">
            <div class="form-group">
                <label for="email">Adresse e-mail</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="<?= $escape($email ?? '') ?>"
                    placeholder="exemple@email.com"
                    autocomplete="email"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    placeholder="Votre mot de passe"
                    autocomplete="current-password"
                    required
                >
            </div>

            <div class="auth-forgot">
                <a href="<?= $escape($base_url ?? '/') ?>forgot-password">
                    Mot de passe oublié ?
                </a>
            </div>

            <button type="submit" class="auth-submit">
                Se connecter <span aria-hidden="true">→</span>
            </button>
        </form>

        <div class="auth-divider"><span>OU</span></div>

        <p class="auth-bottom-text">
            Vous n'avez pas encore de compte ?
            <a href="<?= $escape($base_url ?? '/') ?>register">
                Créer un compte
            </a>
        </p>
    </div>
</section>

<?php require __DIR__ . '/../layout/footer.php'; ?>
