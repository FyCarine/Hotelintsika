<?php require __DIR__ . '/../layout/header.php'; ?>

<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title><?= htmlspecialchars($title ?? 'Mon profil') ?></title></head>
<body>
<h1>Mon profil</h1>

<?php if (!empty($flash_success)): ?><div class="flash success"><?= htmlspecialchars($flash_success) ?></div><?php endif; ?>
<?php if (!empty($flash_error)): ?><div class="flash error"><?= htmlspecialchars($flash_error) ?></div><?php endif; ?>

<h2>Informations</h2>

    <p>
        <strong>Email :</strong> <?= htmlspecialchars($user['email']) ?>
        <?php if (!empty($user['email_verified_at'])): ?>
            <span style="color: #7ee787;">✅ vérifié</span>
        <?php else: ?>
            <span style="color: #ffa198;">❌ non vérifié</span>
            <form method="post" action="<?= htmlspecialchars($base_url ?? '/') ?>resend-verification" style="display: inline; margin: 0;">
                <button type="submit" style="margin: 0; padding: 4px 10px; font-size: 0.8rem;">Renvoyer le lien</button>
            </form>
        <?php endif; ?>
    </p>

    <form method="post" action="/profile">
    <label>Nom <input type="text" name="name" value="<?= htmlspecialchars($user['name'] ?? '') ?>" required></label>
    <label>Email <input type="email" name="email" value="<?= htmlspecialchars($user['email'] ?? '') ?>" required></label>
    <button type="submit">Enregistrer</button>
</form>

<hr>

<form method="post" action="/profile/password">
    <label>Mot de passe actuel <input type="password" name="current_password" required></label>
    <label>Nouveau (8+) <input type="password" name="new_password" required minlength="8"></label>
    <label>Confirmer <input type="password" name="new_password_confirm" required minlength="8"></label>
    <button type="submit">Changer le mot de passe</button>
</form>
</body>
</html>
<?php require __DIR__ . '/../layout/footer.php'; ?>