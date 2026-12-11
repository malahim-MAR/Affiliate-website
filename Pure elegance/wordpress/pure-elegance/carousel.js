(function(){
 var hero=document.querySelector('.hero-full');if(!hero)return;
 var slides=hero.querySelectorAll('.hero-slide'),dots=hero.querySelectorAll('.slide-dot'),toggle=hero.querySelector('.slide-toggle');
 var motion=matchMedia('(prefers-reduced-motion: reduce)');
 var current=0,timer=null,paused=motion.matches,hovered=false,focused=false;
 function stop(){clearTimeout(timer);timer=null}
 function schedule(){stop();if(!paused&&!hovered&&!focused&&!document.hidden)timer=setTimeout(function(){show((current+1)%slides.length);schedule()},5000)}
 function show(index){current=index;slides.forEach(function(slide,i){slide.classList.toggle('is-active',i===current)});dots.forEach(function(dot,i){dot.setAttribute('aria-pressed',String(i===current))})}
 function reflect(){toggle.textContent=paused?'Play':'Pause';toggle.setAttribute('aria-label',paused?'Play slideshow':'Pause slideshow');toggle.setAttribute('aria-pressed',String(paused))}
 dots.forEach(function(dot,i){dot.addEventListener('click',function(){show(i);schedule()})});
 toggle.addEventListener('click',function(){paused=!paused;reflect();schedule()});
 hero.addEventListener('pointerenter',function(e){if(e.pointerType==='mouse'){hovered=true;stop()}});
 hero.addEventListener('pointerleave',function(){hovered=false;schedule()});
 hero.addEventListener('focusin',function(){focused=true;stop()});
 hero.addEventListener('focusout',function(e){if(!hero.contains(e.relatedTarget)){focused=false;schedule()}});
 document.addEventListener('visibilitychange',schedule);
 motion.addEventListener('change',function(e){paused=e.matches;reflect();schedule()});
 reflect();schedule();
})();
