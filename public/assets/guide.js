(function(){
 const progressGroups=[['dossier','dossierBar','dossierCount','Отмечено'],['practice','practiceBar','practiceCount','Выполнено'],['ready','readyBar','readyCount','Готовность:'],['objectionPractice','objectionPracticeBar','objectionPracticeCount','Выполнено'],['followPractice','followPracticeBar','followPracticeCount','Выполнено'],['qualificationPractice','qualificationPracticeBar','qualificationPracticeCount','Выполнено'],['hypothesisPractice','hypothesisPracticeBar','hypothesisPracticeCount','Выполнено'],['conversationPractice','conversationPracticeBar','conversationPracticeCount','Выполнено'],['handoffPractice','handoffPracticeBar','handoffPracticeCount','Выполнено'],['targetPractice','targetPracticeBar','targetPracticeCount','Выполнено'],['emailSequencePractice','emailSequencePracticeBar','emailSequencePracticeCount','Выполнено'],['meetingPractice','meetingPracticeBar','meetingPracticeCount','Выполнено']];
 const storageKey='insightpro_mpp_block1_progress_v1';
 function save(){try{const data={};document.querySelectorAll('input[type=checkbox]').forEach((el,i)=>data[i]=el.checked);localStorage.setItem(storageKey,JSON.stringify(data));}catch(e){}}
 function restore(){try{const data=JSON.parse(localStorage.getItem(storageKey)||'{}');document.querySelectorAll('input[type=checkbox]').forEach((el,i)=>{if(Object.prototype.hasOwnProperty.call(data,i))el.checked=!!data[i];});}catch(e){}}
 function updateAll(){progressGroups.forEach(([id,bar,count,label])=>{const root=document.getElementById(id),b=document.getElementById(bar),c=document.getElementById(count);if(!root||!b||!c)return;const ins=[...root.querySelectorAll('input[type=checkbox]')],n=ins.filter(x=>x.checked).length;b.style.width=(ins.length?n/ins.length*100:0)+'%';c.textContent=label+' '+n+' из '+ins.length;});}
 restore();document.querySelectorAll('input[type=checkbox]').forEach(el=>el.addEventListener('change',()=>{save();updateAll();}));updateAll();
 const reset=document.querySelector('button.secondary[onclick*="updateAll"]');if(reset){reset.removeAttribute('onclick');reset.addEventListener('click',()=>{document.querySelectorAll('input[type=checkbox]').forEach(x=>x.checked=false);save();updateAll();});}
 document.querySelectorAll('.copy-script').forEach(btn=>btn.addEventListener('click',async()=>{const clone=btn.parentElement.cloneNode(true);clone.querySelectorAll('button').forEach(x=>x.remove());const txt=clone.innerText.trim();try{await navigator.clipboard.writeText(txt);btn.textContent='Скопировано';setTimeout(()=>btn.textContent='Копировать',1300);}catch(e){btn.textContent='Не удалось';setTimeout(()=>btn.textContent='Копировать',1300);}}));
 const search=document.getElementById('guideSearch'),status=document.getElementById('searchStatus');
 function runSearch(){const q=(search.value||'').trim().toLowerCase();let shown=0;document.querySelectorAll('main section').forEach(sec=>{const match=!q||sec.innerText.toLowerCase().includes(q);sec.hidden=!match;if(match)shown++;});status.textContent=q?'Найдено разделов: '+shown:'Показаны все разделы';}
 if(search){search.addEventListener('input',runSearch);document.getElementById('clearSearch').addEventListener('click',()=>{search.value='';runSearch();search.focus();});}

 const reportButton=document.getElementById('downloadTrainingReport');
 if(reportButton){
   const dateField=document.getElementById('reportDate');
   if(dateField && !dateField.value){dateField.value=new Date().toISOString().slice(0,10);}
   reportButton.addEventListener('click',()=>{
     const employee=(document.getElementById('reportEmployee').value||'').trim();
     const reviewer=(document.getElementById('reportReviewer').value||'').trim();
     const reportDate=(document.getElementById('reportDate').value||'').trim();
     if(!employee||!reportDate){
       document.getElementById('reportStatus').textContent='Заполните ФИО менеджера и дату — они обязательны для отчёта.';
       (!employee?document.getElementById('reportEmployee'):document.getElementById('reportDate')).focus();
       return;
     }
     const groups=[...document.querySelectorAll('.checklist')].map((group,index)=>{
       const labels=[...group.querySelectorAll('label')];
       if(!labels.length)return null;
       const title=(group.closest('section')?.querySelector('h2,h3')?.innerText)||group.id||('Чек-лист '+(index+1));
       return {title,items:labels.map(label=>({text:label.innerText.trim(),done:!!label.querySelector('input[type=checkbox]')?.checked}))};
     }).filter(Boolean);
     const total=groups.reduce((n,g)=>n+g.items.length,0);
     const done=groups.reduce((n,g)=>n+g.items.filter(x=>x.done).length,0);
     const esc=s=>String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
     const list=groups.map(g=>`<section><h2>${esc(g.title)}</h2><p class="muted">Отмечено: ${g.items.filter(x=>x.done).length} из ${g.items.length}</p><ul>${g.items.map(x=>`<li class="${x.done?'done':'todo'}">${x.done?'☑':'☐'} ${esc(x.text)}</li>`).join('')}</ul></section>`).join('');
     const fields=[['Что получилось лучше всего',document.getElementById('reportStrong').value],['Что требует дополнительной практики',document.getElementById('reportQuestions').value],['Комментарий руководителя',document.getElementById('reportManager').value]].map(([k,v])=>`<section><h2>${esc(k)}</h2><p>${esc(v).replace(/\n/g,'<br>')||'Не заполнено'}</p></section>`).join('');
     const doc=`<!doctype html><html lang="ru"><head><meta charset="utf-8"><title>Отчёт по практическому руководству МПП</title><style>body{font:14px Arial,sans-serif;color:#17233b;line-height:1.45;margin:28px}h1{font-size:23px}h2{font-size:17px;border-bottom:1px solid #ccd5e2;padding-bottom:5px;margin-top:24px}.meta{background:#f2f5f9;padding:12px;border-radius:8px}.muted{color:#65738a}.done{color:#176b45}.todo{color:#8a5360}li{margin:5px 0}section{break-inside:avoid}.summary{font-size:16px;font-weight:bold}@media print{body{margin:14mm}}</style></head><body><h1>Отчёт по практической работе МПП INSIGHTPRO</h1><div class="meta"><p><b>Менеджер:</b> ${esc(employee)}<br><b>Руководитель / наставник:</b> ${esc(reviewer)||'Не указан'}<br><b>Дата:</b> ${esc(reportDate)}</p><p class="summary">Выполнено ${done} из ${total} пунктов (${total?Math.round(done/total*100):0}%).</p></div>${fields}<h1>Отметки по чек-листам</h1>${list}<p class="muted">Отчёт сформирован из отметок и ответов, сохранённых в браузере на момент формирования.</p><script>window.onload=()=>setTimeout(()=>window.print(),300);<\/script></body></html>`;
     const w=window.open('','_blank');
     if(!w){document.getElementById('reportStatus').textContent='Браузер заблокировал новое окно. Разрешите всплывающие окна для этой страницы и повторите.';return;}
     w.document.open();w.document.write(doc);w.document.close();
     document.getElementById('reportStatus').textContent='Отчёт сформирован. В окне печати выберите «Сохранить как PDF».';
   });
 }

 const links=[...document.querySelectorAll('nav a')];const sectionByLink=links.map(a=>document.getElementById(a.getAttribute('href').slice(1)));window.addEventListener('scroll',()=>{let idx=-1;sectionByLink.forEach((s,i)=>{if(s&&!s.hidden&&s.getBoundingClientRect().top<150)idx=i;});links.forEach((a,i)=>a.classList.toggle('active',i===idx));},{passive:true});
})();
