<?php $this->layout('layout', ['title' => $title]); ?>

<?php $this->start('styles'); ?>
<?php $this->insert('auth/_form-styles'); ?>
<?php $this->stop(); ?>

<?php $this->start('main'); ?>
<article class="card">
    <div class="eyebrow">INSIGHTPRO × КВАНТ</div>
    <h1>Регистрация студента</h1>
    <p>Укажите email <em>или</em> телефон — достаточно одного способа входа.</p>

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

        <div class="field-group">
            <label class="field" for="email">Email</label>
            <input class="field-input" id="email" name="email" type="email" autocomplete="email"
                   placeholder="name@company.ru"
                   value="<?= $this->e($old['email'] ?? '') ?>">
            <div class="hint">Необязательно, если указан телефон</div>
        </div>

        <div class="field-group">
            <label class="field" for="phone">Телефон</label>
            <input class="field-input" id="phone" name="phone" type="tel" autocomplete="tel"
                   placeholder="+7 (999) 000-00-00"
                   value="<?= $this->e($old['phone'] ?? '') ?>">
        </div>

        <div class="split-hint">Заполните хотя бы одно поле: email или телефон.</div>

        <div class="field-group">
            <label class="field" for="password">Пароль <span class="req">*</span></label>
            <input class="field-input" id="password" name="password" type="password"
                   autocomplete="new-password" minlength="8" placeholder="Минимум 8 символов" required>
            <div class="hint">Минимум 8 символов</div>
        </div>

        <div class="field-group">
            <label class="field" for="password_confirm">Повтор пароля <span class="req">*</span></label>
            <input class="field-input" id="password_confirm" name="password_confirm" type="password"
                   autocomplete="new-password" placeholder="Повторите пароль" required>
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