<?php
$title = $title ?? 'Nouveau mot de passe';
require __DIR__ . '/../layout/header.php';

$escape = static fn($value) => htmlspecialchars(
    (string) $value,
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8'
);
?>

<section class="auth-page">
    <div class="auth-card">
        <div class="auth-icon">✦</div>

        <div class="auth-heading">
            <span class="auth-eyebrow">SÉCURITÉ DU COMPTE</span>
            <h1>Nouveau mot de passe.</h1>
            <p>Choisissez un nouveau mot de passe sécurisé.</p>
        </div>

        <?php if (!empty($errors)): ?>
            <ul class="form-alert form-alert-error">
                <?php foreach ($errors as $error): ?>
                    <li><?= $escape($error) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form method="post" action="<?= $escape($base_url ?? '/') ?>reset-password">
            <input
                type="hidden"
                name="token"
                value="<?= $escape($token ?? '') ?>"
            >

            <div class="form-group">
                <label for="password">Nouveau mot de passe</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    minlength="8"
                    autocomplete="new-password"
                    required
                >
                <small>8 caractères minimum.</small>
            </div>

            <div class="form-group">
                <label for="password_confirm">Confirmer le mot de passe</label>
                <input
                    id="password_confirm"
                    type="password"
                    name="password_confirm"
                    minlength="8"
                    autocomplete="new-password"
                    required
                >
            </div>

            <button type="submit" class="auth-submit">
                Modifier le mot de passe <span aria-hidden="true">→</span>
            </button>
        </form>
    </div>
</section>

<?php require __DIR__ . '/../layout/footer.php'; ?>
