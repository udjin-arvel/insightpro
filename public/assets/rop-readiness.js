const data=[
["Понимание КВАНТ и ценности продукта","Объясняет продукт и проблему руководителя своими словами."],
["Состав предложения и внедрение","Различает платформу, коммуникатор и внедрение с сопровождением."],
["Целевая аудитория и её проблемы","Видит признаки потребности, умеет задавать уточняющие вопросы."],
["Различие между КВАНТ и CRM","Правильно объясняет назначение каждого инструмента."],
["Цель первого контакта","Ориентируется на выявление интереса и назначение следующего шага."],
["Обязанности и ежедневная работа МПП","Может описать свою последовательность действий."],
["Правила касаний и работа в CRM","Понимает фиксацию контактов, дальнейшие касания и правило 14 касаний."],
["Владение рабочими инструментами","Может выполнить базовые действия или точно обозначить технический блокер."],
["Задачи и отчётность в КВАНТ","Находит задачу, понимает срок, фиксирует результат и вопросы."],
["Самостоятельность и готовность учиться","Отвечает предметно, признаёт пробелы и принимает обратную связь."]
];
const root=document.getElementById('criteria');
data.forEach((v,i)=>{const d=document.createElement('div');d.className='criteria';d.innerHTML=
`<div><div class="ct">${i+1}. ${v[0]}</div><div class="help">${v[1]}</div><div class="field"><label for="comment${i}">Наблюдение / комментарий</label><textarea id="comment${i}" placeholder="Что конкретно услышали или увидели?"></textarea></div></div>
<div class="field"><label for="score${i}">Баллы</label><select id="score${i}" class="points"><option value="0">0 — не понимает</option><option value="1">1 — частично</option><option value="2">2 — уверенно</option></select><span class="note">Максимум 2 балла</span></div>`;root.appendChild(d);});
function update(){const n=[...document.querySelectorAll('.points')].reduce((s,e)=>s+Number(e.value),0);document.getElementById('total').textContent=n;document.getElementById('level').textContent=n>=17?'17–20: готов по сумме баллов':n>=13?'13–16: условно готов, нужны доработки':'0–12: требуется дополнительная подготовка';}
document.addEventListener('change',e=>{if(e.target.classList.contains('points'))update();});
document.getElementById('date').value=new Date().toISOString().slice(0,10);
function clearForm(){if(!confirm('Очистить все заполненные поля и оценки?'))return;document.querySelectorAll('input,textarea,select').forEach(e=>{if(e.type==='checkbox'||e.type==='radio')e.checked=false;else if(e.id==='date')e.value=new Date().toISOString().slice(0,10);else e.value='';});document.querySelectorAll('.points').forEach(e=>e.value='0');update();}
update();
