document.getElementById('count').textContent=document.querySelectorAll('article').length;
const b=document.getElementById('toggle');let hidden=false;
b.addEventListener('click',()=>{hidden=!hidden;document.querySelectorAll('article .text').forEach(p=>p.hidden=hidden);b.textContent=hidden?'Показать описания':'Скрыть описания';});
