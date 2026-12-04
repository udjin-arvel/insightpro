<?php $this->layout('layout', ['title' => $title]); ?>

<?php $this->start('styles'); ?>
<?php $this->insert('auth/_form-styles'); ?>
<?php $this->stop(); ?>

<?php $this->start('main'); ?>
<article class="card">
    <div class="eyebrow">INSIGHTPRO × КВАНТ</div>
    <h1>Вход в курс</h1>
    <p>Email или телефон и пароль, которые вы указали при регистрации.</p>

    <?php if (!empty($errors)): ?>
        <div class="errors">
            <strong>Не удалось войти</strong>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= $this->e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form class="form-grid" method="post" action="/login" novalidate>
        <?= $this->csrf_field() ?>
        <input type="hidden" name="next" value="<?= $this->e($next ?? '/education') ?>">

        <div class="field-group">
            <label class="field" for="login">Email или телефон <span class="req">*</span></label>
            <input class="field-input" id="login" name="login" type="text" autocomplete="username"
                   placeholder="name@company.ru"
                   value="<?= $this->e($old['login'] ?? '') ?>" required>
        </div>

        <div class="field-group">
            <label class="field" for="password">Пароль <span class="req">*</span></label>
            <input class="field-input" id="password" name="password" type="password"
                   autocomplete="current-password" placeholder="Пароль" required>
        </div>

        <label class="checkline">
            <input type="checkbox" name="remember" value="1"
                <?= !empty($old['remember']) ? 'checked' : '' ?>>
            <span>Запомнить меня на этом устройстве</span>
        </label>

        <button class="btn" type="submit">Войти</button>
    </form>

    <p class="alt-link">
        Нет аккаунта? <a href="/register">Зарегистрироваться</a>
    </p>
</article>
<?php $this->stop(); ?>