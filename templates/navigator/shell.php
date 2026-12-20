<?php
$navCssPath = dirname(__DIR__, 2) . '/public/assets/navigator.css';
$navJsPath = dirname(__DIR__, 2) . '/public/assets/navigator.js';
$navCardJsPath = dirname(__DIR__, 2) . '/public/assets/navigator-card.js';
$accountBarCssPath = dirname(__DIR__, 2) . '/public/assets/account-bar.css';
$navCssVer = is_readable($navCssPath) ? (string) filemtime($navCssPath) : '1';
$navJsVer = is_readable($navJsPath) ? (string) filemtime($navJsPath) : '1';
$navCardJsVer = is_readable($navCardJsPath) ? (string) filemtime($navCardJsPath) : '1';
$accountBarCssVer = is_readable($accountBarCssPath) ? (string) filemtime($accountBarCssPath) : '1';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->e($title ?? 'Справочник переговоров — INSIGHTPRO × КВАНТ') ?></title>
    <link rel="stylesheet" href="/assets/account-bar.css?v=<?= $this->e($accountBarCssVer) ?>">
    <link rel="stylesheet" href="/assets/navigator.css?v=<?= $this->e($navCssVer) ?>">
    <?php
    $sidebarChromePath = dirname(__DIR__, 2) . '/public/assets/sidebar-chrome.css';
    $sidebarChromeVer = is_readable($sidebarChromePath) ? (string) filemtime($sidebarChromePath) : '1';
    ?>
    <link rel="stylesheet" href="/assets/sidebar-chrome.css?v=<?= $this->e($sidebarChromeVer) ?>">
</head>
<body class="navigator-page">
<?php $this->insert('partials/account-bar', [
    'user' => $user ?? null,
    'login_next' => '/navigator-guide',
]) ?>

<?php $this->insert('navigator/body.partial') ?>

<script>
window.__NAVIGATOR__ = { csrfToken: <?= json_encode($csrf_token, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_QUOT) ?> };
</script>
<script src="/assets/navigator.js?v=<?= $this->e($navJsVer) ?>" defer></script>
<script src="/assets/navigator-card.js?v=<?= $this->e($navCardJsVer) ?>" defer></script>
</body>
</html>