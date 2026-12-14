<?php require __DIR__ . '/../layout/header.php'; ?>

<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title><?= htmlspecialchars($title ?? 'Connexion') ?></title></head>
<body>
<div class="card">
    <h1>Connexion</h1>

    <?php if (!empty($flash_error)): ?>
        <div class="flash error"><?= htmlspecialchars($flash_error) ?></div>
    <?php endif; ?>
    <?php if (!empty($flash_success)): ?>
        <div class="flash success"><?= htmlspecialchars($flash_success) ?></div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <ul class="errors">
            <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" action="<?= htmlspecialchars($base_url ?? '/') ?>login">
        <label>Email
            <input type="email" name="email" value="<?= htmlspecialchars($email ?? '') ?>" required>
        </label>
        <label>Mot de passe
            <input type="password" name="password" required>
        </label>
        <button type="submit">Se connecter</button>
    </form>

    <p class="muted mt-24">
        <a href="<?= htmlspecialchars($base_url ?? '/') ?>forgot-password">Mot de passe oublié ?</a>
    </p>

    <p class="muted">
        <a href="<?= htmlspecialchars($base_url ?? '/') ?>register">Créer un compte</a>
    </p>
</div>
</body>
</html>
<?php require __DIR__ . '/../layout/footer.php'; ?>
