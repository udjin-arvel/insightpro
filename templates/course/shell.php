<?php
$courseCssPath = dirname(__DIR__, 2) . '/public/assets/course.css';
$accountBarCssPath = dirname(__DIR__, 2) . '/public/assets/account-bar.css';
$courseCssVer = is_readable($courseCssPath) ? (string) filemtime($courseCssPath) : '1';
$accountBarCssVer = is_readable($accountBarCssPath) ? (string) filemtime($accountBarCssPath) : '1';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->e($title ?? 'Курс — INSIGHTPRO × КВАНТ') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/account-bar.css?v=<?= $this->e($accountBarCssVer) ?>">
    <link rel="stylesheet" href="/assets/course.css?v=<?= $this->e($courseCssVer) ?>">
    <style>
        .course-toolbar { flex-direction: column; align-items: stretch; }
        .course-logout-form { margin: 0; }
        .course-logout-form button { width: 100%; }
    </style>
</head>
<body class="course-page">
<?php $this->insert('partials/account-bar', [
    'user' => $user ?? null,
    'login_next' => '/education',
]) ?>

<?php $this->insert('course/body.partial') ?>

<script>
window.__COURSE__ = { csrfToken: <?= json_encode($csrf_token, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?> };
</script>
<script src="/assets/course-sync.js" defer></script>
<script src="/assets/course.js" defer></script>
<script src="/assets/course-attachments.js" defer></script>
<script src="/assets/course-report.js" defer></script>
<script src="/assets/course-boot.js" defer></script>
</body>
</html>