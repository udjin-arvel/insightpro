<?php
$accountBarCssPath = dirname(__DIR__) . '/public/assets/account-bar.css';
$accountBarCssVer = is_readable($accountBarCssPath) ? (string) filemtime($accountBarCssPath) : '1';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->e($title ?? 'INSIGHTPRO') ?></title>
    <link rel="stylesheet" href="/assets/account-bar.css?v=<?= $this->e($accountBarCssVer) ?>">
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
        body.app-with-account {
            margin: 0;
            min-height: 100vh;
            font: 16px/1.5 system-ui, "Segoe UI", Arial, sans-serif;
            background: var(--bg);
            color: #e8f0f8;
            display: flex;
            flex-direction: column;
            padding: 0;
        }
        .app-account-main {
            flex: 1;
            display: grid;
            place-items: start center;
            width: 100%;
            padding: 24px;
        }
        body.app-with-account:has(.admin-panel) .app-account-main {
            padding-top: 32px;
            padding-bottom: 32px;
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
        .app-account-main a {
            color: #027a94;
            text-decoration: none;
            font-weight: 600;
        }
        .app-account-main a:hover { text-decoration: underline; }
        .app-account-footer {
            padding: 12px 24px 18px;
            font-size: 12px;
            color: var(--muted);
            text-align: center;
        }
        @media (max-width: 400px) {
            .app-account-main { padding: 14px 12px; }
            .card { padding: 22px 18px; border-radius: 12px; }
            h1 { font-size: 1.28rem; }
        }
    </style>
</head>
<body class="app-with-account">
<?php $this->insert('partials/account-bar', [
    'user' => $user ?? null,
    'login_next' => $login_next ?? '/education',
]) ?>
<div class="app-account-main">
<?= $this->section('main') ?>
</div>
<footer class="app-account-footer">insightsales.pro</footer>
</body>
</html>