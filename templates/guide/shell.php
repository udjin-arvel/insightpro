<?php
$assetRoot = dirname(__DIR__, 2) . '/public/assets';
$cssVer = is_readable($assetRoot . '/guide.css') ? (string) filemtime($assetRoot . '/guide.css') : '1';
$jsVer = is_readable($assetRoot . '/guide.js') ? (string) filemtime($assetRoot . '/guide.js') : '1';
$accountBarCssVer = is_readable($assetRoot . '/account-bar.css') ? (string) filemtime($assetRoot . '/account-bar.css') : '1';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->e($title ?? 'Практическое руководство МПП') ?></title>
    <link rel="stylesheet" href="/assets/account-bar.css?v=<?= $this->e($accountBarCssVer) ?>">
    <link rel="stylesheet" href="/assets/guide.css?v=<?= $this->e($cssVer) ?>">
    <?php $sidebarChromeVer = is_readable($assetRoot . '/sidebar-chrome.css') ? (string) filemtime($assetRoot . '/sidebar-chrome.css') : '1'; ?>
    <link rel="stylesheet" href="/assets/sidebar-chrome.css?v=<?= $this->e($sidebarChromeVer) ?>">
</head>
<body class="guide-page">
<?php $this->insert('partials/account-bar', [
    'user' => $user ?? null,
    'login_next' => '/guide',
]) ?>
<?php $this->insert('guide/body.partial') ?>
<script src="/assets/guide.js?v=<?= $this->e($jsVer) ?>" defer></script>
</body>
</html>