<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->e($title ?? 'INSIGHTPRO') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Golos+Text:wght@400;500;600;700&family=Montserrat:wght@600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #eef1f6;
            --surface: #ffffff;
            --foreground: #0d1b2a;
            --muted: #5d6f84;
            --border: #d8e0ea;
            --electric: #00bfe7;
            --brand-red: #f20d1c;
            --brand-red-hover: #d90b19;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            font: 16px/1.5 "Golos Text", system-ui, "Segoe UI", Arial, sans-serif;
            background: var(--bg);
            color: var(--foreground);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
        }
        .auth-shell {
            width: min(640px, 100%);
        }
        .auth-brand {
            margin-bottom: 16px;
            text-align: center;
        }
        .auth-brand a {
            font-family: Montserrat, system-ui, sans-serif;
            font-weight: 800;
            font-size: 1.35rem;
            letter-spacing: 0.04em;
            text-decoration: none;
        }
        .auth-brand .dark { color: #06152b; }
        .auth-brand .red { color: var(--brand-red); }
        .card {
            width: 100%;
            background: var(--surface);
            color: var(--foreground);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 28px 26px;
            box-shadow: 0 1px 2px rgba(6, 21, 43, 0.06);
        }
        .eyebrow {
            font-size: 11px;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--brand-red);
            font-weight: 700;
        }
        h1 {
            margin: 8px 0 12px;
            font-family: Montserrat, system-ui, sans-serif;
            font-size: 1.55rem;
            line-height: 1.25;
            font-weight: 800;
        }
        p.lead { margin: 0 0 12px; color: var(--muted); font-size: 15px; }
        a {
            color: var(--electric);
            text-decoration: none;
            font-weight: 600;
        }
        a:hover { text-decoration: underline; }
        footer.site-foot {
            margin-top: 20px;
            font-size: 12px;
            color: var(--muted);
            text-align: center;
        }
        footer.site-foot a { font-weight: 500; }
        @media (max-width: 400px) {
            body { padding: 14px 12px; justify-content: flex-start; padding-top: 28px; }
            .card { padding: 22px 18px; border-radius: 14px; }
            h1 { font-size: 1.32rem; }
        }
    </style>
</head>
<body>
<div class="auth-shell">
    <div class="auth-brand">
        <a href="/"><span class="dark">ИНСАЙТ</span><span class="red">ПРО</span></a>
    </div>
    <?= $this->section('main') ?>
</div>
<footer class="site-foot">
    <a href="/">Главная</a>
    · insightsales.pro
</footer>
</body>
</html>