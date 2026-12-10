<?php
$assetRoot = dirname(__DIR__, 2) . '/public/assets';
$slug = $slug ?? 'readiness';
$cssPath = $assetRoot . '/rop-' . $slug . '.css';
$jsPath = $assetRoot . '/rop-' . $slug . '.js';
$cssVer = is_readable($cssPath) ? (string) filemtime($cssPath) : '1';
$jsVer = is_readable($jsPath) ? (string) filemtime($jsPath) : '1';
$accountBarCssVer = is_readable($assetRoot . '/account-bar.css') ? (string) filemtime($assetRoot . '/account-bar.css') : '1';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->e($title ?? 'INSIGHTPRO') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/account-bar.css?v=<?= $this->e($accountBarCssVer) ?>">
    <link rel="stylesheet" href="/assets/rop-<?= $this->e($slug) ?>.css?v=<?= $this->e($cssVer) ?>">
</head>
<body class="rop-page rop-<?= $this->e($slug) ?>-page">
<?php $this->insert('partials/account-bar', [
    'user' => $user ?? null,
    'login_next' => $login_next ?? '/overview',
]) ?>
<?php $this->insert('rop/' . $slug . '/body.partial') ?>
<script src="/assets/rop-<?= $this->e($slug) ?>.js?v=<?= $this->e($jsVer) ?>" defer></script>
</body>
</html>