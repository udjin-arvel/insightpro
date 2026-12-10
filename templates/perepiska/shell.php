<?php
$perepiskaCssPath = dirname(__DIR__, 2) . '/public/assets/perepiska.css';
$perepiskaJsPath = dirname(__DIR__, 2) . '/public/assets/perepiska.js';
$perepiskaCardJsPath = dirname(__DIR__, 2) . '/public/assets/perepiska-card.js';
$accountBarCssPath = dirname(__DIR__, 2) . '/public/assets/account-bar.css';
$perepiskaCssVer = is_readable($perepiskaCssPath) ? (string) filemtime($perepiskaCssPath) : '1';
$perepiskaJsVer = is_readable($perepiskaJsPath) ? (string) filemtime($perepiskaJsPath) : '1';
$perepiskaCardJsVer = is_readable($perepiskaCardJsPath) ? (string) filemtime($perepiskaCardJsPath) : '1';
$accountBarCssVer = is_readable($accountBarCssPath) ? (string) filemtime($accountBarCssPath) : '1';
$loggedIn = !empty($logged_in);
$user = $user ?? null;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->e($title ?? 'КВАНТ — переписка, подогрев и запись на презентацию') ?></title>
    <link rel="stylesheet" href="/assets/account-bar.css?v=<?= $this->e($accountBarCssVer) ?>">
    <link rel="stylesheet" href="/assets/perepiska.css?v=<?= $this->e($perepiskaCssVer) ?>">
    <?php
    $sidebarChromePath = dirname(__DIR__, 2) . '/public/assets/sidebar-chrome.css';
    $sidebarChromeVer = is_readable($sidebarChromePath) ? (string) filemtime($sidebarChromePath) : '1';
    ?>
    <link rel="stylesheet" href="/assets/sidebar-chrome.css?v=<?= $this->e($sidebarChromeVer) ?>">
</head>
<body class="perepiska-page">
<?php $this->insert('partials/account-bar', [
    'user' => $user,
    'login_next' => '/perepiska',
]) ?>

<?php $this->insert('perepiska/body.partial', ['logged_in' => $loggedIn]) ?>

<script>
window.__PEREPISKA__ = {
    csrfToken: <?= json_encode($csrf_token, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_QUOT) ?>,
    loggedIn: <?= $loggedIn ? 'true' : 'false' ?>
};
</script>
<script src="/assets/perepiska.js?v=<?= $this->e($perepiskaJsVer) ?>" defer></script>
<script src="/assets/perepiska-card.js?v=<?= $this->e($perepiskaCardJsVer) ?>" defer></script>
</body>
</html>