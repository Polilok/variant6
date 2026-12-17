const f=document.getElementById('f'),st=document.getElementById('status'),list=document.getElementById('list');
async function call(options){
  const r=await fetch('api-books.php',options);const d=await r.json();
  if(!r.ok||!d.ok)throw new Error(d.error||'Ошибка');return d;
}
async function send(body){
  try{st.textContent='Загрузка…';await call({method:'POST',headers:{'X-CSRF':f.dataset.csrf},body});await load();st.textContent='Готово';return true;}
  catch(e){st.textContent=e.message;return false;}
}
async function load(){
  st.textContent='Загрузка…';const {books}=await call();list.replaceChildren();
  for(const ev of books){const li=document.createElement('li'),b=document.createElement('button');li.textContent=`${ev.title} — ${ev.genre} `;b.textContent='Удалить';
    b.onclick=()=>{if(confirm('Удалить?'))send(new URLSearchParams({action:'delete',id:ev.id}));};li.append(b);list.append(li);}
  st.textContent=books.length?'':'Список пуст';
}
f.onsubmit=async e=>{e.preventDefault();if(await send(new FormData(f)))f.reset();};
load().catch(e=>st.textContent=e.message);
