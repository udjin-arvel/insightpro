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
$percent = $totalLessons <= 0 ? 0 : min(100, max(0, (int) round(((int) $doneLessons / $totalLessons) * 100)));
$displayTitle = \App\Models\User::displayName($student);
?>
<article class="card admin-panel admin-panel--detail">
    <header class="admin-header">
        <div class="eyebrow">Карточка студента</div>
        <h1><?= $this->e($displayTitle) ?></h1>
        <div class="admin-accent-bar" aria-hidden="true"></div>
        <nav class="admin-nav" aria-label="Навигация">
            <a href="/admin"><span aria-hidden="true">←</span> К списку</a>
            <span class="sep" aria-hidden="true">·</span>
            <a href="/education">Курс</a>
        </nav>
    </header>

    <div class="admin-body admin-body--stack">
        <?php if (!empty($_GET['reset']) && $_GET['reset'] === 'ok'): ?>
            <div class="flash">Прогресс и ответы студента очищены. Файлы вложений сохранены.</div>
        <?php endif; ?>

        <section aria-label="Сведения о студенте">
            <dl class="meta-grid">
                <div class="meta-tile">
                    <dt>ID</dt>
                    <dd><?= (int) $student['id'] ?></dd>
                </div>
                <div class="meta-tile">
                    <dt>Email</dt>
                    <dd><?= $this->e($student['email'] ?? '—') ?></dd>
                </div>
                <div class="meta-tile">
                    <dt>Телефон</dt>
                    <dd><?= $this->e($student['phone'] ?? '—') ?></dd>
                </div>
                <div class="meta-tile">
                    <dt>Регистрация</dt>
                    <dd><?= $this->e(date('d.m.Y H:i', strtotime((string) $student['created_at']))) ?></dd>
                </div>
                <div class="meta-tile meta-tile--wide">
                    <div class="meta-tile__row">
                        <dt>Пройдено уроков</dt>
                        <dd class="progress-cell__nums" style="margin:0;">
                            <?= (int) $doneLessons ?> <span>/ <?= $totalLessons ?></span>
                        </dd>
                    </div>
                    <div class="progress-track progress-track--lg" aria-hidden="true">
                        <div class="progress-fill" style="width: <?= $percent ?>%;"></div>
                    </div>
                </div>
            </dl>
        </section>

        <?php if (!empty($profile)): ?>
            <section aria-label="Профиль в курсе">
                <h2 class="admin-section-head">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
                    </svg>
                    Профиль в курсе
                </h2>
                <div class="admin-bordered-list" style="margin-top:12px;">
                    <div class="lesson-block" style="padding:14px 16px;">
                        <div class="answer-row"><strong>ФИО</strong><p><?= $this->e($profile['name'] ?? '—') ?></p></div>
                        <div class="answer-row"><strong>Задача в КВАНТ</strong><p><?= $this->e($profile['taskRef'] ?? '—') ?></p></div>
                    </div>
                </div>
            </section>
        <?php endif; ?>

        <section aria-labelledby="student-lessons-heading">
            <h2 class="admin-section-head" id="student-lessons-heading">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                </svg>
                Уроки и ответы
            </h2>
            <?php if (empty($lessons)): ?>
                <p class="admin-empty-state">Данных по урокам пока нет.</p>
            <?php else: ?>
                <ul class="admin-bordered-list">
                    <?php foreach ($lessons as $lesson): ?>
                        <li class="lesson-block">
                            <h3><?= $this->e($lesson['title']) ?></h3>
                            <div class="meta">
                                Статус в БД: <?= $this->e($lesson['status'] ?? 'не задан') ?>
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
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>

        <section aria-labelledby="student-files-heading">
            <h2 class="admin-section-head" id="student-files-heading">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/>
                </svg>
                Файлы
            </h2>
            <?php if (empty($attachments)): ?>
                <p class="admin-empty-state">Нет прикреплённых файлов.</p>
            <?php else: ?>
                <div class="files-panel admin-table-wrap">
                    <table class="admin-table admin-table--inner">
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
                                <td class="cell-date"><?= $this->e(date('d.m.Y H:i', strtotime((string) $file['created_at']))) ?></td>
                                <td><a href="/api/attachments/download/<?= (int) $file['id'] ?>">Скачать</a></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>

        <?php if (($student['role'] ?? '') !== 'admin'): ?>
            <section class="danger-zone" aria-labelledby="student-reset-heading">
                <div class="danger-zone__head">
                    <svg class="danger-zone__icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                        <line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>
                    </svg>
                    <div>
                        <h2 id="student-reset-heading">Сброс прогресса</h2>
                        <p>
                    Удаляются все записи из <code>lesson_progress</code> и <code>answers</code> для этого пользователя.
                            Вложения на диске остаются.
                        </p>
                        <button type="button" class="btn-danger" id="admin-reset-open" aria-haspopup="dialog">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/>
                    </svg>
                            Сбросить прогресс студента
                        </button>
                    </div>
                </div>
            </section>

            <dialog class="admin-dialog" id="admin-reset-dialog" aria-labelledby="admin-reset-dialog-title">
                <div class="admin-dialog__inner">
                    <h3 class="admin-dialog__title" id="admin-reset-dialog-title">Сбросить прогресс студента?</h3>
                    <p class="admin-dialog__desc">
                        Будут удалены записи из lesson_progress и answers для <?= $this->e($displayTitle) ?>.
                        Вложения на диске останутся.
                    </p>
                    <div class="admin-dialog__actions">
                        <button type="button" class="admin-dialog__cancel" id="admin-reset-cancel">Отмена</button>
                        <form method="post" action="/admin/students/<?= (int) $student['id'] ?>/reset" style="margin:0;">
                            <?= $this->csrf_field() ?>
                            <button type="submit" class="admin-dialog__confirm">Сбросить прогресс</button>
                        </form>
                    </div>
                </div>
            </dialog>
            <script>
            (function () {
                var dlg = document.getElementById('admin-reset-dialog');
                var openBtn = document.getElementById('admin-reset-open');
                var cancelBtn = document.getElementById('admin-reset-cancel');
                if (!dlg || !openBtn) return;
                openBtn.addEventListener('click', function () { dlg.showModal(); });
                if (cancelBtn) cancelBtn.addEventListener('click', function () { dlg.close(); });
                dlg.addEventListener('click', function (e) {
                    if (e.target === dlg) dlg.close();
                });
            })();
            </script>
        <?php endif; ?>
    </div>
</article>
<?php $this->stop(); ?>