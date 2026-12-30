(() => {
 let dismiss = null, reposition = null;
 const close = () => dismiss?.();
 document.addEventListener('pointerdown', e => {
   if (!e.target.closest('.mv-picker,.mv-options')) close();
 });
 window.addEventListener('resize', close);
 document.addEventListener('scroll',e=>{
   if (!e.target.classList?.contains('mv-options')) reposition?.();
 },true);
 const fields = '.mvs-form select,.mvs-selector select,.filters select,.woocommerce-ordering select,select#variant';
 document.querySelectorAll(fields).forEach((s,i)=>{
   if(s.multiple || s.size>1) return;
   const btn=document.createElement('button'), menu=document.createElement('div');
   btn.type='button';
   btn.className='mv-picker';
   btn.id='mv-control-'+i;
   btn.setAttribute('role','combobox');
   btn.setAttribute('aria-haspopup','listbox');
   btn.setAttribute('aria-expanded','false');
   const name=s.getAttribute('aria-label') || s.labels?.[0]?.firstChild?.textContent?.trim() ||
     ({orderby:'Сортировка',product_cat:'Категория'})[s.name] || s.name;
   menu.className='mv-options';
   menu.id='mv-list-'+i;
   menu.setAttribute('role','listbox');
   menu.setAttribute('aria-label',name);
   btn.setAttribute('aria-controls',menu.id);
   menu.hidden=true;
   s.after(btn);
   document.body.append(menu);
   s.classList.add('mv-original');
   for(const label of [...s.labels]) if(label.htmlFor) label.htmlFor=btn.id;
   let current=-1, entries=[], prefix='', timer;
   function sync(){
     btn.disabled=s.disabled;
     btn.textContent=s.selectedOptions[0]?.label || 'Выберите значение';
     btn.setAttribute('aria-label',name+' — '+btn.textContent);
     btn.setAttribute('aria-required',String(s.required));
     if(s.validity.valid)btn.removeAttribute('aria-invalid');
   }
   function mark(index){
     if(!entries[index])return;
     current=index;
     for(const [j,row] of [...menu.children].entries()) row.classList.toggle('mv-active',j===index);
     const row=menu.children[index];
     btn.setAttribute('aria-activedescendant',row.id);
     if(row.offsetTop < menu.scrollTop) menu.scrollTop=row.offsetTop;
     else if(row.offsetTop+row.offsetHeight>menu.scrollTop+menu.clientHeight) menu.scrollTop=row.offsetTop+row.offsetHeight-menu.clientHeight;
   }
   function select(index){
     s.selectedIndex=entries[index].index;
     close();
     sync();
     btn.focus({preventScroll:true});
     for(const type of ['input','change'])s.dispatchEvent(new Event(type,{bubbles:true}));
   }
   function open(){
     close();
     entries=[...s.options].filter(o=>!o.hidden&&!o.matches(':disabled')&&(!s.required||o.value));
     if(!entries.length)return;
     reposition=()=>{
     const r=btn.getBoundingClientRect(), below=innerHeight-r.bottom-12, above=r.top-12;
     const up=below<Math.min(310,entries.length*48+16)&&above>below;
     Object.assign(menu.style,{left:r.left+'px',width:r.width+'px',maxHeight:Math.max(60,Math.min(320,up?above:below))+'px',
       top:up?'auto':r.bottom+6+'px',bottom:up?innerHeight-r.top+6+'px':'auto'});
     };
     reposition();
     menu.replaceChildren();
     entries.forEach((o,j)=>{
       const row=document.createElement('div');
       row.id=menu.id+'-'+j;
       row.setAttribute('role','option');
       row.setAttribute('aria-selected',String(o.selected));
       row.textContent=o.label;
       row.onmousedown=e=>e.preventDefault();
       row.onclick=()=>select(j);
       menu.append(row);
     });
     btn.setAttribute('aria-expanded','true');
     menu.hidden=false;
     dismiss=()=>{
       menu.hidden=true;
       btn.setAttribute('aria-expanded','false');
       btn.removeAttribute('aria-activedescendant');
       prefix='';
       reposition=null;
       dismiss=null;
     };
     mark(Math.max(0,entries.findIndex(o=>o.selected)));
   }
   btn.onclick=()=>menu.hidden?open():close();
   btn.onkeydown=e=>{
     const k=e.key;
     if(k==='Escape'||k==='Tab'){close();return;}
     if(k==='Enter'||k===' '){
       e.preventDefault();
       if(menu.hidden)open();else select(current);
       return;
     }
     if(e.ctrlKey||e.metaKey||e.altKey)return;
     if(!['ArrowDown','ArrowUp','Home','End'].includes(k)&&k.length!==1)return;
     e.preventDefault();
     const first=menu.hidden;
     if(first)open();
     if(menu.hidden)return;
     if(k.length===1){
       prefix+=k.toLowerCase();
       clearTimeout(timer);
       timer=setTimeout(()=>prefix='',650);
       mark(entries.findIndex(o=>o.label.toLowerCase().startsWith(prefix)));
     }else if(k==='Home'||k==='End') mark(k==='Home'?0:entries.length-1);
     else if(!first)mark(current+(k==='ArrowDown'?1:-1));
   };
   menu.onpointerdown=e=>{if(e.pointerType==="mouse")e.preventDefault();};
   s.addEventListener('invalid',e=>{
     e.preventDefault();
     btn.setAttribute('aria-invalid','true');
     if(s.form?.querySelector(':invalid')===s || s.id==='variant')btn.focus();
   });
   s.addEventListener('change',sync);
   s.form?.addEventListener('reset',()=>setTimeout(sync));
   new MutationObserver(sync).observe(s,{childList:true,subtree:true,attributes:true});
   window.addEventListener('pageshow',sync);
   if(s.id==='variant')document.querySelector('#choice')?.setAttribute('href','#'+btn.id);
   sync();
 });
})();
