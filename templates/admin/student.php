<?php $this->layout('layout', ['title' => $title]); ?>
<?php $this->insert('admin/_styles'); ?>

<?php $this->start('main'); ?>
<article class="card admin-wide">
    <div class="eyebrow">Карточка студента</div>
    <h1><?= $this->e(\App\Models\User::displayName($student)) ?></h1>
    <p class="admin-nav"><a href="/admin">← К списку</a> · <a href="/education">Курс</a></p>

    <?php if (!empty($_GET['reset']) && $_GET['reset'] === 'ok'): ?>
        <div class="flash">Прогресс и ответы студента очищены. Файлы вложений сохранены.</div>
    <?php endif; ?>

    <table class="admin-table">
        <tr><th>ID</th><td><?= (int) $student['id'] ?></td></tr>
        <tr><th>Email</th><td><?= $this->e($student['email'] ?? '—') ?></td></tr>
        <tr><th>Телефон</th><td><?= $this->e($student['phone'] ?? '—') ?></td></tr>
        <tr><th>Регистрация</th><td><?= $this->e(date('d.m.Y H:i', strtotime((string) $student['created_at']))) ?></td></tr>
        <tr><th>Пройдено уроков</th><td><?= (int) $doneLessons ?> / 30</td></tr>
    </table>

    <?php if (!empty($profile)): ?>
        <div class="lesson-block">
            <h3>Профиль в курсе</h3>
            <div class="answer-row"><strong>ФИО</strong><p><?= $this->e($profile['name'] ?? '—') ?></p></div>
            <div class="answer-row"><strong>Задача в КВАНТ</strong><p><?= $this->e($profile['taskRef'] ?? '—') ?></p></div>
        </div>
    <?php endif; ?>

    <h2 style="font-size:18px;margin:22px 0 8px;color:#0a2545;">Уроки и ответы</h2>
    <?php if (empty($lessons)): ?>
        <p>Данных по урокам пока нет.</p>
    <?php else: ?>
        <?php foreach ($lessons as $lesson): ?>
            <div class="lesson-block">
                <h3><?= $this->e($lesson['title']) ?></h3>
                <div class="meta">
                    Статус в БД:
                    <?= $this->e($lesson['status'] ?? 'не задан') ?>
                    · <a href="/api/course/lessons/<?= (int) $lesson['id'] ?>/report?user_id=<?= (int) $student['id'] ?>">Скачать отчёт (HTML)</a>
                </div>
                <?php foreach ($lesson['sections'] as $section): ?>
                    <div class="answer-block">
                        <h4><?= $this->e($section['title']) ?></h4>
                        <?php foreach ($section['rows'] as $row): ?>
                            <div class="answer-row">
                                <strong><?= $this->e($row['label']) ?></strong>
                                <p><?= $this->e($row['value']) ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
                <?php if (!empty($lesson['extra_keys'])): ?>
                    <p class="meta">Доп. ключи ответов: <?= $this->e(implode(', ', $lesson['extra_keys'])) ?></p>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <h2 style="font-size:18px;margin:22px 0 8px;color:#0a2545;">Файлы</h2>
    <?php if (empty($attachments)): ?>
        <p>Нет прикреплённых файлов.</p>
    <?php else: ?>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Урок</th>
                    <th>Имя файла</th>
                    <th>Размер</th>
                    <th>Дата</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($attachments as $file): ?>
                <tr>
                    <td><?= $this->e(\App\Support\AdminLessonPresenter::lessonTitle((int) $file['lesson_id'])) ?></td>
                    <td><?= $this->e($file['original_name']) ?></td>
                    <td><?= number_format(((int) $file['size']) / 1024, 0, ',', ' ') ?> КБ</td>
                    <td><?= $this->e(date('d.m.Y H:i', strtotime((string) $file['created_at']))) ?></td>
                    <td><a href="/api/attachments/download/<?= (int) $file['id'] ?>">Скачать</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <?php if (($student['role'] ?? '') !== 'admin'): ?>
        <div class="danger-zone">
            <h2 style="font-size:16px;color:#b40f1c;margin:0 0 8px;">Сброс прогресса</h2>
            <p style="font-size:14px;color:#41566d;">
                Удаляются все записи из <code>lesson_progress</code> и <code>answers</code> для этого пользователя.
                Вложения на диске остаются.
            </p>
            <form method="post" action="/admin/students/<?= (int) $student['id'] ?>/reset"
                  onsubmit="return confirm('Сбросить прогресс и все ответы студента? Это действие нельзя отменить.');">
                <?= $this->csrf_field() ?>
                <button type="submit" class="btn-danger">Сбросить прогресс студента</button>
            </form>
        </div>
    <?php endif; ?>
</article>
<?php $this->stop(); ?>