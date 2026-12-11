(function () {
  'use strict';
  const grid = document.getElementById('grid');
  if (!grid) return;
  const cards = Array.from(grid.querySelectorAll('[data-product]'));
  const qs = new URLSearchParams(location.search);
  const $ = id => document.getElementById(id);
  const initialCat = document.querySelector('main').dataset.initialCategory;
  const max = Math.max(150, ...cards.map(c => Math.ceil(Number(c.dataset.price) / 5) * 5));
  const state = { stores: qs.get('store') ? [qs.get('store')] : [], cat: initialCat || qs.get('cat') || qs.get('ews_cat') || '', q: qs.get('q') || '', max, sort: 'f' };
  if ($('pr')) { $('pr').max = max; $('pr').value = max; }
  function sync() {
    document.querySelectorAll('[data-s]').forEach(e => { e.checked = state.stores.includes(e.dataset.s); });
    document.querySelectorAll('[name=c]').forEach(e => { e.checked = e.value === state.cat; });
    document.querySelectorAll('[data-c]').forEach(e => e.classList.toggle('on', e.dataset.c === state.cat));
    document.querySelectorAll('[data-f]').forEach(e => e.setAttribute('aria-pressed', String(e.dataset.f === (state.stores[0] || 'all'))));
    if ($('pr')) $('pr').value = state.max;
    if ($('so')) $('so').value = state.sort;
    if ($('q')) $('q').value = state.q;
  }
  function draw() {
    let count = 0;
    const sorted = cards.slice().sort((a,b) => {
      if (state.sort === 'pl' || state.sort === 'ph') {
        if (!a.dataset.price) return b.dataset.price ? 1 : 0;
        if (!b.dataset.price) return -1;
        return (Number(a.dataset.price)-Number(b.dataset.price))*(state.sort==='ph'?-1:1);
      }
      if (state.sort === 'az') return a.dataset.name.localeCompare(b.dataset.name);
      return Number(b.dataset.featured)-Number(a.dataset.featured) || Number(b.dataset.stock)-Number(a.dataset.stock);
    });
    sorted.forEach(card => {
      const d = card.dataset;
      card.hidden = !!((state.stores.length && !state.stores.includes(d.store)) || (state.cat && !d.cats.split(' ').includes(state.cat)) || !d.name.toLowerCase().includes(state.q.toLowerCase()) || (state.max < max && (d.price === '' || Number(d.price) > state.max)));
      if (!card.hidden) count++;
      grid.appendChild(card);
    });
    const counter = $('count') || $('n');
    if (counter) counter.textContent = count + (count===1?' product':' products');
    if ($('empty')) $('empty').hidden = count > 0;
    if ($('pv')) $('pv').textContent = state.max === max ? 'Any' : '$'+state.max;
    if ($('chips')) {
      $('chips').replaceChildren();
      const chip = (label, clear) => { const b=document.createElement('button'); b.className='chip'; b.type='button'; b.textContent=label+' ×'; b.onclick=()=>{clear();sync();draw();}; $('chips').appendChild(b); };
      state.stores.forEach(s=>chip(peConfig.stores[s] || s,()=>{state.stores=state.stores.filter(x=>x!==s);}));
      if(state.cat)chip(state.cat,()=>{state.cat='';});
      if(state.q)chip(state.q,()=>{state.q='';});
      if(state.max<max)chip('Under $'+state.max,()=>{state.max=max;});
    }
  }
  document.querySelectorAll('[data-s]').forEach(e=>e.addEventListener('change',()=>{state.stores=Array.from(document.querySelectorAll('[data-s]:checked')).map(x=>x.dataset.s);draw();}));
  document.querySelectorAll('[name=c]').forEach(e=>e.addEventListener('change',()=>{state.cat=e.value;draw();}));
  document.querySelectorAll('[data-f]').forEach(e=>e.addEventListener('click',()=>{state.stores=e.dataset.f==='all'?[]:[e.dataset.f];state.cat='';sync();draw();}));
  document.querySelectorAll('[data-c]').forEach(e=>e.addEventListener('click',()=>{state.cat=state.cat===e.dataset.c?'':e.dataset.c;state.stores=[];sync();draw();}));
  document.querySelectorAll('[data-jump]').forEach(e=>e.addEventListener('click',event=>{event.preventDefault();state.stores=[e.dataset.jump];state.cat='';sync();draw();$('shop').scrollIntoView({behavior:matchMedia('(prefers-reduced-motion: reduce)').matches?'auto':'smooth'});}));
  if($('q'))$('q').addEventListener('input',e=>{state.q=e.target.value.trim();draw();});
  if($('pr'))$('pr').addEventListener('input',e=>{state.max=Number(e.target.value);draw();});
  if($('so'))$('so').addEventListener('change',e=>{state.sort=e.target.value;draw();});
  if($('clr'))$('clr').onclick=()=>{state.stores=[];state.cat='';state.q='';state.max=max;state.sort='f';sync();draw();};
  sync();draw();
}());
