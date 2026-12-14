<?php $title = $title ?? 'Nouveau mot de passe'; require __DIR__ . '/../layout/header.php'; ?>
<div class="card">
    <h1>Nouveau mot de passe</h1>
    <?php if (!empty($errors)): ?><ul class="errors"><?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul><?php endif; ?>
    <form method="post" action="/reset-password">
        <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
        <label>Nouveau mot de passe <input type="password" name="password" required minlength="8"></label>
        <label>Confirmer <input type="password" name="password_confirm" required minlength="8"></label>
        <button type="submit">Changer le mot de passe</button>
    </form>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>