(function (global) {
  const cfg = global.__COURSE__ || {};

  function apiHeaders(json) {
    const h = { Accept: 'application/json' };
    if (json) h['Content-Type'] = 'application/json';
    if (cfg.csrfToken) h['X-CSRF-Token'] = cfg.csrfToken;
    return h;
  }

  async function fetchJson(url, options) {
    const res = await fetch(url, options);
    const data = await res.json().catch(() => ({}));
    if (!res.ok) {
      throw new Error(data.error || res.statusText || 'Request failed');
    }
    return data;
  }

  global.getLessonAttachments = async function (lessonId) {
    const data = await fetchJson('/api/attachments?lesson_id=' + encodeURIComponent(lessonId), {
      method: 'GET',
      credentials: 'same-origin',
    });
    return (data.items || []).map(function (a) {
      return {
        id: String(a.id),
        lesson: lessonId,
        name: a.original_name,
        size: a.size,
        addedAt: a.created_at ? Date.parse(a.created_at) : Date.now(),
        dataUrl: '/api/attachments/download/' + a.id,
      };
    });
  };

  global.addLessonAttachments = async function (lessonId) {
    const input = document.getElementById('lessonAttachmentInput');
    const status = document.getElementById('attachmentStatus');
    if (!input || !input.files || !input.files.length) return;

    let added = 0;
    const errors = [];

    for (const file of input.files) {
      try {
        const fd = new FormData();
        fd.append('lesson_id', String(lessonId));
        fd.append('file', file);
        if (cfg.csrfToken) fd.append('_csrf_token', cfg.csrfToken);

        const uploadHeaders = {};
        if (cfg.csrfToken) uploadHeaders['X-CSRF-Token'] = cfg.csrfToken;
        const res = await fetch('/api/attachments', {
          method: 'POST',
          body: fd,
          credentials: 'same-origin',
          headers: uploadHeaders,
        });
        const data = await res.json().catch(() => ({}));
        if (!res.ok) {
          errors.push(data.error || '«' + file.name + '»: ошибка загрузки');
          continue;
        }
        added++;
      } catch (e) {
        errors.push('«' + file.name + '»: ' + (e.message || 'ошибка'));
      }
    }

    input.value = '';
    if (status) {
      if (added && errors.length === 0) {
        status.textContent = 'Добавлено файлов: ' + added + '. Файлы сохранены на сервере.';
      } else if (added) {
        status.textContent =
          'Добавлено: ' + added + '. ' + errors.join(' ');
      } else {
        status.textContent = errors.join(' ') || 'Файлы не загружены.';
      }
    }

    await global.renderAttachmentList(lessonId);
  };

  global.deleteLessonAttachment = async function (id) {
    const status = document.getElementById('attachmentStatus');
    try {
      await fetchJson('/api/attachments/' + encodeURIComponent(id), {
        method: 'DELETE',
        credentials: 'same-origin',
        headers: apiHeaders(true),
        body: JSON.stringify({ _csrf_token: cfg.csrfToken }),
      });
      if (status) status.textContent = 'Вложение удалено с сервера.';
      await global.renderAttachmentList(global.current);
    } catch (e) {
      if (status) status.textContent = e.message || 'Не удалось удалить вложение.';
    }
  };

  global.renderAttachmentList = async function (lessonId) {
    const input = document.getElementById('lessonAttachmentInput');
    if (input && !input.dataset.boundAccept) {
      input.accept = '.pdf,.doc,.docx,.xls,.xlsx,.png,.jpg,.jpeg,.zip';
      input.dataset.boundAccept = '1';
    }

    const el = document.getElementById('attachmentList');
    if (!el) return;
    try {
      const items = await global.getLessonAttachments(lessonId);
      if (!items.length) {
        el.innerHTML = '<p class="small">Пока нет прикреплённых файлов.</p>';
        return;
      }
      el.innerHTML = items
        .map(function (a) {
          return (
            '<div class="attachment-row"><div><b>' +
            reportEscape(a.name) +
            '</b><div class="attachment-meta">' +
            reportEscape(formatFileSize(a.size)) +
            ' · <a href="' +
            reportEscape(a.dataUrl) +
            '">Скачать</a></div></div><button type="button" onclick="deleteLessonAttachment(' +
            a.id +
            ')">Удалить</button></div>'
          );
        })
        .join('');
    } catch (e) {
      el.innerHTML =
        '<p class="small">Не удалось загрузить список вложений. Обновите страницу.</p>';
    }
  };
})(window);