<?php
$title = $title ?? 'Mot de passe oublié';
require __DIR__ . '/../layout/header.php';

$escape = static fn($value) => htmlspecialchars(
    (string) $value,
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8'
);
?>

<section class="auth-page">
    <div class="auth-card">
        <div class="auth-icon">↗</div>

        <div class="auth-heading">
            <span class="auth-eyebrow">RÉCUPÉRATION DU COMPTE</span>
            <h1>Mot de passe oublié ?</h1>
            <p>
                Saisissez votre adresse e-mail pour recevoir
                les instructions de réinitialisation.
            </p>
        </div>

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

        <form method="post" action="<?= $escape($base_url ?? '/') ?>forgot-password">
            <div class="form-group">
                <label for="email">Adresse e-mail</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    placeholder="exemple@email.com"
                    autocomplete="email"
                    required
                >
            </div>

            <button type="submit" class="auth-submit">
                Envoyer le lien <span aria-hidden="true">→</span>
            </button>
        </form>

        <p class="auth-bottom-text">
            <a href="<?= $escape($base_url ?? '/') ?>login">
                ← Retour à la connexion
            </a>
        </p>
    </div>
</section>

<?php require __DIR__ . '/../layout/footer.php'; ?>
