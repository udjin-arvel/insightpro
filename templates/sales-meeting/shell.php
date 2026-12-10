<?php
$assetRoot = dirname(__DIR__, 2) . '/public/assets';
$cssVer = is_readable($assetRoot . '/sales-meeting.css') ? (string) filemtime($assetRoot . '/sales-meeting.css') : '1';
$jsVer = is_readable($assetRoot . '/sales-meeting.js') ? (string) filemtime($assetRoot . '/sales-meeting.js') : '1';
$accountBarCssVer = is_readable($assetRoot . '/account-bar.css') ? (string) filemtime($assetRoot . '/account-bar.css') : '1';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->e($title ?? 'Навигатор продающей встречи — INSIGHTPRO') ?></title>
    <link rel="stylesheet" href="/assets/account-bar.css?v=<?= $this->e($accountBarCssVer) ?>">
    <link rel="stylesheet" href="/assets/sales-meeting.css?v=<?= $this->e($cssVer) ?>">
    <?php $sidebarChromeVer = is_readable($assetRoot . '/sidebar-chrome.css') ? (string) filemtime($assetRoot . '/sidebar-chrome.css') : '1'; ?>
    <link rel="stylesheet" href="/assets/sidebar-chrome.css?v=<?= $this->e($sidebarChromeVer) ?>">
</head>
<body class="sales-meeting-page">
<?php $this->insert('partials/account-bar', [
    'user' => $user ?? null,
    'login_next' => '/sales-meeting',
]) ?>
<?php $this->insert('sales-meeting/body.partial') ?>
<script src="/assets/sales-meeting.js?v=<?= $this->e($jsVer) ?>" defer></script>
</body>
</html>