(function (global) {
  const origSync = global.syncCurrentLessonInputs;
  if (typeof origSync === 'function') {
    global.syncCurrentLessonInputs = function (lessonIndex) {
      origSync(lessonIndex);
      const state = global.saved?.[lessonIndex];
      if (!state) return;
      state.answerPrompts = state.answerPrompts || {};
      document.querySelectorAll('#content .answer-entry').forEach((box) => {
        const key = box.dataset.answerKey;
        if (key) {
          state.answerPrompts[key] = box.dataset.answerPrompt || '';
        }
      });
      global.saved[lessonIndex] = state;
    };
  }

  function currentLessonId() {
    if (typeof global.getCurrentLessonIndex === 'function') {
      return global.getCurrentLessonIndex();
    }
    return undefined;
  }

  function reportUrl(lessonId) {
    return '/api/course/lessons/' + lessonId + '/report';
  }

  function filenameFromDisposition(header) {
    if (!header) {
      return 'lesson-report.html';
    }
    const star = /filename\*=UTF-8''([^;\s]+)/i.exec(header);
    if (star) {
      try {
        return decodeURIComponent(star[1]);
      } catch (e) {
        return star[1];
      }
    }
    const plain = /filename="([^"]+)"/i.exec(header);
    if (plain) {
      return plain[1];
    }
    return 'lesson-report.html';
  }

  async function saveLessonBeforeReport(lessonId) {
    if (typeof global.syncCurrentLessonInputs === 'function') {
      global.syncCurrentLessonInputs(lessonId);
    }
    const sync = global.InsightCourseSync;
    if (!sync) {
      return;
    }
    if (typeof sync.queueLessonSave === 'function') {
      sync.queueLessonSave(lessonId);
    }
    if (typeof sync.flushLesson === 'function') {
      await sync.flushLesson(lessonId);
    } else if (typeof sync.flushAll === 'function') {
      await sync.flushAll();
    }
  }

  async function fetchReportBlob(lessonId) {
    const res = await fetch(reportUrl(lessonId), { method: 'GET', credentials: 'same-origin' });
    if (!res.ok) {
      const text = await res.text();
      throw new Error(text || res.statusText || 'Не удалось сформировать отчёт');
    }
    const blob = await res.blob();
    const filename = filenameFromDisposition(res.headers.get('Content-Disposition'));
    return { blob, filename };
  }

  function triggerBlobDownload(blob, filename) {
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = filename;
    document.body.appendChild(a);
    a.click();
    a.remove();
    setTimeout(() => URL.revokeObjectURL(url), 30000);
  }

  global.downloadLessonReport = async function () {
    const lessonId = currentLessonId();
    if (typeof lessonId !== 'number') {
      const el = document.getElementById('lessonSaveStatus');
      if (el) {
        el.textContent = 'Откройте урок и заполните ответы, затем повторите скачивание.';
      }
      return;
    }
    const statusEl = document.getElementById('lessonSaveStatus');
    try {
      if (statusEl) {
        statusEl.textContent = 'Сохраняем ответы и формируем отчёт…';
      }
      await saveLessonBeforeReport(lessonId);
      const { blob, filename } = await fetchReportBlob(lessonId);
      triggerBlobDownload(blob, filename);
      if (statusEl) {
        statusEl.textContent = 'Отчёт скачан: ' + filename;
      }
    } catch (e) {
      if (statusEl) {
        statusEl.textContent =
          e && e.message
            ? e.message
            : 'Не удалось сохранить ответы или скачать отчёт. Попробуйте «Сохранить ответы».';
      }
    }
  };

  global.printLessonReport = async function () {
    const lessonId = currentLessonId();
    if (typeof lessonId !== 'number') {
      return;
    }
    try {
      await saveLessonBeforeReport(lessonId);
      const { blob, filename } = await fetchReportBlob(lessonId);
      const url = URL.createObjectURL(blob);
      const w = window.open(url, '_blank');
      if (!w) {
        triggerBlobDownload(blob, filename);
        const el = document.getElementById('lessonSaveStatus');
        if (el) {
          el.textContent =
            'HTML-отчёт скачан. Откройте файл и выберите Печать → Сохранить как PDF.';
        }
        setTimeout(() => URL.revokeObjectURL(url), 30000);
        return;
      }
      w.addEventListener('load', () => {
        try {
          w.focus();
          w.print();
        } catch (err) {
          /* ignore */
        }
      });
      const el = document.getElementById('lessonSaveStatus');
      if (el) {
        el.textContent =
          'Отчёт открыт для печати. Выберите «Сохранить как PDF», если нужен PDF.';
      }
      setTimeout(() => URL.revokeObjectURL(url), 120000);
    } catch (e) {
      await global.downloadLessonReport();
    }
  };
})(window);