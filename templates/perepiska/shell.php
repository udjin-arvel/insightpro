<?php
$perepiskaCssPath = dirname(__DIR__, 2) . '/public/assets/perepiska.css';
$perepiskaJsPath = dirname(__DIR__, 2) . '/public/assets/perepiska.js';
$perepiskaCardJsPath = dirname(__DIR__, 2) . '/public/assets/perepiska-card.js';
$perepiskaCssVer = is_readable($perepiskaCssPath) ? (string) filemtime($perepiskaCssPath) : '1';
$perepiskaJsVer = is_readable($perepiskaJsPath) ? (string) filemtime($perepiskaJsPath) : '1';
$perepiskaCardJsVer = is_readable($perepiskaCardJsPath) ? (string) filemtime($perepiskaCardJsPath) : '1';
$loggedIn = !empty($logged_in);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->e($title ?? 'КВАНТ — переписка, подогрев и запись на презентацию') ?></title>
    <link rel="stylesheet" href="/assets/perepiska.css?v=<?= $this->e($perepiskaCssVer) ?>">
</head>
<body class="perepiska-page">
<nav class="perepiska-toolbar" aria-label="Аккаунт">
    <?php if ($loggedIn): ?>
        <span><?= $this->e($user['email'] ?? $user['phone'] ?? 'Пользователь') ?></span>
        <a href="/education">Курс</a>
        <a href="/navigator">Навигатор</a>
        <a href="/kp">Конструктор КП</a>
        <?php if (($user['role'] ?? '') === 'admin'): ?>
            <a href="/admin">Админка</a>
        <?php endif; ?>
        <form method="post" action="/logout">
            <?= $this->csrf_field() ?>
            <button type="submit">Выйти</button>
        </form>
    <?php else: ?>
        <a href="/login?next=/perepiska">Войти</a>
        <a href="/register?next=/perepiska">Регистрация</a>
        <a href="/kp">Конструктор КП</a>
    <?php endif; ?>
</nav>

<?php $this->insert('perepiska/body.partial', ['logged_in' => $loggedIn]) ?>

<script>
window.__PEREPISKA__ = {
    csrfToken: <?= json_encode($csrf_token, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
    loggedIn: <?= $loggedIn ? 'true' : 'false' ?>
};
</script>
<script src="/assets/perepiska.js?v=<?= $this->e($perepiskaJsVer) ?>" defer></script>
<script src="/assets/perepiska-card.js?v=<?= $this->e($perepiskaCardJsVer) ?>" defer></script>
</body>
</html>