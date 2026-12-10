const data=[
["Работа с CRM и качеством карточек","Проверяет дубли и историю; корректно фиксирует факт контакта, итог и следующую задачу."],
["Отбор и приоритизация компаний","Объясняет, почему компания подходит целевому профилю, и обосновывает приоритет."],
["Исследование компании и источники","Находит и называет источники; отличает подтверждённые сведения от неизвестного."],
["Гипотезы и вопросы","Формирует рабочие гипотезы, не выдаёт их за слова клиента; задаёт содержательные вопросы."],
["Поиск ЛПР и маршрут выхода","Определяет вероятные роли и несколько корректных путей к нужному собеседнику."],
["Разговор с посредником","Вежливо и ясно объясняет деловой повод, не использует обманные приёмы."],
["Первый разговор с ЛПР","Уверенно начинает разговор, формулирует повод и удерживает деловой диалог."],
["Первичная квалификация","Выясняет текущую ситуацию, управленческую задачу и интерес клиента вопросами."],
["Работа с реакциями и возражениями","Спокойно реагирует на отказ, занятость и сомнения; не спорит и не давит."],
["Повторные касания и сообщения","Продолжает диалог с учётом истории, содержания предыдущего контакта и следующего шага."],
["Назначение видеовстречи","Согласует конкретные дату, время, формат, тему и участников; отправляет подтверждение."],
["Передача встречи РОПу","Передаёт фактический контекст, интерес клиента, договорённости и открытые вопросы."]
];
const root=document.getElementById('criteria');
data.forEach((v,i)=>{const d=document.createElement('div');d.className='criteria';d.innerHTML=
`<div><div class="ct">${i+1}. ${v[0]}</div><div class="help">${v[1]}</div><div class="field"><label for="comment${i}">Наблюдение / комментарий</label><textarea id="comment${i}" placeholder="Конкретный пример из CRM, звонка или ролевой практики."></textarea></div></div>
<div class="field"><label for="score${i}">Баллы</label><select id="score${i}" class="points"><option value="0">0 — не выполняет</option><option value="1">1 — частично</option><option value="2">2 — самостоятельно</option></select><span class="note">Максимум 2 балла</span></div>`;root.appendChild(d);});
function update(){const n=[...document.querySelectorAll('.points')].reduce((s,e)=>s+Number(e.value),0);document.getElementById('total').textContent=n;document.getElementById('level').textContent=n>=21?'21–24: уверенное выполнение блока':n>=16?'16–20: рабочая база есть, нужны точечные доработки':n>=10?'10–15: требуется дополнительная практика':'0–9: требуется повторная отработка';}
document.addEventListener('change',e=>{if(e.target.classList.contains('points'))update();});
document.getElementById('date').value=new Date().toISOString().slice(0,10);
function clearForm(){if(!confirm('Очистить все заполненные поля и оценки?'))return;document.querySelectorAll('input,textarea,select').forEach(e=>{if(e.type==='checkbox'||e.type==='radio')e.checked=false;else if(e.id==='date')e.value=new Date().toISOString().slice(0,10);else e.value='';});document.querySelectorAll('.points').forEach(e=>e.value='0');update();}
update();
