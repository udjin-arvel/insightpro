<?php
$assetRoot = dirname(__DIR__, 2) . '/public/assets';
$cssVer = is_readable($assetRoot . '/agents.css') ? (string) filemtime($assetRoot . '/agents.css') : '1';
$jsVer = is_readable($assetRoot . '/agents.js') ? (string) filemtime($assetRoot . '/agents.js') : '1';
$accountBarCssVer = is_readable($assetRoot . '/account-bar.css') ? (string) filemtime($assetRoot . '/account-bar.css') : '1';
$sidebarChromeVer = is_readable($assetRoot . '/sidebar-chrome.css') ? (string) filemtime($assetRoot . '/sidebar-chrome.css') : '1';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->e($title ?? 'КВАНТ — агенты') ?></title>
    <link rel="stylesheet" href="/assets/account-bar.css?v=<?= $this->e($accountBarCssVer) ?>">
    <link rel="stylesheet" href="/assets/sidebar-chrome.css?v=<?= $this->e($sidebarChromeVer) ?>">
    <link rel="stylesheet" href="/assets/agents.css?v=<?= $this->e($cssVer) ?>">
</head>
<body class="agents-page">
<?php $this->insert('partials/account-bar', [
    'user' => $user ?? null,
    'login_next' => '/agents',
]) ?>
<?php $this->insert('agents/body.partial') ?>
<script src="/assets/agents.js?v=<?= $this->e($jsVer) ?>" defer></script>
</body>
</html>