<?php require __DIR__ . '/../layout/header.php'; ?>

<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title><?= htmlspecialchars($title ?? 'Inscription') ?></title></head>
<body>
<h1>Inscription</h1>

<?php if (!empty($flash_error)): ?><div class="flash error"><?= htmlspecialchars($flash_error) ?></div><?php endif; ?>
<?php if (!empty($flash_success)): ?><div class="flash success"><?= htmlspecialchars($flash_success) ?></div><?php endif; ?>

<?php if (!empty($errors)): ?>
    <ul class="errors">
        <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post" action="/register">
    <label>Nom <input type="text" name="name" value="<?= htmlspecialchars($name ?? '') ?>" required></label>
    <label>Email <input type="email" name="email" value="<?= htmlspecialchars($email ?? '') ?>" required></label>
    <label>Mot de passe (8+) <input type="password" name="password" required minlength="8"></label>
    <label>Confirmer <input type="password" name="password_confirm" required minlength="8"></label>
    <button type="submit">S'inscrire</button>
</form>

<p><a href="/login">Déjà un compte ?</a></p>
</body>
</html>

<?php require __DIR__ . '/../layout/footer.php'; ?>