<?php
$title = $title ?? 'Inscription';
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
            <span class="auth-eyebrow">REJOIGNEZ HOTELINTSIKA</span>
            <h1>Créer un compte.</h1>
            <p>Renseignez vos informations pour commencer.</p>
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

        <form method="post" action="<?= $escape($base_url ?? '/') ?>register">
            <div class="form-group">
                <label for="name">Nom complet</label>
                <input
                    id="name"
                    type="text"
                    name="name"
                    value="<?= $escape($name ?? '') ?>"
                    placeholder="Votre nom"
                    autocomplete="name"
                    required
                >
            </div>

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
                    placeholder="8 caractères minimum"
                    minlength="8"
                    autocomplete="new-password"
                    required
                >
                <small>Utilisez au moins 8 caractères.</small>
            </div>

            <div class="form-group">
                <label for="password_confirm">Confirmer le mot de passe</label>
                <input
                    id="password_confirm"
                    type="password"
                    name="password_confirm"
                    placeholder="Répétez votre mot de passe"
                    minlength="8"
                    autocomplete="new-password"
                    required
                >
            </div>

            <button type="submit" class="auth-submit">
                Créer mon compte <span aria-hidden="true">→</span>
            </button>
        </form>

        <div class="auth-divider"><span>OU</span></div>

        <p class="auth-bottom-text">
            Vous avez déjà un compte ?
            <a href="<?= $escape($base_url ?? '/') ?>login">Se connecter</a>
        </p>
    </div>
</section>

<?php require __DIR__ . '/../layout/footer.php'; ?>
