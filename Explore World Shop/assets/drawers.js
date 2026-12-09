(()=>{
 'use strict';
 const nav=document.getElementById('ews-nav'), menu=document.querySelector('.ews-menu');
 const side=document.getElementById('side'), filter=document.getElementById('fb');
 const overlay=document.getElementById('drawer-overlay'), mobile=matchMedia('(max-width:900px)');
 let active=null,trigger=null,background=[];
 function close(restore=true){
  if(!active)return;
  active.classList.remove('ews-open','open');active.removeAttribute('role');active.removeAttribute('aria-modal');
  if(trigger)trigger.setAttribute('aria-expanded','false');
  background.forEach(el=>el.inert=false);background=[];
  overlay.hidden=true;document.body.classList.remove('drawer-open','nav-drawer-open');
  const previous=trigger;active=null;trigger=null;
  if(restore&&previous)previous.focus();
 }
 function open(panel,button){
  if(!mobile.matches)return;
  close(false);active=panel;trigger=button;
  panel.classList.add(panel===nav?'ews-open':'open');
  panel.setAttribute('role','dialog');panel.setAttribute('aria-modal','true');
  button.setAttribute('aria-expanded','true');overlay.hidden=false;document.body.classList.add('drawer-open');if(panel===nav)document.body.classList.add('nav-drawer-open');
  // Make every branch outside the drawer and backdrop inert, including header controls.
  let branch=panel;
  while(branch.parentElement&&branch!==document.body){
   for(const sibling of branch.parentElement.children){
    if(sibling!==branch&&sibling!==overlay&&!sibling.contains(overlay)&&!sibling.inert){sibling.inert=true;background.push(sibling);}
   }
   branch=branch.parentElement;
  }
  panel.querySelector('.drawer-close').focus();
 }
 if(menu)menu.addEventListener('click',()=>open(nav,menu));
 if(filter)filter.onclick=()=>open(side,filter);
 document.querySelectorAll('[data-close-drawer]').forEach(button=>button.addEventListener('click',()=>close()));
 nav.querySelectorAll('a').forEach(a=>a.addEventListener('click',()=>close(false)));
 document.addEventListener('keydown',event=>{
  if(!active)return;
  if(event.key==='Escape'){event.preventDefault();close();}
  if(event.key==='Tab'){
   const focusable=[...active.querySelectorAll('a[href],button:not(:disabled),input,select,[tabindex="0"]')].filter(el=>el.getClientRects().length);
   const first=focusable[0],last=focusable[focusable.length-1];
   if(event.shiftKey&&document.activeElement===first){event.preventDefault();last.focus();}
   else if(!event.shiftKey&&document.activeElement===last){event.preventDefault();first.focus();}
  }
 });
 mobile.addEventListener('change',()=>close(false));
})();
