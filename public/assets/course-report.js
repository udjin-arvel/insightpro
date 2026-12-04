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

  function reportUrl(lessonId) {
    return '/api/course/lessons/' + lessonId + '/report';
  }

  global.downloadLessonReport = async function () {
    const lessonId = global.current;
    if (typeof lessonId !== 'number') return;
    if (typeof global.syncCurrentLessonInputs === 'function') {
      global.syncCurrentLessonInputs(lessonId);
    }
    try {
      if (global.InsightCourseSync && global.InsightCourseSync.flushLesson) {
        await global.InsightCourseSync.flushLesson(lessonId);
      } else if (global.InsightCourseSync && global.InsightCourseSync.flushAll) {
        await global.InsightCourseSync.flushAll();
      }
    } catch (e) {
      const el = document.getElementById('lessonSaveStatus');
      if (el) {
        el.textContent = 'Не удалось сохранить ответы перед отчётом. Попробуйте «Сохранить ответы».';
      }
      return;
    }
    global.location.href = reportUrl(lessonId);
  };

  global.printLessonReport = async function () {
    const lessonId = global.current;
    if (typeof lessonId !== 'number') return;
    await global.downloadLessonReport();
    const el = document.getElementById('lessonSaveStatus');
    if (el) {
      el.textContent =
        'HTML-отчёт скачан с сервера. Откройте файл и выберите Печать → Сохранить как PDF.';
    }
  };
})(window);