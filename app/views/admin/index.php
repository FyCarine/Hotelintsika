<?php
$title = $title ?? 'Administration';
require __DIR__ . '/../layout/header.php';
?>

<div class="card">
    <h1>Administration</h1>
    <p class="muted">Gestion des comptes utilisateurs.</p>

    <?php if (empty($users)): ?>
        <p>Aucun utilisateur.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Rôle</th>
                    <th>Statut</th>
                    <th>Créé le</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td><?= (int) $u['id'] ?></td>
                        <td><?= htmlspecialchars($u['name']) ?></td>
                        <td><?= htmlspecialchars($u['email']) ?></td>
                        <td><strong><?= htmlspecialchars($u['role_name']) ?></strong></td>
                        <td>
                            <?php if ((int) $u['is_active'] === 1): ?>
                                <span style="color:#7ee787">Actif</span>
                            <?php else: ?>
                                <span style="color:#ffa198">Inactif</span>
                            <?php endif; ?>
                        </td>
                        <td class="muted"><?= htmlspecialchars($u['created_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>