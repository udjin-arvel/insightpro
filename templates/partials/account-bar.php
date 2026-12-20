<?php
/** @var array<string, mixed>|null $user */
$loginNext = $login_next ?? '/education';
$isLoggedIn = !empty($user);
$isAdmin = $isLoggedIn && (($user['role'] ?? '') === 'admin');

$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
if ($currentPath !== '/' && str_ends_with($currentPath, '/')) {
    $currentPath = rtrim($currentPath, '/');
}

$navLinkActive = static function (string $href) use ($currentPath): bool {
    if ($href === $currentPath) {
        return true;
    }
    if (str_starts_with($href, '/login?')) {
        return false;
    }

    return false;
};

$accountBarJsPath = dirname(__DIR__, 2) . '/public/assets/account-bar.js';
$accountBarJsVer = is_readable($accountBarJsPath) ? (string) filemtime($accountBarJsPath) : '1';

$educationLinks = [
    ['href' => '/first-day', 'label' => 'Первый день'],
    ['href' => '/guide', 'label' => 'Практическое руководство'],
    ['href' => '/sales-meeting', 'label' => 'Навигатор продающей встречи'],
    ['href' => '/education', 'label' => 'Курс МПП'],
];

$ropLinks = [
    ['href' => '/rop/readiness', 'label' => 'Оценка готовности к работе'],
    ['href' => '/rop/skills-map', 'label' => 'Карта знаний и навыков'],
    ['href' => '/rop/presentation', 'label' => 'Оценка презентации'],
    ['href' => '/rop/practice', 'label' => 'Оценка практических навыков'],
];

$toolLinksLoggedIn = [
    ['href' => '/navigator', 'label' => 'Навигатор переговоров'],
    // ['href' => '/navigator-guide', 'label' => 'Справочник переговоров'],
    ['href' => '/agents', 'label' => 'Работа с агентами'],
    ['href' => '/kp', 'label' => 'Конструктор КП'],
    ['href' => '/perepiska', 'label' => 'Готовые сообщения'],
    ['href' => '/diagnostic', 'label' => 'Диагностический опросник'],
];

$toolLinksGuest = [
    ['href' => '/login?next=' . rawurlencode('/navigator'), 'label' => 'Навигатор переговоров'],
    // ['href' => '/login?next=' . rawurlencode('/navigator-guide'), 'label' => 'Справочник переговоров'],
    ['href' => '/login?next=' . rawurlencode('/agents'), 'label' => 'Работа с агентами'],
    ['href' => '/kp', 'label' => 'Конструктор КП'],
    ['href' => '/perepiska', 'label' => 'Готовые сообщения'],
    ['href' => '/login?next=' . rawurlencode('/diagnostic'), 'label' => 'Диагностический опросник'],
];
?>
<div class="account-bar-shell">
<div class="account-bar" role="navigation" aria-label="Аккаунт">
    <?php if ($isLoggedIn): ?>
        <span onclick="window.location.href='/profile'" class="account-bar__label" style="cursor: pointer;"><?= $this->e($user['email'] ?? $user['phone'] ?? 'Пользователь') ?></span>

        <a href="/overview" class="account-bar__overview<?= $navLinkActive('/overview') ? ' account-bar__link--current' : '' ?>">Обзор</a>

        <details class="account-bar__menu">
            <summary>Обучение</summary>
            <div class="account-bar__dropdown" role="menu">
                <?php foreach ($educationLinks as $link): ?>
                    <?php $active = $navLinkActive($link['href']); ?>
                    <a href="<?= $this->e($link['href']) ?>" role="menuitem"<?= $active ? ' class="account-bar__dropdown-link--current" aria-current="page"' : '' ?>><?= $this->e($link['label']) ?></a>
                <?php endforeach; ?>
            </div>
        </details>

        <details class="account-bar__menu">
            <summary>Инструменты</summary>
            <div class="account-bar__dropdown" role="menu">
                <?php foreach ($toolLinksLoggedIn as $link): ?>
                    <?php $active = $navLinkActive($link['href']); ?>
                    <a href="<?= $this->e($link['href']) ?>" role="menuitem"<?= $active ? ' class="account-bar__dropdown-link--current" aria-current="page"' : '' ?>><?= $this->e($link['label']) ?></a>
                <?php endforeach; ?>
            </div>
        </details>

        <details class="account-bar__menu">
            <summary>РОП</summary>
            <div class="account-bar__dropdown" role="menu">
                <?php foreach ($ropLinks as $link): ?>
                    <?php $active = $navLinkActive($link['href']); ?>
                    <a href="<?= $this->e($link['href']) ?>" role="menuitem"<?= $active ? ' class="account-bar__dropdown-link--current" aria-current="page"' : '' ?>><?= $this->e($link['label']) ?></a>
                <?php endforeach; ?>
            </div>
        </details>

        <?php if ($isAdmin): ?>
            <a href="/admin"<?= $navLinkActive('/admin') ? ' class="account-bar__link--current"' : '' ?>>Админка</a>
        <?php endif; ?>

        <form method="post" action="/logout">
            <?= $this->csrf_field() ?>
            <button type="submit">Выйти</button>
        </form>
    <?php else: ?>
        <a href="/login?next=<?= $this->e($loginNext) ?>">Войти</a>

        <details class="account-bar__menu">
            <summary>Инструменты</summary>
            <div class="account-bar__dropdown" role="menu">
                <?php foreach ($toolLinksGuest as $link): ?>
                    <a href="<?= $this->e($link['href']) ?>" role="menuitem"><?= $this->e($link['label']) ?></a>
                <?php endforeach; ?>
            </div>
        </details>
    <?php endif; ?>
</div>
</div>
<script src="/assets/account-bar.js?v=<?= $this->e($accountBarJsVer) ?>" defer></script>