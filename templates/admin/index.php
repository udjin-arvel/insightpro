<?php $this->layout('layout', ['title' => $title]); ?>
<?php $this->insert('admin/_styles'); ?>

<?php $this->start('main'); ?>
<article class="card admin-wide">
    <div class="eyebrow">Администратор</div>
    <h1>Студенты и прогресс обучения</h1>
    <p class="admin-nav">
        <a href="/education">← К курсу</a>
        ·
        <span><?= $this->e($admin['email'] ?? $admin['phone'] ?? '') ?></span>
    </p>

    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Email / телефон</th>
                <th>Роль</th>
                <th>Регистрация</th>
                <th>Пройдено уроков</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
        <?php if (empty($users)): ?>
            <tr><td colspan="6">Пользователей пока нет.</td></tr>
        <?php else: ?>
            <?php foreach ($users as $row): ?>
                <tr>
                    <td><?= (int) $row['id'] ?></td>
                    <td>
                        <?php if (!empty($row['email'])): ?>
                            <?= $this->e($row['email']) ?><br>
                        <?php endif; ?>
                        <?php if (!empty($row['phone'])): ?>
                            <span class="small"><?= $this->e($row['phone']) ?></span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <span class="pill-role <?= $this->e($row['role'] ?? 'student') ?>">
                            <?= $this->e($row['role'] ?? 'student') ?>
                        </span>
                    </td>
                    <td><?= $this->e(date('d.m.Y H:i', strtotime((string) $row['created_at']))) ?></td>
                    <td><?= (int) ($row['done_lessons'] ?? 0) ?> / 30</td>
                    <td><a href="/admin/students/<?= (int) $row['id'] ?>">Карточка →</a></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</article>
<?php $this->stop(); ?>