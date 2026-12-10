<header class="overview-hero">
    <div class="overview-eyebrow">INSIGHTPRO × КВАНТ</div>
    <h1>Обзор материалов</h1>
    <p>Последовательность обучения: первый день, практическое руководство, навигатор продающей встречи, затем полный курс МПП. Инструменты — для ежедневной работы с клиентами.</p>
</header>

<section class="overview-section" aria-labelledby="overview-education-heading">
    <h2 id="overview-education-heading">Обучение</h2>
    <div class="overview-grid">
        <?php foreach ($education as $item): ?>
            <a class="overview-card" href="<?= $this->e($item['href']) ?>">
                <h3><?= $this->e($item['title']) ?></h3>
                <p><?= $this->e($item['description']) ?></p>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<section class="overview-section" aria-labelledby="overview-rop-heading">
    <h2 id="overview-rop-heading">РОП</h2>
    <div class="overview-grid">
        <?php foreach ($rop as $item): ?>
            <a class="overview-card" href="<?= $this->e($item['href']) ?>">
                <h3><?= $this->e($item['title']) ?></h3>
                <p><?= $this->e($item['description']) ?></p>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<section class="overview-section" aria-labelledby="overview-tools-heading">
    <h2 id="overview-tools-heading">Инструменты</h2>
    <div class="overview-grid">
        <?php foreach ($tools as $item): ?>
            <a class="overview-card" href="<?= $this->e($item['href']) ?>">
                <h3><?= $this->e($item['title']) ?></h3>
                <p><?= $this->e($item['description']) ?></p>
            </a>
        <?php endforeach; ?>
    </div>
</section>