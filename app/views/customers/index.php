
<?php $pageTitle = 'Liste des clients'; ?>

<div class="customers-page">

    <div class="page-heading">
        <div>
            <span class="eyebrow">GESTION COMMERCIALE</span>
            <h1>Mes clients</h1>
            <p>Gérez et consultez votre clientèle.</p>
        </div>

        <a href="<?= $escape($base_url) ?>customers/create"
           class="btn-primary">
            <span>+</span>
            Ajouter un client
        </a>
    </div>

    <div class="customers-summary">
        <div class="summary-icon">♙</div>
        <div>
            <span>Total des clients</span>
            <strong><?= $escape($totalCustomers) ?></strong>
        </div>
    </div>

    <section class="customers-section">

        <div class="section-heading">
            <div>
                <h2>Liste des clients</h2>
                <p>Retrouvez les informations de vos clients.</p>
            </div>
        </div>

        <?php if (empty($customers)): ?>

            <div class="empty-state">
                <h3>Aucun client enregistré</h3>
                <p>Commencez par ajouter votre premier client.</p>
            </div>

        <?php else: ?>

            <div class="customers-grid">

                <?php foreach ($customers as $customer): ?>

                    <article class="customer-card">

                        <div class="customer-avatar">
                            <?= $escape(strtoupper(substr($customer['first_name'], 0, 1))) ?>
                        </div>

                        <div class="customer-info">
                            <h3>
                                <?= $escape($customer['first_name']) ?>
                                <?= $escape($customer['last_name']) ?>
                            </h3>

                            <p>
                                <?= $escape($customer['email'] ?: 'Email non renseigné') ?>
                            </p>

                            <p>
                                <?= $escape($customer['phone'] ?: 'Téléphone non renseigné') ?>
                            </p>
                        </div>

                        <a class="btn-secondary"
                           href="<?= $escape($base_url) ?>customers/<?= $escape($customer['id']) ?>">
                            Voir le profil →
                        </a>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

        <div class="pagination">

            <?php if ($currentPage > 1): ?>
                <a href="?page=<?= $currentPage - 1 ?>" class="btn-page">
                    ← Précédent
                </a>
            <?php endif; ?>

            <span>
                Page <?= $escape($currentPage) ?>
                / <?= $escape($totalPages) ?>
            </span>

            <?php if ($currentPage < $totalPages): ?>
                <a href="?page=<?= $currentPage + 1 ?>" class="btn-page">
                    Suivant →
                </a>
            <?php endif; ?>

        </div>

    </section>

</div>
