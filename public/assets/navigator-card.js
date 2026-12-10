(function (global) {
  const cfg = global.__NAVIGATOR__ || {};
  const debounceMs = 800;
  const fields = ['company', 'scale', 'need', 'cause', 'impact', 'shown', 'dm', 'open', 'next', 'note'];
  let timer = null;
  let dirty = false;
  let hydrating = false;

  function headers() {
    const h = { 'Content-Type': 'application/json', Accept: 'application/json' };
    if (cfg.csrfToken) {
      h['X-CSRF-Token'] = cfg.csrfToken;
    }
    return h;
  }

  function setStatus(text, ok) {
    const el = document.getElementById('crmSaveStatus');
    if (!el) {
      return;
    }
    el.textContent = text;
    el.style.color = ok === false ? '#ed263b' : '';
  }

  function collectCard() {
    const card = {};
    fields.forEach((id) => {
      const el = document.getElementById(id);
      card[id] = el ? el.value : '';
    });
    return card;
  }

  function applyCard(card) {
    hydrating = true;
    fields.forEach((id) => {
      const el = document.getElementById(id);
      if (el && card[id] != null) {
        el.value = String(card[id]);
      }
    });
    hydrating = false;
  }

  async function api(path, options) {
    const res = await fetch(path, options);
    if (!res.ok) {
      if (res.status === 403) {
        throw new Error('Сессия устарела. Обновите страницу.');
      }
      throw new Error((await res.text()) || res.statusText);
    }
    return res.json();
  }

  async function loadCard() {
    try {
      const data = await api('/api/navigator/card', { method: 'GET', credentials: 'same-origin' });
      applyCard(data.card || {});
    } catch (_e) {
      setStatus('Не удалось загрузить сохранённые данные', false);
    }
  }

  async function saveCard() {
    if (!dirty) {
      return;
    }
    dirty = false;
    setStatus('Сохранение…');
    try {
      await api('/api/navigator/card', {
        method: 'PUT',
        credentials: 'same-origin',
        headers: headers(),
        body: JSON.stringify({ card: collectCard(), _csrf_token: cfg.csrfToken }),
      });
      setStatus('Сохранено');
    } catch (_e) {
      dirty = true;
      setStatus('Не удалось сохранить', false);
    }
  }

  function queueSave() {
    if (hydrating) {
      return;
    }
    dirty = true;
    clearTimeout(timer);
    timer = setTimeout(saveCard, debounceMs);
  }

  function bind() {
    const record = document.getElementById('record');
    if (!record) {
      return;
    }
    record.addEventListener('input', (e) => {
      const t = e.target;
      if (t && t.id && fields.includes(t.id)) {
        queueSave();
      }
    });
    const makeNoteOrig = global.makeNote;
    if (typeof makeNoteOrig === 'function') {
      global.makeNote = function () {
        makeNoteOrig();
        queueSave();
      };
    }
  }

  document.addEventListener('DOMContentLoaded', () => {
    bind();
    loadCard();
  });
})(window);