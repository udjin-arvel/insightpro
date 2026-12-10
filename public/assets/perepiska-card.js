(function (global) {
  const cfg = global.__PEREPISKA__ || {};
  const debounceMs = 800;
  const fields = [
    'client',
    'clientCompany',
    'sender',
    'channel',
    'industry',
    'role',
    'time1',
    'time2',
    'meetingTool',
    'phone',
    'companyContext',
    'pain',
  ];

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
    const el = document.getElementById('perepiskaSaveStatus');
    if (!el) {
      return;
    }
    el.textContent = text;
    el.style.color = ok === false ? '#d94c58' : '';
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
      if (!el) {
        return;
      }
      if (card[id] != null) {
        el.value = String(card[id]);
      }
    });
    hydrating = false;
    if (typeof global.renderMessages === 'function') {
      global.renderMessages();
    }
  }

  function clearFields() {
    hydrating = true;
    fields.forEach((id) => {
      const el = document.getElementById(id);
      if (el) {
        el.value = '';
      }
    });
    hydrating = false;
    if (typeof global.renderMessages === 'function') {
      global.renderMessages();
    }
  }

  global.applyPerepiskaClear = function () {
    clearFields();
    if (cfg.loggedIn) {
      dirty = true;
      saveCard(true);
    } else {
      setStatus('');
    }
  };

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
    if (!cfg.loggedIn) {
      return;
    }
    try {
      const data = await api('/api/perepiska/card', { method: 'GET', credentials: 'same-origin' });
      const card = data.card || {};
      const hasData = Object.values(card).some((v) => v !== '' && v != null);
      if (hasData) {
        applyCard(card);
        setStatus('');
      }
    } catch (_e) {
      setStatus('Не удалось загрузить сохранённые данные', false);
    }
  }

  async function saveCard(force) {
    if (!cfg.loggedIn) {
      return;
    }
    if (!force && !dirty) {
      return;
    }
    dirty = false;
    setStatus('Сохранение…');
    try {
      await api('/api/perepiska/card', {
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
    if (!cfg.loggedIn || hydrating) {
      return;
    }
    dirty = true;
    clearTimeout(timer);
    timer = setTimeout(saveCard, debounceMs);
  }

  function bind() {
    const panel = document.getElementById('perepiskaSetup');
    if (!panel) {
      return;
    }
    panel.addEventListener('input', (e) => {
      const t = e.target;
      if (!t || !t.id) {
        return;
      }
      if (fields.includes(t.id)) {
        queueSave();
      }
    });
    panel.addEventListener('change', (e) => {
      const t = e.target;
      if (!t || !t.id) {
        return;
      }
      if (fields.includes(t.id)) {
        queueSave();
      }
    });
  }

  document.addEventListener('DOMContentLoaded', () => {
    bind();
    loadCard();
    if (cfg.loggedIn) {
      const hint = document.querySelector('#setup .card > p.muted');
      if (hint) {
        hint.textContent =
          'Для авторизованных пользователей данные сохраняются в аккаунте; готовые сообщения обновляются при вводе.';
      }
    }
  });
})(window);