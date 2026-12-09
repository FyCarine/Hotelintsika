<?php
/**
 * Layout principal.
 * Variables attendues :
 *   - $title   (string|null)
 *   - $content (string)  HTML de la vue enfant (obligatoire)
 */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Hotelintsika') ?></title>
    <link rel="stylesheet" href="<?= htmlspecialchars($base_url ?? '/') ?>assets/css/style.css">
    <style>
        :root {
            --bg: #0f1419;
            --panel: #1a2332;
            --text: #e7ecf3;
            --muted: #8b9bb4;
            --accent: #3d8bfd;
            --border: #2a3548;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.5;
            min-height: 100vh;
        }
        a { color: var(--accent); text-decoration: none; }
        a:hover { text-decoration: underline; }
        header {
            border-bottom: 1px solid var(--border);
            padding: 1rem 1.5rem;
            display: flex;
            gap: 1.5rem;
            align-items: center;
            background: var(--panel);
        }
        header .brand { font-weight: 700; letter-spacing: 0.02em; }
        header nav { display: flex; gap: 1rem; font-size: 0.95rem; }
        main { max-width: 1100px; margin: 2rem auto; padding: 0 1.5rem; }
        .card {
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 1rem;
        }
        h1 { margin-top: 0; font-size: 1.75rem; }
        .muted { color: var(--muted); font-size: 0.9rem; }
        code {
            background: #0b1018;
            padding: 0.15rem 0.4rem;
            border-radius: 4px;
            font-size: 0.9em;
        }

        /* Table (clients) */
        table { width: 100%; border-collapse: collapse; text-align: left; }
        thead th {
            padding: 12px;
            border-bottom: 2px solid var(--border);
            font-size: 0.85rem;
            text-transform: uppercase;
            color: var(--muted);
        }
        tbody td { padding: 12px; border-bottom: 1px solid var(--border); }
        tbody tr:hover { background: #232c36; }

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 15px;
            margin-top: 25px;
            font-size: 0.9rem;
            color: var(--muted);
        }
        .pagination a {
            padding: 6px 12px;
            border: 1px solid var(--border);
            border-radius: 6px;
            background: #232c36;
        }
        .pagination a:hover { background: var(--border); text-decoration: none; }

        /* Formulaires */
        form label {
            display: block;
            margin: 14px 0 6px;
            font-size: 0.9rem;
            color: var(--muted);
        }
        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="number"],
        input[type="tel"],
        select,
        textarea {
            width: 100%;
            padding: 10px 12px;
            background: #232c36;
            border: 1px solid var(--border);
            border-radius: 6px;
            color: var(--text);
            font-family: inherit;
            font-size: 15px;
        }
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(61, 139, 253, 0.2);
        }

        /* Boutons */
        button, .btn {
            display: inline-block;
            margin-top: 16px;
            padding: 10px 18px;
            background: var(--accent);
            color: #0b0f14;
            border: none;
            border-radius: 6px;
            font-family: inherit;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
        }
        button:hover, .btn:hover { background: #2a7be6; text-decoration: none; color: #0b0f14; }

        /* Flash */
        .flash {
            padding: 10px 14px;
            border-radius: 6px;
            margin-bottom: 16px;
            border: 1px solid transparent;
        }
        .flash.success {
            background: rgba(46, 160, 67, 0.15);
            border-color: #2ea043;
            color: #7ee787;
        }
        .flash.error {
            background: rgba(248, 81, 73, 0.15);
            border-color: #f85149;
            color: #ffa198;
        }

        /* Erreurs */
        ul.errors { list-style: none; padding: 0; margin: 0 0 16px; }
        ul.errors li {
            padding: 8px 12px;
            background: rgba(248, 81, 73, 0.15);
            border-left: 3px solid #f85149;
            border-radius: 6px;
            margin-bottom: 6px;
            color: #ffa198;
            font-size: 0.9rem;
        }

        hr { border: none; border-top: 1px solid var(--border); margin: 28px 0; }
    </style>
</head>
<body>
    <header>
        <div class="brand">Hotelintsika</div>
        <nav>
            <a href="<?= htmlspecialchars($base_url ?? '/') ?>">Accueil</a>
            <?php if (!empty($_SESSION['user'])): ?>
                <a href="<?= htmlspecialchars($base_url ?? '/') ?>customers">Clients</a>
                <a href="<?= htmlspecialchars($base_url ?? '/') ?>profile">Profil</a>
                <form method="post" action="<?= htmlspecialchars($base_url ?? '/') ?>logout" style="display:inline">
                    <button type="submit" class="btn" style="margin:0;padding:6px 12px;font-size:0.9rem">Déconnexion</button>
                </form>
            <?php else: ?>
                <a href="<?= htmlspecialchars($base_url ?? '/') ?>login">Connexion</a>
                <a href="<?= htmlspecialchars($base_url ?? '/') ?>register">Inscription</a>
            <?php endif; ?>
        </nav>
    </header>
    <main>
        <?= $content ?? '' ?>
    </main>
</body>
</html>