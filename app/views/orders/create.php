<?php
$title = $title ?? 'Nouvelle commande';

$customers = $customers ?? [];
$products = $products ?? [];
$errors = $errors ?? [];

$base = rtrim($base_url ?? '/', '/') . '/';

$escape = static function ($value): string {
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
};
?>

<section class="order-page">

    <div class="order-page-heading">
        <div>
            <span class="order-eyebrow">GESTION DES COMMANDES</span>
            <h1>Nouvelle commande.</h1>
            <p>Enregistrez une commande et ajoutez les produits souhaités.</p>
        </div>

        <a href="<?= $escape($base) ?>orders" class="order-secondary-button">
            ← Retour aux commandes
        </a>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="order-alert">
            <strong>Veuillez vérifier les informations suivantes :</strong>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= $escape($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="<?= $escape($base) ?>orders" id="orderForm">

        <div class="order-layout">

            <div class="order-main-column">

                <!-- Informations générales -->

                <section class="order-panel">

                    <div class="order-panel-heading">
                        <div>
                            <span class="order-step">01</span>
                            <h2>Informations générales</h2>
                            <p>Choisissez le client et le type de commande.</p>
                        </div>
                    </div>

                    <div class="order-form-grid">

                        <div class="order-field">
                            <label for="customer_id">Client <span>*</span></label>

                            <select name="customer_id" id="customer_id" required>
                                <option value="">Sélectionner un client</option>

                                <?php foreach ($customers as $customer): ?>
                                    <option value="<?= (int) $customer['id'] ?>">
                                        <?= $escape($customer['first_name'] . ' ' . $customer['last_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="order-field">
                            <label for="order_type">Type de commande <span>*</span></label>

                            <select name="order_type" id="order_type" required>
                                <option value="sur_place">Sur place</option>
                                <option value="a_emporter">À emporter</option>
                            </select>
                        </div>

                    </div>

                </section>

                <!-- Produits -->

                <section class="order-panel">

                    <div class="order-panel-heading order-products-heading">
                        <div>
                            <span class="order-step">02</span>
                            <h2>Produits commandés</h2>
                            <p>Ajoutez un ou plusieurs produits à la commande.</p>
                        </div>

                        <button
                            type="button"
                            class="order-add-button"
                            id="addLineButton"
                        >
                            + Ajouter un produit
                        </button>
                    </div>

                    <div id="orderLines" class="order-lines">

                        <div class="order-line">

                            <div class="order-line-number">01</div>

                            <div class="order-line-fields">

                                <div class="order-field order-product-field">
                                    <label>Produit <span>*</span></label>

                                    <select name="product_id[]" class="order-product-select" required>
                                        <option value="">Choisir un produit</option>

                                        <?php foreach ($products as $product): ?>
                                            <?php if ((int) ($product['is_available'] ?? 1) === 1): ?>
                                                <option
                                                    value="<?= (int) $product['id'] ?>"
                                                    data-price="<?= (int) $product['price'] ?>"
                                                >
                                                    <?= $escape($product['name']) ?>
                                                    — <?= number_format((int) $product['price'], 0, ',', ' ') ?> Ar
                                                </option>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="order-field order-quantity-field">
                                    <label>Quantité <span>*</span></label>
                                    <input
                                        type="number"
                                        name="quantity[]"
                                        class="order-quantity"
                                        value="1"
                                        min="1"
                                        step="1"
                                        required
                                    >
                                </div>

                                <div class="order-line-price">
                                    <span>Sous-total</span>
                                    <strong class="order-line-subtotal">0 Ar</strong>
                                </div>

                            </div>

                            <button
                                type="button"
                                class="order-remove-button"
                                title="Supprimer cette ligne"
                                aria-label="Supprimer cette ligne"
                                disabled
                            >×</button>

                        </div>

                    </div>

                    <p class="order-lines-hint">
                        Vous pouvez ajouter plusieurs produits à la même commande.
                    </p>

                </section>

                <!-- Remise -->

                <section class="order-panel">

                    <div class="order-panel-heading">
                        <div>
                            <span class="order-step">03</span>
                            <h2>Remise</h2>
                            <p>Appliquez une réduction si nécessaire.</p>
                        </div>
                    </div>

                    <div class="order-field order-discount-field">
                        <label for="discount">Montant de la remise (Ar)</label>

                        <input
                            type="number"
                            name="discount"
                            id="discount"
                            value="0"
                            min="0"
                            step="1"
                        >

                        <small>La remise sera déduite du montant total de la commande.</small>
                    </div>

                </section>

            </div>

            <!-- Récapitulatif -->

            <aside class="order-summary">

                <div class="order-summary-heading">
                    <span class="order-eyebrow">RÉCAPITULATIF</span>
                    <h2>Votre commande</h2>
                </div>

                <div class="order-summary-row">
                    <span>Nombre de produits</span>
                    <strong id="summaryQuantity">0</strong>
                </div>

                <div class="order-summary-row">
                    <span>Sous-total</span>
                    <strong id="summarySubtotal">0 Ar</strong>
                </div>

                <div class="order-summary-row order-summary-discount">
                    <span>Remise</span>
                    <strong id="summaryDiscount">− 0 Ar</strong>
                </div>

                <div class="order-summary-total">
                    <span>Total à payer</span>
                    <strong id="summaryTotal">0 Ar</strong>
                </div>

                <button type="submit" class="order-submit-button">
                    Créer la commande <span>→</span>
                </button>

                <a href="<?= $escape($base) ?>orders" class="order-cancel-link">
                    Annuler
                </a>

                <p class="order-summary-note">
                    Vérifiez les informations avant de confirmer la commande.
                </p>

            </aside>

        </div>

    </form>

</section>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const linesContainer = document.getElementById('orderLines');
    const addButton = document.getElementById('addLineButton');
    const discountInput = document.getElementById('discount');

    const money = function (value) {
        return new Intl.NumberFormat('fr-FR').format(value) + ' Ar';
    };

    function updateLineNumbers() {
        const lines = linesContainer.querySelectorAll('.order-line');

        lines.forEach(function (line, index) {
            line.querySelector('.order-line-number').textContent =
                String(index + 1).padStart(2, '0');

            const removeButton = line.querySelector('.order-remove-button');
            removeButton.disabled = lines.length === 1;
        });
    }

    function updateTotals() {
        const lines = linesContainer.querySelectorAll('.order-line');

        let subtotal = 0;
        let quantityTotal = 0;

        lines.forEach(function (line) {

            const productSelect = line.querySelector('.order-product-select');
            const quantityInput = line.querySelector('.order-quantity');

            const selectedOption = productSelect.selectedOptions[0];
            const price = Number(selectedOption?.dataset.price || 0);
            const quantity = Math.max(0, Number(quantityInput.value) || 0);

            const lineTotal = price * quantity;

            subtotal += lineTotal;
            quantityTotal += quantity;

            line.querySelector('.order-line-subtotal').textContent =
                money(lineTotal);
        });

        const discount = Math.max(0, Number(discountInput.value) || 0);
        const total = Math.max(0, subtotal - discount);

        document.getElementById('summaryQuantity').textContent = quantityTotal;
        document.getElementById('summarySubtotal').textContent = money(subtotal);
        document.getElementById('summaryDiscount').textContent =
            '− ' + money(discount);
        document.getElementById('summaryTotal').textContent = money(total);
    }

    function addLine() {
        const firstLine = linesContainer.querySelector('.order-line');
        const newLine = firstLine.cloneNode(true);

        newLine.querySelectorAll('select').forEach(function (select) {
            select.selectedIndex = 0;
        });

        newLine.querySelectorAll('input').forEach(function (input) {
            input.value = 1;
        });

        linesContainer.appendChild(newLine);

        updateLineNumbers();
        updateTotals();
    }

    addButton.addEventListener('click', addLine);

    linesContainer.addEventListener('change', updateTotals);
    linesContainer.addEventListener('input', updateTotals);

    linesContainer.addEventListener('click', function (event) {
        const removeButton = event.target.closest('.order-remove-button');

        if (!removeButton || removeButton.disabled) {
            return;
        }

        removeButton.closest('.order-line').remove();

        updateLineNumbers();
        updateTotals();
    });

    discountInput.addEventListener('input', updateTotals);

    updateLineNumbers();
    updateTotals();

});
</script>
