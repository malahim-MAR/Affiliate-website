(function(){
  var preference=window.matchMedia('(prefers-reduced-motion: reduce)');
  var observer=null;
  function revealAll(){document.querySelectorAll('[data-reveal]').forEach(function(el){el.classList.add('is-visible')})}
  if('IntersectionObserver' in window){observer=new IntersectionObserver(function(entries){entries.forEach(function(entry){if(entry.isIntersecting){entry.target.classList.add('is-visible');observer.unobserve(entry.target)}})},{threshold:0.08,rootMargin:'0px 0px -24px 0px'})}
  function prepare(){
    var selectors='.rv, .market-heading, .market-card, .closing-copy, .closing-product, .page-head, .side, .gal, .prod > .info, .rel > h2, .card, footer .fcols > div, footer .fgrid > div';
    document.querySelectorAll(selectors).forEach(function(el){
      if(el.hasAttribute('data-reveal')||el.parentElement.closest('[data-reveal]'))return;
      el.setAttribute('data-reveal','');
      var index=Array.prototype.indexOf.call(el.parentElement.children,el);
      el.style.setProperty('--reveal-delay',Math.min(index%4*65,195)+'ms');
      if(preference.matches||!observer)el.classList.add('is-visible');else observer.observe(el);
    });
  }
  prepare();
  var scheduled=false;
  new MutationObserver(function(){if(!scheduled){scheduled=true;requestAnimationFrame(function(){scheduled=false;prepare()})}}).observe(document.querySelector('main')||document.body,{childList:true,subtree:true});
  preference.addEventListener('change',function(e){if(e.matches)revealAll()});
  var header=document.querySelector('header');
  var bar=document.querySelector('.bar');
  if(!bar){bar=document.createElement('div');bar.className='bar';bar.setAttribute('aria-hidden','true');document.body.appendChild(bar)}
  var ticking=false;
  function onScroll(){if(ticking)return;ticking=true;requestAnimationFrame(function(){var max=document.documentElement.scrollHeight-innerHeight;bar.style.width=(max>0?scrollY/max*100:0)+'%';if(header)header.classList.toggle('has-scrolled',scrollY>16);ticking=false})}
  addEventListener('scroll',onScroll,{passive:true});onScroll();
})();
