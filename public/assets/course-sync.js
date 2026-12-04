(function (global) {
  const cfg = global.__COURSE__ || {};
  const debounceMs = 800;
  let timers = {};
  let dirtyLessons = new Set();
  let profileDirty = false;

  function headers() {
    const h = { 'Content-Type': 'application/json', Accept: 'application/json' };
    if (cfg.csrfToken) {
      h['X-CSRF-Token'] = cfg.csrfToken;
    }
    return h;
  }

  async function api(path, options) {
    const res = await fetch(path, options);
    if (!res.ok) {
      const text = await res.text();
      if (res.status === 403) {
        throw new Error('Сессия устарела. Обновите страницу курса и попробуйте снова.');
      }
      throw new Error(text || res.statusText);
    }
    return res.json();
  }

  async function loadState() {
    const data = await api('/api/course/state', { method: 'GET', credentials: 'same-origin' });
    const saved = data.saved || {};
    if (typeof global.saved === 'object' && global.saved !== null) {
      Object.keys(saved).forEach((k) => {
        global.saved[k] = saved[k];
      });
    }
    return saved;
  }

  function queueLessonSave(lessonId) {
    dirtyLessons.add(lessonId);
    clearTimeout(timers['l' + lessonId]);
    timers['l' + lessonId] = setTimeout(() => flushLesson(lessonId), debounceMs);
  }

  async function flushLesson(lessonId) {
    if (!dirtyLessons.has(lessonId)) return;
    dirtyLessons.delete(lessonId);
    const key = String(lessonId);
    const state = global.saved?.[lessonId] ?? global.saved?.[key];
    if (!state) return;
    await api('/api/course/lessons/' + lessonId, {
      method: 'PUT',
      credentials: 'same-origin',
      headers: headers(),
      body: JSON.stringify({ state, _csrf_token: cfg.csrfToken }),
    });
  }

  function queueProfileSave() {
    profileDirty = true;
    clearTimeout(timers.profile);
    timers.profile = setTimeout(flushProfile, debounceMs);
  }

  async function flushProfile() {
    if (!profileDirty) return;
    profileDirty = false;
    const p = global.saved?._profile;
    if (!p) return;
    await api('/api/course/profile', {
      method: 'PUT',
      credentials: 'same-origin',
      headers: headers(),
      body: JSON.stringify({
        profile: { name: p.name || '', taskRef: p.taskRef || '' },
        _csrf_token: cfg.csrfToken,
      }),
    });
  }

  function scheduleSave() {
    const current = global.current;
    if (typeof current === 'number') {
      queueLessonSave(current);
    }
    if (global.saved && global.saved._profile) {
      queueProfileSave();
    }
  }

  async function flushAll() {
    const ids = Array.from(dirtyLessons);
    await Promise.all(ids.map((id) => flushLesson(id)));
    await flushProfile();
  }

  global.InsightCourseSync = {
    loadState,
    scheduleSave,
    flushAll,
    flushLesson,
    queueLessonSave,
    queueProfileSave,
  };

  global.addEventListener('beforeunload', function () {
    scheduleSave();
  });
})(window);