<?php
$title = $title ?? 'Mon profil';
require __DIR__ . '/../layout/header.php';

$escape = static fn($value) => htmlspecialchars(
    (string) $value,
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8'
);

$profileName = $user['name'] ?? '';
$profileEmail = $user['email'] ?? '';
$isVerified = !empty($user['email_verified_at']);
$initial = strtoupper(substr($profileName ?: 'U', 0, 1));
?>

<section class="profile-page">
    <div class="profile-heading">
        <div>
            <span class="auth-eyebrow">MON ESPACE</span>
            <h1>Mon profil</h1>
            <p>Gérez vos informations personnelles et votre sécurité.</p>
        </div>
    </div>

    <?php if (!empty($flash_success)): ?>
        <div class="form-alert form-alert-success">
            <?= $escape($flash_success) ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($flash_error)): ?>
        <div class="form-alert form-alert-error">
            <?= $escape($flash_error) ?>
        </div>
    <?php endif; ?>

    <div class="profile-grid">
        <section class="profile-card">
            <div class="profile-user">
                <div class="profile-avatar"><?= $escape($initial) ?></div>
                <div>
                    <h2><?= $escape($profileName) ?></h2>
                    <p><?= $escape($profileEmail) ?></p>
                </div>
            </div>

            <div class="profile-status">
                <span>Vérification de l'adresse e-mail</span>

                <?php if ($isVerified): ?>
                    <span class="status-pill status-verified">
                        <span></span> Adresse vérifiée
                    </span>
                <?php else: ?>
                    <span class="status-pill status-pending">
                        <span></span> Non vérifiée
                    </span>

                    <form
                        method="post"
                        action="<?= $escape($base_url ?? '/') ?>resend-verification"
                    >
                        <button type="submit" class="btn-secondary">
                            Renvoyer le lien
                        </button>
                    </form>
                <?php endif; ?>
            </div>

            <div class="profile-divider"></div>

            <div class="profile-section-heading">
                <h2>Informations personnelles</h2>
                <p>Modifiez les informations associées à votre compte.</p>
            </div>

            <form method="post" action="<?= $escape($base_url ?? '/') ?>profile">
                <div class="form-group">
                    <label for="name">Nom complet</label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="<?= $escape($profileName) ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="email">Adresse e-mail</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="<?= $escape($profileEmail) ?>"
                        required
                    >
                </div>

                <button type="submit" class="auth-submit">
                    Enregistrer les modifications
                </button>
            </form>
        </section>

        <section class="profile-card">
            <div class="profile-security-icon">⌑</div>

            <div class="profile-section-heading">
                <h2>Sécurité du compte</h2>
                <p>Choisissez un mot de passe difficile à deviner.</p>
            </div>

            <form
                method="post"
                action="<?= $escape($base_url ?? '/') ?>profile/password"
            >
                <div class="form-group">
                    <label for="current_password">Mot de passe actuel</label>
                    <input
                        id="current_password"
                        type="password"
                        name="current_password"
                        autocomplete="current-password"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="new_password">Nouveau mot de passe</label>
                    <input
                        id="new_password"
                        type="password"
                        name="new_password"
                        minlength="8"
                        autocomplete="new-password"
                        required
                    >
                    <small>8 caractères minimum.</small>
                </div>

                <div class="form-group">
                    <label for="new_password_confirm">
                        Confirmer le nouveau mot de passe
                    </label>
                    <input
                        id="new_password_confirm"
                        type="password"
                        name="new_password_confirm"
                        minlength="8"
                        autocomplete="new-password"
                        required
                    >
                </div>

                <button type="submit" class="auth-submit">
                    Changer le mot de passe
                </button>
            </form>
        </section>
    </div>
</section>

<?php require __DIR__ . '/../layout/footer.php'; ?>
