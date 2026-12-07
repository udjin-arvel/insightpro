<?php
/** @var array<string, mixed>|null $user */
$loginNext = $login_next ?? '/education';
$isLoggedIn = !empty($user);
?>
<div class="account-bar-shell">
<div class="account-bar" role="navigation" aria-label="Аккаунт">
    <?php if ($isLoggedIn): ?>
        <span onclick="window.location.href='/profile'" class="account-bar__label" style="cursor: pointer;"><?= $this->e($user['email'] ?? $user['phone'] ?? 'Пользователь') ?></span>
        <a href="/education">Курс МПП</a>
        <a href="/navigator">Навигатор МПП</a>
        <a href="/kp">Конструктор КП</a>
        <a href="/perepiska">Готовые сообщения</a>
        <?php if (($user['role'] ?? '') === 'admin'): ?>
            <a href="/admin">Список студентов</a>
        <?php endif; ?>
        <form method="post" action="/logout">
            <?= $this->csrf_field() ?>
            <button type="submit">Выйти</button>
        </form>
    <?php else: ?>
        <a href="/login?next=<?= $this->e($loginNext) ?>">Войти</a>
        <a href="/kp">Конструктор КП</a>
        <a href="/perepiska">Переписка</a>
    <?php endif; ?>
</div>
</div>