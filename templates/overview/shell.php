<?php
$assetRoot = dirname(__DIR__, 2) . '/public/assets';
$overviewCssVer = is_readable($assetRoot . '/overview.css') ? (string) filemtime($assetRoot . '/overview.css') : '1';
$accountBarCssVer = is_readable($assetRoot . '/account-bar.css') ? (string) filemtime($assetRoot . '/account-bar.css') : '1';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->e($title ?? 'Обзор — INSIGHTPRO') ?></title>
    <link rel="stylesheet" href="/assets/account-bar.css?v=<?= $this->e($accountBarCssVer) ?>">
    <link rel="stylesheet" href="/assets/overview.css?v=<?= $this->e($overviewCssVer) ?>">
</head>
<body class="overview-page">
<?php $this->insert('partials/account-bar', [
    'user' => $user ?? null,
    'login_next' => '/overview',
]) ?>
<main class="overview-main">
<?php $this->insert('overview/index', [
    'education' => $education ?? [],
    'rop' => $rop ?? [],
    'tools' => $tools ?? [],
]) ?>
</main>
</body>
</html>