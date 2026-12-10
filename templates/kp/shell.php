<?php
$kpCssPath = dirname(__DIR__, 2) . '/public/assets/kp.css';
$kpJsPath = dirname(__DIR__, 2) . '/public/assets/kp.js';
$kpCardJsPath = dirname(__DIR__, 2) . '/public/assets/kp-card.js';
$accountBarCssPath = dirname(__DIR__, 2) . '/public/assets/account-bar.css';
$kpCssVer = is_readable($kpCssPath) ? (string) filemtime($kpCssPath) : '1';
$kpJsVer = is_readable($kpJsPath) ? (string) filemtime($kpJsPath) : '1';
$kpCardJsVer = is_readable($kpCardJsPath) ? (string) filemtime($kpCardJsPath) : '1';
$accountBarCssVer = is_readable($accountBarCssPath) ? (string) filemtime($accountBarCssPath) : '1';
$loggedIn = !empty($logged_in);
$user = $user ?? null;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->e($title ?? 'Конструктор КП — INSIGHTPRO × КВАНТ') ?></title>
    <link rel="stylesheet" href="/assets/account-bar.css?v=<?= $this->e($accountBarCssVer) ?>">
    <link rel="stylesheet" href="/assets/kp.css?v=<?= $this->e($kpCssVer) ?>">
</head>
<body class="kp-page">
<?php $this->insert('partials/account-bar', [
    'user' => $user,
    'login_next' => '/kp',
]) ?>

<?php $this->insert('kp/body.partial', ['logged_in' => $loggedIn]) ?>

<script>
window.__KP__ = {
    csrfToken: <?= json_encode($csrf_token, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_QUOT) ?>,
    loggedIn: <?= $loggedIn ? 'true' : 'false' ?>
};
</script>
<script src="/assets/kp.js?v=<?= $this->e($kpJsVer) ?>" defer></script>
<script src="/assets/kp-card.js?v=<?= $this->e($kpCardJsVer) ?>" defer></script>
</body>
</html>