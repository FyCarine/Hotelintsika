<?php require __DIR__ . '/../layout/header.php'; ?>

<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title><?= htmlspecialchars($title ?? 'Mon profil') ?></title></head>
<body>
<h1>Mon profil</h1>

<?php if (!empty($flash_success)): ?><div class="flash success"><?= htmlspecialchars($flash_success) ?></div><?php endif; ?>
<?php if (!empty($flash_error)): ?><div class="flash error"><?= htmlspecialchars($flash_error) ?></div><?php endif; ?>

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