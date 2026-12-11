<?php
$title = $title ?? 'Nouvelle commande';
require __DIR__ . '/../layout/header.php';
?>

<div class="card">
    <h1>Nouvelle commande</h1>

    <?php if (!empty($errors)): ?>
        <ul class="errors">
            <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" action="<?= htmlspecialchars($base_url ?? '/') ?>orders">
        <label>Client
            <select name="customer_id" required>
                <option value="">— Choisir —</option>
                <?php foreach ($customers as $c): ?>
                    <option value="<?= (int) $c['id'] ?>">
                        <?= htmlspecialchars($c['first_name'] . ' ' . $c['last_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <label>Type
            <select name="order_type" required>
                <option value="sur_place">Sur place</option>
                <option value="a_emporter">À emporter</option>
            </select>
        </label>

        <h2>Produits</h2>
        <div id="lines">
            <div class="line">
                <label>Produit
                    <select name="product_id[]">
                        <option value="">—</option>
                        <?php foreach ($products as $p): ?>
                            <option value="<?= (int) $p['id'] ?>">
                                <?= htmlspecialchars($p['name']) ?> (<?= number_format((int) $p['price'], 0, ',', ' ') ?> Ar)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>Quantité
                    <input type="number" name="quantity[]" value="1" min="1">
                </label>
            </div>
        </div>

        <p><button type="button" onclick="addLine()">+ Ajouter une ligne</button></p>

        <label>Remise (Ar)
            <input type="number" name="discount" value="0" min="0">
        </label>

        <button type="submit">Créer la commande</button>
    </form>
</div>

<script>
function addLine() {
    const div = document.getElementById('lines');
    const first = div.querySelector('.line');
    const clone = first.cloneNode(true);
    clone.querySelectorAll('input, select').forEach(el => {
        if (el.tagName === 'INPUT') el.value = 1;
        if (el.tagName === 'SELECT') el.value = '';
    });
    div.appendChild(clone);
}
</script>

<?php require __DIR__ . '/../layout/footer.php'; ?>