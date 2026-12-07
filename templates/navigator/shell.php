<?php
$navCssPath = dirname(__DIR__, 2) . '/public/assets/navigator.css';
$navJsPath = dirname(__DIR__, 2) . '/public/assets/navigator.js';
$navCardJsPath = dirname(__DIR__, 2) . '/public/assets/navigator-card.js';
$navCssVer = is_readable($navCssPath) ? (string) filemtime($navCssPath) : '1';
$navJsVer = is_readable($navJsPath) ? (string) filemtime($navJsPath) : '1';
$navCardJsVer = is_readable($navCardJsPath) ? (string) filemtime($navCardJsPath) : '1';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->e($title ?? 'Навигатор переговоров — INSIGHTPRO × КВАНТ') ?></title>
    <link rel="stylesheet" href="/assets/navigator.css?v=<?= $this->e($navCssVer) ?>">
    <style>
        .course-account {
            max-width: 1450px;
            margin: 0 auto;
            min-height: 50px;
            padding: 10px 18px 4px;
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            align-items: center;
            color: #9fb3c8;
            font-size: 13px;
            font-family: Arial, sans-serif;
        }
        .course-account a { color: #5ce8ff; text-decoration: none; font-weight: 600; }
        .course-account form { margin: 0; display: inline; }
        .course-account button {
            border: 1px solid rgba(0,213,245,.35);
            background: transparent;
            color: #dffaff;
            border-radius: 8px;
            padding: 6px 10px;
            cursor: pointer;
            font: inherit;
        }
        @media (max-width: 400px) {
            .course-account {
                flex-wrap: wrap;
                justify-content: center;
                padding: 0 10px;
                font-size: 12px;
                text-align: center;
            }
        }
    </style>
</head>
<body class="navigator-page">
<div class="course-account">
    <?php if (!empty($user)): ?>
        <span><?= $this->e($user['email'] ?? $user['phone'] ?? 'Студент') ?></span>
        <a href="/education">Курс</a>
        <a href="/kp">Конструктор КП</a>
        <a href="/perepiska">Переписка</a>
        <?php if (($user['role'] ?? '') === 'admin'): ?>
            <a href="/admin">Админка</a>
        <?php endif; ?>
        <form method="post" action="/logout">
            <?= $this->csrf_field() ?>
            <button type="submit">Выйти</button>
        </form>
    <?php else: ?>
        <a href="/login?next=/navigator">Войти</a>
        <a href="/kp">Конструктор КП</a>
        <a href="/perepiska">Переписка</a>
    <?php endif; ?>
</div>

<?php $this->insert('navigator/body.partial') ?>

<script>
window.__NAVIGATOR__ = { csrfToken: <?= json_encode($csrf_token, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?> };
</script>
<script src="/assets/navigator.js?v=<?= $this->e($navJsVer) ?>" defer></script>
<script src="/assets/navigator-card.js?v=<?= $this->e($navCardJsVer) ?>" defer></script>
</body>
</html>