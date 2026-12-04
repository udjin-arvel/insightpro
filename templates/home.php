<?php $this->layout('layout', ['title' => $title]); ?>

<?php $this->start('main'); ?>
<article class="card">
    <div class="eyebrow">INSIGHTPRO × КВАНТ</div>
    <h1>Платформа курса подготовки МПП</h1>
    <?php if (!empty($user)): ?>
        <p>
            Вы авторизованы
            (<strong><?= $this->e($user['email'] ?? $user['phone'] ?? '') ?></strong>,
            роль: <?= $this->e($user['role'] ?? 'student') ?>).
        </p>
        <p>
            <a href="/course">Перейти к курсу</a>
            <?php if (($user['role'] ?? '') === 'admin'): ?>
                · <a href="/admin">Админ-панель</a>
            <?php endif; ?>
        </p>
        <form method="post" action="/logout" style="margin-top:14px;">
            <?= $this->csrf_field() ?>
            <button type="submit" style="border:1px solid #c5d3e0;background:#fff;border-radius:8px;padding:8px 12px;cursor:pointer;font:inherit;">
                Выйти
            </button>
        </form>
    <?php else: ?>
        <p>
            Доступны регистрация, вход и полный курс из 30 уроков с сохранением прогресса на сервере.
        </p>
        <p style="margin-top:16px;">
            <a href="/login">Войти</a>
            ·
            <a href="/register">Регистрация</a>
        </p>
    <?php endif; ?>
    <p style="margin-top:16px;font-size:14px;">
        Проверка API: <a href="/health">/health</a>
    </p>
</article>
<?php $this->stop(); ?>