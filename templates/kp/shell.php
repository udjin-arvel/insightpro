<?php
$kpCssPath = dirname(__DIR__, 2) . '/public/assets/kp.css';
$kpJsPath = dirname(__DIR__, 2) . '/public/assets/kp.js';
$kpCardJsPath = dirname(__DIR__, 2) . '/public/assets/kp-card.js';
$kpCssVer = is_readable($kpCssPath) ? (string) filemtime($kpCssPath) : '1';
$kpJsVer = is_readable($kpJsPath) ? (string) filemtime($kpJsPath) : '1';
$kpCardJsVer = is_readable($kpCardJsPath) ? (string) filemtime($kpCardJsPath) : '1';
$loggedIn = !empty($logged_in);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->e($title ?? 'Конструктор КП — INSIGHTPRO × КВАНТ') ?></title>
    <link rel="stylesheet" href="/assets/kp.css?v=<?= $this->e($kpCssVer) ?>">
</head>
<body class="kp-page">
<nav class="kp-toolbar" aria-label="Аккаунт">
    <?php if ($loggedIn): ?>
        <span><?= $this->e($user['email'] ?? $user['phone'] ?? 'Пользователь') ?></span>
        <a href="/education">Курс</a>
        <a href="/navigator">Навигатор</a>
        <a href="/perepiska">Переписка</a>
        <?php if (($user['role'] ?? '') === 'admin'): ?>
            <a href="/admin">Админка</a>
        <?php endif; ?>
        <form method="post" action="/logout">
            <?= $this->csrf_field() ?>
            <button type="submit">Выйти</button>
        </form>
    <?php else: ?>
        <a href="/login?next=/kp">Войти</a>
        <a href="/register?next=/kp">Регистрация</a>
    <?php endif; ?>
</nav>

<?php $this->insert('kp/body.partial', ['logged_in' => $loggedIn]) ?>

<script>
window.__KP__ = {
    csrfToken: <?= json_encode($csrf_token, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
    loggedIn: <?= $loggedIn ? 'true' : 'false' ?>
};
</script>
<script src="/assets/kp.js?v=<?= $this->e($kpJsVer) ?>" defer></script>
<script src="/assets/kp-card.js?v=<?= $this->e($kpCardJsVer) ?>" defer></script>
</body>
</html>