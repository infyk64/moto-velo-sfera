(()=>{
 const $=s=>document.querySelector(s), all=s=>document.querySelectorAll(s)
 $('.filters')?.addEventListener('formdata',e=>{
  for(const [k,v] of [...e.formData]) if(!v || (k==='product_cat' && v==='0')) e.formData.delete(k)
 })
 const img=$('#enlarge img'), variant=$('#variant'), choice=$('#choice')
 $('#enlarge')?.addEventListener('click',()=>{
  $('#zoom img').src=img.src
  $('#zoom').showModal()
 })
 all('[data-photo]').forEach(b=>b.onclick=()=>img.src=b.dataset.photo)
 if(variant && choice){
  variant.onchange=()=>{
   const [label,url,price,status]=JSON.parse(variant.selectedOptions[0].dataset.info)
   img.src=url
   $('#cost').innerHTML=price
   $('#stock').textContent=status
   choice.textContent=label+' ↑'
  }
  if([...variant.options].some(o=>o.value===choice.dataset.current)) variant.value=choice.dataset.current
  variant.onchange()
 }
 const dialog=$('#saved')
 if(!dialog)return
 const labels={cmp:'Сравнение',fav:'Избранное'}
 let lists={fav:[],cmp:[]}
 try{for(const key in lists){
  const data=JSON.parse(localStorage.getItem('mvs-'+key))
  if(Array.isArray(data))lists[key]=data.filter(x=>x?.spec && new URL(x.url).origin===location.origin)
 }}catch{}
 function refresh(){
  $('.saved-bar').hidden=!lists.fav.length&&!lists.cmp.length
  all('[data-show]').forEach(b=>{
   const k=b.dataset.show
   b.textContent=labels[k]+' · '+lists[k].length
  })
  all('[data-set]').forEach(b=>{
   const k=b.dataset.set, item=JSON.parse(b.parentElement.dataset.machine)
   const active=lists[k].some(x=>x.id===item.id)
   b.setAttribute('aria-pressed',active)
   b.textContent=k==='fav'?(active?'♥ В избранном':'♡ В избранное'):(active?'✓ В сравнении':'Сравнить')
  })
 }
 function toggle(k,item){
  const list=lists[k], i=list.findIndex(x=>x.id===item.id)
  if(i>=0)list.splice(i,1)
  else list.push(item)
  try{localStorage.setItem('mvs-'+k,JSON.stringify(list))}catch{}
  refresh()
 }
 function show(k){
  const list=lists[k],box=dialog.querySelector('div')
  dialog.querySelector('h2').textContent=labels[k]
  box.replaceChildren()
  if(!list.length)box.textContent='Список пуст'
  else{
   const table=document.createElement('table'),head=table.insertRow()
   box.append(table)
   head.insertCell().textContent='Модель'
   for(const item of list){
    const c=head.insertCell(),a=document.createElement('a'),b=document.createElement('button')
    a.textContent=item.name;a.href=item.url;b.textContent='Удалить'
    b.onclick=()=>{toggle(k,item);show(k)}
    c.append(a,b)
   }
   for(const name of new Set(list.flatMap(x=>Object.keys(x.spec)))){
    const row=table.insertRow()
    row.insertCell().textContent=name
    for(const x of list)row.insertCell().textContent=x.spec[name]??'—'
   }
  }
  if(!dialog.open)dialog.showModal()
 }
 all('[data-set]').forEach(b=>b.onclick=()=>toggle(b.dataset.set,JSON.parse(b.parentElement.dataset.machine)))
 all('[data-show]').forEach(b=>b.onclick=()=>show(b.dataset.show))
 refresh()
})()
