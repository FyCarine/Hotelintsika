
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $escape($pageTitle) ?> | Hotelintsika</title>

    <style nonce="<?= $escape($csp_nonce) ?>">
        :root {
            --bg: #0f1419;
            --panel: #1a2332;
            --text: #e7ecf3;
            --muted: #8b9bb4;
            --accent: #3d8bfd;
            --border: #2a3548;
            --danger: #e05252;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: system-ui, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.5;
            min-height: 100vh;
        }

        a {
            color: var(--accent);
            text-decoration: none;
        }

        a:hover { text-decoration: underline; }

        header {
            border-bottom: 1px solid var(--border);
            padding: 1rem 1.5rem;
            display: flex;
            gap: 1.5rem;
            align-items: center;
            background: var(--panel);
        }

        header nav {
            display: flex;
            gap: 1rem;
        }

        main {
            max-width: 850px;
            margin: 2rem auto;
            padding: 0 1.5rem;
        }

        .card {
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 1rem;
        }

        h1 { margin-top: 0; }

        input {
            width: 100%;
            max-width: 450px;
            padding: 0.65rem;
            margin-top: 0.3rem;
            border: 1px solid var(--border);
            border-radius: 5px;
        }

        button {
            padding: 0.65rem 1rem;
            border: 0;
            border-radius: 5px;
            background: var(--accent);
            color: white;
            cursor: pointer;
        }

        .danger { color: var(--danger); }
        .error { color: #ff7777; }
        .muted { color: var(--muted); }

        .actions {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            margin-top: 1.5rem;
        }
    </style>
</head>

<body>
    <header>
        <strong>Hotelintsika</strong>

        <nav>
            <a href="<?= $escape($base_url) ?>">Accueil</a>
            <a href="<?= $escape($base_url) ?>customers">Clients</a>
        </nav>
    </header>

    <main>
        <?= $content ?>
    </main>
</body>
</html>
