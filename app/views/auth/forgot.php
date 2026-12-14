<?php $title = $title ?? 'Mot de passe oublié'; require __DIR__ . '/../layout/header.php'; ?>
<div class="card">
    <h1>Mot de passe oublié</h1>
    <?php if (!empty($flash_success)): ?><div class="flash success"><?= htmlspecialchars($flash_success) ?></div><?php endif; ?>
    <?php if (!empty($errors)): ?><ul class="errors"><?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul><?php endif; ?>
    <form method="post" action="/forgot-password">
        <label>Email <input type="email" name="email" required></label>
        <button type="submit">Envoyer le lien</button>
    </form>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>