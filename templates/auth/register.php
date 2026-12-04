<?php $this->layout('layout', ['title' => $title]); ?>
<?php $this->insert('auth/_form-styles'); ?>

<?php $this->start('main'); ?>
<article class="card">
    <div class="eyebrow">INSIGHTPRO × КВАНТ</div>
    <h1>Регистрация студента</h1>
    <p class="lead">Укажите email <em>или</em> телефон — достаточно одного способа входа.</p>

    <?php if (!empty($errors)): ?>
        <div class="errors">
            <strong>Исправьте данные</strong>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= $this->e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form id="registerForm" class="form-grid" method="post" action="/register" novalidate>
        <?= $this->csrf_field() ?>

        <div>
            <label class="field" for="email">Email</label>
            <input id="email" name="email" type="email" autocomplete="email"
                   value="<?= $this->e($old['email'] ?? '') ?>">
            <div class="hint">Необязательно, если указан телефон</div>
        </div>

        <div>
            <label class="field" for="phone">Телефон</label>
            <input id="phone" name="phone" type="tel" autocomplete="tel"
                   placeholder="+7 900 000-00-00"
                   value="<?= $this->e($old['phone'] ?? '') ?>">
        </div>

        <div class="split-hint">Заполните хотя бы одно поле: email или телефон.</div>

        <div>
            <label class="field" for="password">Пароль</label>
            <input id="password" name="password" type="password" autocomplete="new-password" minlength="8" required>
            <div class="hint">Минимум 8 символов</div>
        </div>

        <div>
            <label class="field" for="password_confirm">Повтор пароля</label>
            <input id="password_confirm" name="password_confirm" type="password" autocomplete="new-password" required>
        </div>

        <label class="checkline">
            <input id="privacy_policy" type="checkbox" name="privacy_policy" value="1">
            <span>Принимаю <a href="/privacy" target="_blank" rel="noopener">политику конфиденциальности</a></span>
        </label>

        <button id="registerSubmit" class="btn" type="submit" disabled>Зарегистрироваться</button>
    </form>

    <p class="alt-link">
        Уже есть аккаунт? <a href="/login">Войти</a>
    </p>
</article>
<script src="/assets/auth.js" defer></script>
<?php $this->stop(); ?>