<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->e($title ?? 'INSIGHTPRO') ?></title>
    <?= $this->section('styles') ?>
    <style>
        :root {
            --bg: #06152b;
            --cyan: #00d5f5;
            --red: #f20d1c;
            --card: #f7fafc;
            --muted: #9fb3c8;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            font: 16px/1.5 system-ui, "Segoe UI", Arial, sans-serif;
            background: var(--bg);
            color: #e8f0f8;
            display: grid;
            place-items: center;
            padding: 24px;
        }
        .card {
            width: min(520px, 100%);
            background: var(--card);
            color: #0d1b2a;
            border-radius: 14px;
            padding: 28px 26px;
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.35);
        }
        .eyebrow {
            font-size: 11px;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--red);
            font-weight: 700;
        }
        h1 {
            margin: 8px 0 12px;
            font-size: 1.45rem;
            line-height: 1.25;
        }
        p { margin: 0 0 12px; color: #41566d; }
        .badge {
            display: inline-block;
            margin-top: 8px;
            padding: 6px 10px;
            border-radius: 8px;
            background: rgba(0, 213, 245, 0.12);
            color: #027a94;
            font-size: 13px;
            font-weight: 600;
        }
        a {
            color: #027a94;
            text-decoration: none;
            font-weight: 600;
        }
        a:hover { text-decoration: underline; }
        footer {
            margin-top: 18px;
            font-size: 12px;
            color: var(--muted);
            text-align: center;
        }
        @media (max-width: 400px) {
            body { padding: 14px 12px; align-items: start; }
            .card { padding: 22px 18px; border-radius: 12px; }
            h1 { font-size: 1.28rem; }
        }
    </style>
</head>
<body>
<?= $this->section('main') ?>
<footer>insightsales.pro</footer>
</body>
</html>