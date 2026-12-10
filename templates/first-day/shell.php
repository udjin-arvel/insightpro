<?php
$assetRoot = dirname(__DIR__, 2) . '/public/assets';
$cssVer = is_readable($assetRoot . '/first-day.css') ? (string) filemtime($assetRoot . '/first-day.css') : '1';
$jsVer = is_readable($assetRoot . '/first-day.js') ? (string) filemtime($assetRoot . '/first-day.js') : '1';
$accountBarCssVer = is_readable($assetRoot . '/account-bar.css') ? (string) filemtime($assetRoot . '/account-bar.css') : '1';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->e($title ?? 'INSIGHTPRO — Первый день МПП') ?></title>
    <link rel="stylesheet" href="/assets/account-bar.css?v=<?= $this->e($accountBarCssVer) ?>">
    <link rel="stylesheet" href="/assets/first-day.css?v=<?= $this->e($cssVer) ?>">
    <?php $sidebarChromeVer = is_readable($assetRoot . '/sidebar-chrome.css') ? (string) filemtime($assetRoot . '/sidebar-chrome.css') : '1'; ?>
    <link rel="stylesheet" href="/assets/sidebar-chrome.css?v=<?= $this->e($sidebarChromeVer) ?>">
</head>
<body class="first-day-page">
<?php $this->insert('partials/account-bar', [
    'user' => $user ?? null,
    'login_next' => '/first-day',
]) ?>
<?php $this->insert('first-day/body.partial') ?>
<script src="/assets/first-day.js?v=<?= $this->e($jsVer) ?>" defer></script>
</body>
</html>