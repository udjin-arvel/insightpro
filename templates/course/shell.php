<?php
$courseCssPath = dirname(__DIR__, 2) . '/public/assets/course.css';
$courseCssVer = is_readable($courseCssPath) ? (string) filemtime($courseCssPath) : '1';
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
    <link rel="stylesheet" href="/assets/course.css?v=<?= $this->e($courseCssVer) ?>">
    <style>
        .course-toolbar { flex-direction: column; align-items: stretch; }
        .course-logout-form { margin: 0; }
        .course-logout-form button { width: 100%; }
        .course-account {
            max-width: 1440px;
            margin: 0 auto;
            min-height: 50px;
            padding: 10px 18px 4px;
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            align-items: center;
            color: #9fb3c8;
            font-size: 13px;
        }
        .course-account a { color: #5ce8ff; text-decoration: none; font-weight: 600; }
        .course-account form { margin: 0; display: inline; }
        .course-account button {
            border: 1px solid rgba(0,213,245,.35);
            background: transparent;
            color: #dffaff;
            border-radius: 8px;
            padding: 6px 10px;
            cursor: pointer;
            font: inherit;
        }
        @media (max-width: 400px) {
            .course-account {
                flex-wrap: wrap;
                justify-content: center;
                padding: 0 10px;
                font-size: 12px;
                text-align: center;
            }
            .course-logout-form button,
            .course-account .course-logout-form button {
                min-height: 44px;
            }
        }
    </style>
</head>
<body class="course-page">
<div class="course-account">
    <?php if (!empty($user)): ?>
        <span><?= $this->e($user['email'] ?? $user['phone'] ?? 'Студент') ?></span>
        <a href="/navigator">Навигатор</a>
        <a href="/kp">Конструктор КП</a>
        <a href="/perepiska">Переписка</a>
        <?php if (($user['role'] ?? '') === 'admin'): ?>
            <a href="/admin">Админка</a>
        <?php endif; ?>
        <form method="post" action="/logout">
            <?= $this->csrf_field() ?>
            <button type="submit">Выйти</button>
        </form>
    <?php else: ?>
        <a href="/login?next=/education">Войти</a>
        <a href="/kp">Конструктор КП</a>
        <a href="/perepiska">Переписка</a>
    <?php endif; ?>
</div>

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