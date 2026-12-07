<?php $this->layout('layout-account', [
    'title' => $title,
    'user' => $admin,
    'login_next' => '/admin',
]); ?>

<?php $this->start('styles'); ?>
<?php $this->insert('admin/_styles'); ?>
<?php $this->stop(); ?>

<?php $this->start('main'); ?>
<?php
$totalLessons = 30;
$adminContact = (string) ($admin['email'] ?? $admin['phone'] ?? '');
?>
<article class="card admin-panel">
    <header class="admin-header">
        <div class="eyebrow">Администратор</div>
        <h1>Студенты и прогресс обучения</h1>
        <div class="admin-accent-bar" aria-hidden="true"></div>
        <nav class="admin-nav" aria-label="Навигация">
            <a href="/education"><span aria-hidden="true">←</span> К курсу</a>
            <?php if ($adminContact !== ''): ?>
                <span class="sep" aria-hidden="true">·</span>
                <span><?= $this->e($adminContact) ?></span>
            <?php endif; ?>
        </nav>
    </header>

    <?php if (empty($users)): ?>
        <p class="admin-empty">Пользователей пока нет.</p>
    <?php else: ?>
        <div class="admin-body admin-body--flush admin-desktop-only admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Email / телефон</th>
                        <th>Роль</th>
                        <th>Регистрация</th>
                        <th>Пройдено уроков</th>
                        <th><span class="sr-only">Действия</span></th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($users as $row): ?>
                    <?php
                    $role = (string) ($row['role'] ?? 'student');
                    $done = (int) ($row['done_lessons'] ?? 0);
                    $percent = $totalLessons <= 0 ? 0 : min(100, max(0, (int) round(($done / $totalLessons) * 100)));
                    ?>
                    <tr>
                        <td><?= (int) $row['id'] ?></td>
                        <td>
                            <?php if (!empty($row['email'])): ?>
                                <div class="contact-primary"><?= $this->e($row['email']) ?></div>
                            <?php endif; ?>
                            <?php if (!empty($row['phone'])): ?>
                                <span class="contact-secondary"><?= $this->e($row['phone']) ?></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="role-badge <?= $this->e($role) ?>"><?= $this->e($role) ?></span>
                        </td>
                        <td class="cell-date"><?= $this->e(date('d.m.Y H:i', strtotime((string) $row['created_at']))) ?></td>
                        <td>
                            <div class="progress-cell">
                                <div class="progress-cell__nums">
                                    <?= $done ?> <span>/ <?= $totalLessons ?></span>
                                </div>
                                <div class="progress-track" aria-hidden="true">
                                    <div class="progress-fill" style="width: <?= $percent ?>%;"></div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <a class="btn-card" href="/admin/students/<?= (int) $row['id'] ?>">
                                Карточка <span aria-hidden="true">→</span>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="admin-mobile-list" aria-label="Список студентов">
            <?php foreach ($users as $row): ?>
                <?php
                $role = (string) ($row['role'] ?? 'student');
                $done = (int) ($row['done_lessons'] ?? 0);
                $percent = $totalLessons <= 0 ? 0 : min(100, max(0, (int) round(($done / $totalLessons) * 100)));
                ?>
                <div class="admin-mobile-card">
                    <div class="admin-mobile-card__head">
                        <div class="min-w-0">
                            <div style="display:flex;align-items:center;gap:8px;">
                                <span class="admin-mobile-card__id">ID <?= (int) $row['id'] ?></span>
                                <span class="role-badge <?= $this->e($role) ?>"><?= $this->e($role) ?></span>
                            </div>
                            <?php if (!empty($row['email'])): ?>
                                <div class="admin-mobile-card__email"><?= $this->e($row['email']) ?></div>
                            <?php endif; ?>
                            <?php if (!empty($row['phone'])): ?>
                                <div class="admin-mobile-card__phone"><?= $this->e($row['phone']) ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="admin-mobile-meta">
                        <div>
                            <div class="admin-mobile-meta__label">Регистрация</div>
                            <div class="admin-mobile-meta__value"><?= $this->e(date('d.m.Y H:i', strtotime((string) $row['created_at']))) ?></div>
                        </div>
                        <div>
                            <div class="admin-mobile-meta__label">Пройдено уроков</div>
                            <div class="admin-mobile-meta__value">
                                <div class="progress-cell">
                                    <div class="progress-cell__nums">
                                        <?= $done ?> <span>/ <?= $totalLessons ?></span>
                                    </div>
                                    <div class="progress-track" aria-hidden="true">
                                        <div class="progress-fill" style="width: <?= $percent ?>%;"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <a class="btn-card btn-card--block" href="/admin/students/<?= (int) $row['id'] ?>">
                        Карточка <span aria-hidden="true">→</span>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</article>
<?php $this->stop(); ?>