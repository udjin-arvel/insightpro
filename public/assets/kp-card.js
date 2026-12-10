(function (global) {
  const cfg = global.__KP__ || {};
  const debounceMs = 800;
  const fields = [
    'company',
    'contact',
    'manager',
    'date',
    'pain',
    'goal',
    'tariff',
    'staff',
    'period',
    'customPrice',
    'supportMonths',
    'servicesPrice',
    'services',
    'stages',
    'timing',
    'agreements',
    'payment',
    'next',
    'notes',
  ];

  const defaultStages = `Диагностика текущей системы управления
Проектирование ОФС, ОКР, обязанностей и показателей
Согласование приоритетных процессов и регламентов
Настройка КВАНТ и распределение доступов
Обучение команды и запуск работы в системе
Контроль первых результатов и корректировка`;

  const defaults = {
    company: '',
    contact: '',
    manager: '',
    date: '',
    pain: '',
    goal: '',
    tariff: 'advanced',
    staff: '10',
    period: '12',
    customPrice: '',
    supportMonths: '1',
    servicesPrice: '0',
    services: '',
    stages: defaultStages,
    timing: '',
    agreements: '',
    payment: '',
    next: '',
    notes: '',
    support: false,
  };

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
    const el = document.getElementById('kpSaveStatus');
    if (!el) {
      return;
    }
    el.textContent = text;
    el.style.color = ok === false ? '#f21c28' : '';
  }

  function todayIso() {
    return new Date().toISOString().slice(0, 10);
  }

  function collectCard() {
    const card = {};
    fields.forEach((id) => {
      const el = document.getElementById(id);
      card[id] = el ? el.value : '';
    });
    const supportEl = document.getElementById('support');
    card.support = supportEl ? supportEl.checked : false;
    return card;
  }

  function applyCard(card) {
    hydrating = true;
    fields.forEach((id) => {
      const el = document.getElementById(id);
      if (!el) {
        return;
      }
      if (card[id] != null && String(card[id]) !== '') {
        el.value = String(card[id]);
      }
    });
    const supportEl = document.getElementById('support');
    if (supportEl) {
      supportEl.checked = Boolean(card.support);
    }
    hydrating = false;
    if (typeof global.update === 'function') {
      global.update();
    }
  }

  function applyDefaults(saveAfter) {
    hydrating = true;
    const values = { ...defaults, date: todayIso() };
    fields.forEach((id) => {
      const el = document.getElementById(id);
      if (el) {
        el.value = values[id] ?? '';
      }
    });
    const supportEl = document.getElementById('support');
    if (supportEl) {
      supportEl.checked = false;
    }
    hydrating = false;
    if (typeof global.update === 'function') {
      global.update();
    }
    if (saveAfter && cfg.loggedIn) {
      dirty = true;
      saveCard();
    } else {
      setStatus('');
    }
  }

  global.applyKpDefaults = applyDefaults;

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
      const data = await api('/api/kp/card', { method: 'GET', credentials: 'same-origin' });
      const card = data.card || {};
      const hasData = Object.values(card).some((v) => v !== '' && v !== false && v != null);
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
      await api('/api/kp/card', {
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
    const panel = document.querySelector('.formpanel');
    if (!panel) {
      return;
    }
    panel.addEventListener('input', (e) => {
      const t = e.target;
      if (!t || !t.id) {
        return;
      }
      if (fields.includes(t.id) || t.id === 'support') {
        queueSave();
      }
    });
    panel.addEventListener('change', (e) => {
      const t = e.target;
      if (!t || !t.id) {
        return;
      }
      if (fields.includes(t.id) || t.id === 'support') {
        queueSave();
      }
    });
  }

  global.saveKpNow = function () {
    if (!cfg.loggedIn) {
      return;
    }
    clearTimeout(timer);
    dirty = true;
    saveCard(true);
  };

  document.addEventListener('DOMContentLoaded', () => {
    bind();
    loadCard();
  });
})(window);