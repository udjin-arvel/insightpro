<?php $this->layout('layout', ['title' => $title ?? 'Страница не найдена']); ?>

<?php $this->start('main'); ?>
<article class="card">
    <div class="eyebrow">INSIGHTPRO</div>
    <h1>Страница не найдена</h1>
    <p>
        Запрошенный адрес не существует или был перемещён. Проверьте ссылку или вернитесь на главную.
    </p>
    <?php if (!empty($path)): ?>
        <p class="badge" title="Запрошенный путь"><?= $this->e($path) ?></p>
    <?php endif; ?>
    <p style="margin-top:18px;">
        <a href="/">На главную</a>
        ·
        <a href="/login">Вход в курс</a>
        ·
        <a href="/overview">Обзор материалов</a>
    </p>
</article>
<?php $this->stop(); ?>