function rub(v){return new Intl.NumberFormat('ru-RU',{style:'currency',currency:'RUB',maximumFractionDigits:0}).format(Number.isFinite(v)?v:0)}
function val(id){const el=document.getElementById(id);return Math.max(0,Number(el.value)||0)}
function calculateMPP(){
 const plan=val('calcPlan'), users=val('calcUsers'), newClients=val('calcNew'), renewClients=val('calcRenew');
 const packagePrice=val('calcPackage'), newOD=val('calcNewOD'), renewOD=val('calcRenewOD');
 const cost=Math.min(100,val('calcCost'))/100, newRate=val('calcNewRate')/100, repeatRate=val('calcRepeatRate')/100;
 const salary=val('calcSalary'), meetings=val('calcMeetings');
 const newSub=newClients*users*plan, renewSub=renewClients*users*plan;
 const newODRevenue=newOD*packagePrice, renewODRevenue=renewOD*packagePrice;
 const newRevenue=newSub+newODRevenue, repeatRevenue=renewSub+renewODRevenue, revenue=newRevenue+repeatRevenue;
 const marginFactor=1-cost, newCommission=newRevenue*marginFactor*newRate, repeatCommission=repeatRevenue*marginFactor*repeatRate;
 const commission=newCommission+repeatCommission, fixed=meetings>=20?salary:0, total=fixed+commission;
 document.getElementById('outRevenue').textContent=rub(revenue);
 document.getElementById('outCommission').textContent=rub(commission);
 document.getElementById('outIncome').textContent=rub(total);
 document.getElementById('calcBreakdown').innerHTML='<b>Расшифровка расчёта</b><br>Новые подписки: '+rub(newSub)+' · комиссия '+rub(newSub*marginFactor*newRate)+'<br>Продления подписок: '+rub(renewSub)+' · комиссия '+rub(renewSub*marginFactor*repeatRate)+'<br>Новые договоры внедрения: '+rub(newODRevenue)+' · комиссия '+rub(newODRevenue*marginFactor*newRate)+'<br>Повторные договоры внедрения: '+rub(renewODRevenue)+' · комиссия '+rub(renewODRevenue*marginFactor*repeatRate)+'<br>Себестоимость по модели: '+rub(revenue*cost)+'<br>Оклад: '+(meetings>=20?rub(salary):'не добавлен — меньше 20 видеовстреч')+'<br><b>Итого переменная часть: '+rub(commission)+'</b>';
}
document.querySelectorAll('#calculator input,#calculator select').forEach(el=>el.addEventListener('input',calculateMPP));
calculateMPP();


