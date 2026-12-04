(async function () {
  const status = document.getElementById('courseSyncStatus');
  try {
    if (window.InsightCourseSync) {
      await window.InsightCourseSync.loadState();
    }
    if (status) {
      status.textContent = 'Прогресс и ответы сохраняются в учётном кабинете.';
    }
  } catch (e) {
    if (status) {
      status.textContent = 'Не удалось загрузить сохранённые данные. Обновите страницу или войдите снова.';
    }
  }

  if (typeof renderNav === 'function') renderNav();
  if (typeof renderProgress === 'function') renderProgress();
  if (typeof renderDay === 'function') renderDay();
})();