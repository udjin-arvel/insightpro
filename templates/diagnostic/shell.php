<?php
$assetRoot = dirname(__DIR__, 2) . '/public/assets';
$cssVer = is_readable($assetRoot . '/diagnostic.css') ? (string) filemtime($assetRoot . '/diagnostic.css') : '1';
$jsVer = is_readable($assetRoot . '/diagnostic.js') ? (string) filemtime($assetRoot . '/diagnostic.js') : '1';
$accountBarCssVer = is_readable($assetRoot . '/account-bar.css') ? (string) filemtime($assetRoot . '/account-bar.css') : '1';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->e($title ?? 'Диагностический опросник') ?></title>
    <link rel="stylesheet" href="/assets/account-bar.css?v=<?= $this->e($accountBarCssVer) ?>">
    <link rel="stylesheet" href="/assets/diagnostic.css?v=<?= $this->e($cssVer) ?>">
</head>
<body class="diagnostic-tool-page">
<?php $this->insert('partials/account-bar', [
    'user' => $user ?? null,
    'login_next' => '/diagnostic',
]) ?>
<?php $this->insert('diagnostic/body.partial') ?>
<script src="/assets/diagnostic.js?v=<?= $this->e($jsVer) ?>" defer></script>
</body>
</html>