const key='insightpro_mpp_day1_checks';
const checklistGroups=['#checks','#toolchecks','#kvantchecks'];
checklistGroups.forEach((selector)=>{
 const boxes=[...document.querySelectorAll(selector+' input[type="checkbox"]')];
 const storeKey=key+selector;
 try{const saved=JSON.parse(localStorage.getItem(storeKey)||'[]');boxes.forEach((b,i)=>b.checked=!!saved[i]);}catch(e){}
 boxes.forEach(b=>b.addEventListener('change',()=>localStorage.setItem(storeKey,JSON.stringify(boxes.map(x=>x.checked)))));
});
const answerFields=[...document.querySelectorAll('textarea')];
try{const savedAnswers=JSON.parse(localStorage.getItem(key+'_answers')||'{}');answerFields.forEach((el,i)=>{const k=el.id||el.dataset.question||('textarea_'+i);if(savedAnswers[k]!==undefined)el.value=savedAnswers[k];});}catch(e){}
answerFields.forEach((el,i)=>el.addEventListener('input',()=>{
 try{const data=JSON.parse(localStorage.getItem(key+'_answers')||'{}');const k=el.id||el.dataset.question||('textarea_'+i);data[k]=el.value;localStorage.setItem(key+'_answers',JSON.stringify(data));}catch(e){}
}));
const textInputs=[...document.querySelectorAll('#reportName,#reportDate')];
try{const savedMeta=JSON.parse(localStorage.getItem(key+'_meta')||'{}');textInputs.forEach(el=>{if(savedMeta[el.id])el.value=savedMeta[el.id];});}catch(e){}
textInputs.forEach(el=>el.addEventListener('input',()=>{try{const d=JSON.parse(localStorage.getItem(key+'_meta')||'{}');d[el.id]=el.value;localStorage.setItem(key+'_meta',JSON.stringify(d));}catch(e){}}));
document.querySelectorAll('.quiz input[type="radio"]').forEach(el=>{
 try{const savedQuiz=JSON.parse(localStorage.getItem(key+'_quiz')||'{}');if(savedQuiz[el.name]===el.value)el.checked=true;}catch(e){}
 el.addEventListener('change',()=>{try{const d=JSON.parse(localStorage.getItem(key+'_quiz')||'{}');d[el.name]=el.value;localStorage.setItem(key+'_quiz',JSON.stringify(d));}catch(e){}});
});
const testKey={q1:'b',q2:'c',q3:'b',q4:'c',q5:'a',q6:'b',q7:'a',q8:'b',q9:'c',q10:'a',q11:'b',q12:'c'};
const testTitles={q1:'Назначение КВАНТ',q2:'Кому звоним',q3:'Цель первого звонка',q4:'Клиент уже использует Битрикс',q5:'Фиксация касания',q6:'Правило 14 касаний',q7:'Целевая компания',q8:'Состав предложения',q9:'Нестандартные условия',q10:'Действия после касания',q11:'Отчёт по задаче в КВАНТ',q12:'Главная задача первого дня'};
function grade(){let n=0,answered=0;for(const [q,a] of Object.entries(testKey)){const v=document.querySelector('input[name="'+q+'"]:checked');if(v){answered++;if(v.value===a)n++;}}const total=Object.keys(testKey).length;document.getElementById('result').textContent='Результат: '+n+' из '+total+'. Отвечено: '+answered+' из '+total+'. '+(answered<total?'Заверши тест: есть вопросы без ответа.':n>=10?'Хорошее усвоение материала. На встрече разберите ошибки и практические ответы.':n>=7?'Основы усвоены частично. Рекомендуется повторить темы с ошибками.':'Нужно повторно изучить основные разделы и пройти разбор с руководителем.');return {score:n,total,answered,details:Object.entries(testKey).map(([q,a])=>{const v=document.querySelector('input[name="'+q+'"]:checked');return {title:testTitles[q],selected:v?((v.closest('label')||{}).innerText||v.value).trim():'Нет ответа',correct:!!v&&v.value===a};})};}
function esc(s){return String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));}
function downloadTrainingReport(){
 const name=document.getElementById('reportName').value.trim()||'Не указано';
 const date=document.getElementById('reportDate').value||new Date().toLocaleDateString('ru-RU');
 const test=grade();
 const answers=[...document.querySelectorAll('textarea')].map((el,i)=>{const task=el.closest('.task');const label=task?.querySelector('label b, p b, label')?.innerText||el.dataset.question||('Поле '+(i+1));return {label:el.dataset.question||label.trim(),value:el.value.trim()||'Не заполнено'};});
 const groups=[['Проверка доступов',document.querySelectorAll('#toolchecks input')],['Обучение КВАНТ',document.querySelectorAll('#kvantchecks input')],['Практика первого дня',document.querySelectorAll('#checks input')]];
 const checks=groups.map(([title,nodes])=>({title,items:[...nodes].map(x=>({label:x.parentElement.innerText.trim(),done:x.checked}))}));
 const escText=txt=>esc(txt).replace(/\n/g,'<br>');
 const testHtml=test.details.map((d,i)=>`<tr><td>${i+1}. ${esc(d.title)}</td><td>${esc(d.selected)}</td><td>${d.correct?'Верно':'Ошибка / нет ответа'}</td></tr>`).join('');
 const answerHtml=answers.map(a=>`<section><h3>${esc(a.label)}</h3><p>${escText(a.value)}</p></section>`).join('');
 const checkHtml=checks.map(g=>`<h3>${esc(g.title)}</h3><ul>${g.items.map(x=>`<li>${x.done?'☑':'☐'} ${esc(x.label)}</li>`).join('')}</ul>`).join('');
 const page=`<!doctype html><html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Отчёт первого дня — ${esc(name)}</title><style>body{font:15px/1.6 Arial,sans-serif;color:#1d2b36;max-width:900px;margin:32px auto;padding:0 20px}h1,h2{color:#132b3b}h1{border-bottom:3px solid #27618c;padding-bottom:12px}.meta,.box{background:#f1f6f9;padding:14px;border-radius:10px;margin:14px 0}section{border-bottom:1px solid #e1e8ed;padding:8px 0}h3{font-size:16px;margin-bottom:4px}table{width:100%;border-collapse:collapse}td,th{padding:9px;border:1px solid #dce4ea;text-align:left}small{color:#687987}.pdf-toolbar{position:sticky;top:0;background:#fff;padding:12px 0;border-bottom:1px solid #dce4ea;margin-bottom:18px}.pdf-toolbar button{background:#173d59;color:#fff;border:0;border-radius:7px;padding:11px 18px;font-size:15px;cursor:pointer}@page{size:A4;margin:16mm}@media print{body{margin:0;padding:0;max-width:none}.pdf-toolbar{display:none}tr,section,.meta,.box{break-inside:avoid}h2{break-after:avoid}}</style></head><body><div class="pdf-toolbar"><button onclick="window.print()">Сохранить как PDF / Печать</button> <span>В диалоге печати выбери «Сохранить как PDF».</span></div><h1>Отчёт по обучению МПП — первый день</h1><div class="meta"><b>Менеджер:</b> ${esc(name)}<br><b>Дата:</b> ${esc(date)}<br><b>Программа:</b> INSIGHTPRO · КВАНТ</div><h2>1. Результат тестирования</h2><div class="box"><b>Баллы: ${test.score} из ${test.total}</b><br>Отвечено: ${test.answered} из ${test.total}<br><small>Результат показывает усвоение материала и используется как основа для предметного разбора с руководителем. Это не автоматическое кадровое решение.</small></div><table><thead><tr><th>Вопрос</th><th>Ответ менеджера</th><th>Результат</th></tr></thead><tbody>${testHtml}</tbody></table><h2>2. Практические ответы и понимание работы</h2>${answerHtml}<h2>3. Проверка готовности и выполненные действия</h2>${checkHtml}<h2>4. Материалы для встречи с руководителем</h2><p>По этому отчёту руководитель продаж может обсудить понимание продукта, целевой аудитории, обязанностей, ежедневных действий, работы в CRM и КВАНТ, проверить готовность доступов и определить следующий шаг обучения.</p><p><b>Следующий шаг:</b> прикрепить этот отчёт к итоговой задаче первого дня в КВАНТ и обсудить его на назначенной встрече.</p><small>Отчёт сформирован локально в браузере из ответов менеджера. Данные не отправляются автоматически.</small></body></html>`;
 const reportWindow=window.open('','_blank');if(!reportWindow){document.getElementById('downloadStatus').textContent='Браузер заблокировал новое окно. Разреши всплывающие окна для этой страницы и нажми кнопку ещё раз.';return;}reportWindow.document.open();reportWindow.document.write(page);reportWindow.document.close();document.getElementById('downloadStatus').textContent='Отчёт открыт в отдельном окне. Нажми «Сохранить как PDF» и выбери сохранение PDF-файла, затем прикрепи его к итоговой задаче в КВАНТ.';
}const dateField=document.getElementById('reportDate');if(dateField&&!dateField.value)dateField.value=new Date().toISOString().slice(0,10);const bar=document.getElementById('bar');window.addEventListener('scroll',()=>{let m=document.documentElement.scrollHeight-innerHeight;bar.style.width=(m?scrollY/m*100:0)+'%'});const nav=[...document.querySelectorAll('.nav a')];const obs=new IntersectionObserver(es=>es.forEach(e=>{if(e.isIntersecting)nav.forEach(a=>a.classList.toggle('active',a.hash==='#'+e.target.id))}),{rootMargin:'-20% 0px -70% 0px'});document.querySelectorAll('article section').forEach(s=>obs.observe(s));
