// Category Slideshow — vanilla JS, modular, no dependencies
(function(){
  const SELECTOR = '.category-slideshow';
  const AUTOPLAY_DEFAULT = 4000;
  const BASE_TRANSITION_MS = 560;

  function debounce(fn, wait){let t;return(...args)=>{clearTimeout(t);t=setTimeout(()=>fn.apply(this,args),wait)}}

  function init(container){
    if(!container) return;
    const source = container.querySelector('.lm-cats__source');
    const viewport = container.querySelector('.cs-viewport');
    const loading = container.querySelector('.cs-loading');
    if(!source || !viewport) return;

    const autoplayMs = parseInt(container.dataset.autoplay) || AUTOPLAY_DEFAULT;
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // collect items
    const items = Array.from(source.querySelectorAll('.lm-cats__item'));
    if(items.length===0){loading && (loading.style.display='none'); return}

    // build structure
    const track = document.createElement('div'); track.className='cs-track';
    const dotsWrap = document.createElement('div'); dotsWrap.className='cs-dots';
    const controls = document.createElement('div'); controls.className='cs-controls';

    const prevBtn = document.createElement('button'); prevBtn.className='cs-btn cs-prev'; prevBtn.setAttribute('aria-label','Previous categories'); prevBtn.innerHTML='\u2039';
    const nextBtn = document.createElement('button'); nextBtn.className='cs-btn cs-next'; nextBtn.setAttribute('aria-label','Next categories'); nextBtn.innerHTML='\u203A';
    controls.appendChild(prevBtn); controls.appendChild(nextBtn);

    viewport.innerHTML='';
    viewport.appendChild(track);
    container.appendChild(controls);
    container.appendChild(dotsWrap);

    // responsive cards per slide
    const calcPerSlide = ()=>{
      const w = window.innerWidth;
      if(w<=420) return 1;
      if(w<=700) return 2;
      if(w<=1100) return 4;
      return 6;
    }

    let perSlide = calcPerSlide();
    let slides = [];
    let currentIndex = 0;
    let isAnimating = false;
    let autoplayId = null;
    let userPaused = false;

    function extractLabel(node){
      const clone = node.cloneNode(true);
      const icon = clone.querySelector('i');
      if(icon) icon.remove();
      return clone.textContent.replace(/\s+/g,' ').trim();
    }

    function makeSlide(group){
      const s = document.createElement('div');
      s.className='cs-slide';
      s.style.setProperty('--cs-cols', String(Math.max(1, group.length)));

      group.forEach(node=>{
        const link = node.cloneNode(true);
        link.classList.remove('lm-cats__item');
        link.classList.add('cs-card');

        const icon = link.querySelector('i');
        if(icon) icon.classList.add('cs-card__icon');

        const txt = document.createElement('div');
        txt.className='cs-card__title';
        txt.textContent = extractLabel(node);

        Array.from(link.childNodes).forEach(child=>{
          if(child.nodeType===3 || child.nodeName==='SPAN'){
            child.remove();
          }
        });

        link.appendChild(txt);
        s.appendChild(link);
      });

      return s;
    }

    function setTrackPosition(physicalIndex, animate, durationMs){
      const safeDuration = typeof durationMs === 'number' ? durationMs : BASE_TRANSITION_MS;
      const offset = -(physicalIndex * viewport.clientWidth);
      track.style.transition = animate
        ? `transform ${safeDuration}ms var(--cs-ease)`
        : 'none';
      track.style.transform = `translate3d(${offset}px,0,0)`;
    }

    function slideCount(){
      return slides.length;
    }

    function buildBalancedGroups(baseItems, maxPerSlide){
      if(baseItems.length <= maxPerSlide){
        return [baseItems.slice()];
      }

      const minSlides = Math.ceil(baseItems.length / maxPerSlide);
      let equalSlideCount = null;

      for(let s = minSlides; s <= baseItems.length; s++){
        if(baseItems.length % s === 0){
          const per = baseItems.length / s;
          if(per <= maxPerSlide){
            equalSlideCount = s;
            break;
          }
        }
      }

      if(equalSlideCount){
        const per = baseItems.length / equalSlideCount;
        const groups = [];
        for(let i=0;i<baseItems.length;i+=per){
          groups.push(baseItems.slice(i,i+per));
        }
        return groups;
      }

      // Fallback: keep max-per-slide and pad last batch with wrapped items.
      const slideTotal = minSlides;
      const targetTotal = slideTotal * maxPerSlide;
      const padded = baseItems.slice();
      let wrapIndex = 0;

      while(padded.length < targetTotal){
        padded.push(baseItems[wrapIndex % baseItems.length].cloneNode(true));
        wrapIndex++;
      }

      const groups = [];
      for(let i=0;i<padded.length;i+=maxPerSlide){
        groups.push(padded.slice(i,i+maxPerSlide));
      }
      return groups;
    }

    function buildSlides(){
      perSlide = calcPerSlide();
      slides = buildBalancedGroups(items, perSlide);

      // clear track
      track.innerHTML='';

      const total = slideCount();
      if(total > 1){
        track.appendChild(makeSlide(slides[total - 1]));
      }

      slides.forEach(group=>track.appendChild(makeSlide(group)));

      if(total > 1){
        track.appendChild(makeSlide(slides[0]));
      }

      // set track width via CSS handled by flex + slide widths
      // update dots
      dotsWrap.innerHTML='';
      for(let i=0;i<slideCount();i++){
        const d = document.createElement('button'); d.className='cs-dot'; d.setAttribute('aria-label',`Go to slide ${i+1}`);
        d.dataset.index = i; dotsWrap.appendChild(d);
      }

      controls.style.display = slideCount() > 1 ? 'flex' : 'none';
      dotsWrap.style.display = slideCount() > 1 ? 'flex' : 'none';

      // position to first real slide
      currentIndex = Math.min(currentIndex, slideCount() - 1);
      if(currentIndex < 0) currentIndex = 0;
      applyPositionInstant();
      updateDots();
      viewport.setAttribute('aria-hidden','false');
      loading && (loading.style.display='none');
    }

    function completeLoopReset(){
      const total = slideCount();
      if(total <= 1) return;

      if(currentIndex < 0){
        currentIndex = total - 1;
        setTrackPosition(currentIndex + 1, false);
      } else if(currentIndex >= total){
        currentIndex = 0;
        setTrackPosition(currentIndex + 1, false);
      }
    }

    function slideTo(index, instant, durationMs){
      const total = slideCount();
      if(total === 0) return;
      if(isAnimating && !instant) return;

      currentIndex = index;
      updateDots();

      const physicalIndex = total > 1 ? index + 1 : 0;

      if(instant){
        setTrackPosition(physicalIndex, false);
        isAnimating = false;
        return;
      }

      isAnimating = true;
      setTrackPosition(physicalIndex, true, durationMs);
      track.addEventListener('transitionend', ()=>{
        completeLoopReset();
        isAnimating = false;
      }, { once: true });
    }

    function applyPositionInstant(){
      const total = slideCount();
      const physicalIndex = total > 1 ? currentIndex + 1 : 0;
      setTrackPosition(physicalIndex, false);
    }

    function updateDots(){
      const dots = Array.from(container.querySelectorAll('.cs-dot'));
      dots.forEach(d=>d.classList.remove('is-active'));
      const total = slideCount();
      if(total === 0) return;
      let normalized = currentIndex;
      if(currentIndex < 0) normalized = total - 1;
      if(currentIndex >= total) normalized = 0;
      const active = container.querySelector(`.cs-dot[data-index="${normalized}"]`);
      if(active) active.classList.add('is-active');
    }

    function next(durationMs){
      if(isAnimating || slideCount() <= 1) return;
      slideTo(currentIndex + 1, false, durationMs);
      restartAutoplay();
    }
    function prev(durationMs){
      if(isAnimating || slideCount() <= 1) return;
      slideTo(currentIndex - 1, false, durationMs);
      restartAutoplay();
    }

    // autoplay
    function startAutoplay(){
      if(reduceMotion || slideCount() <= 1 || userPaused) return;
      stopAutoplay();
      autoplayId = setTimeout(()=>{
        next();
      }, autoplayMs);
    }
    function stopAutoplay(){ if(autoplayId){clearInterval(autoplayId);autoplayId=null} }
    function restartAutoplay(){
      stopAutoplay();
      startAutoplay();
    }

    function momentumDuration(delta, elapsedMs){
      const velocity = Math.abs(delta) / Math.max(1, elapsedMs);
      const fastSwipeBonus = Math.min(180, velocity * 200);
      return Math.max(340, BASE_TRANSITION_MS - fastSwipeBonus);
    }

    // pause on hover
    container.addEventListener('mouseenter',()=>{ userPaused = true; stopAutoplay(); });
    container.addEventListener('mouseleave',()=>{ userPaused = false; startAutoplay(); });
    container.addEventListener('focusin',()=>{ userPaused = true; stopAutoplay(); });
    container.addEventListener('focusout',()=>{ userPaused = false; startAutoplay(); });

    document.addEventListener('visibilitychange',()=>{
      if(document.hidden){
        stopAutoplay();
      } else {
        startAutoplay();
      }
    });

    // controls
    nextBtn.addEventListener('click',()=>{ next(); });
    prevBtn.addEventListener('click',()=>{ prev(); });

    // dots
    dotsWrap.addEventListener('click',(e)=>{
      const b = e.target.closest('.cs-dot');
      if(!b || isAnimating) return;
      const idx = parseInt(b.dataset.index,10);
      if(isNaN(idx)) return;
      slideTo(idx,false);
      restartAutoplay();
    });

    // touch support
    let touchStartX = 0;
    let touchDelta = 0;
    let touchStartTime = 0;
    let isTouching = false;

    viewport.addEventListener('touchstart',(e)=>{
      if(slideCount() <= 1) return;
      stopAutoplay();
      isTouching = true;
      touchStartX = e.touches[0].clientX;
      touchDelta = 0;
      touchStartTime = Date.now();
      applyPositionInstant();
    }, {passive:true});

    viewport.addEventListener('touchmove',(e)=>{
      if(!isTouching || isAnimating || slideCount() <= 1) return;
      touchDelta = e.touches[0].clientX - touchStartX;
      const physicalIndex = currentIndex + 1;
      const baseOffset = -(physicalIndex * viewport.clientWidth);
      track.style.transition = 'none';
      track.style.transform = `translate3d(${baseOffset + touchDelta}px,0,0)`;
    }, {passive:true});

    viewport.addEventListener('touchend',()=>{
      if(!isTouching || slideCount() <= 1) return;
      isTouching = false;

      const elapsed = Date.now() - touchStartTime;
      const threshold = Math.max(42, viewport.clientWidth * 0.12);
      const duration = momentumDuration(touchDelta, elapsed);

      if(Math.abs(touchDelta) > threshold){
        if(touchDelta < 0) next(duration);
        else prev(duration);
      } else {
        slideTo(currentIndex, false, 360);
        restartAutoplay();
      }

      touchDelta = 0;
    });

    // keyboard navigation
    container.addEventListener('keydown',(e)=>{
      if(e.key==='ArrowLeft'){ e.preventDefault(); prev(); }
      if(e.key==='ArrowRight'){ e.preventDefault(); next(); }
    });
    // make container focusable
    container.setAttribute('tabindex','0');

    // resize handling (rebuild slides on breakpoint change)
    let lastPer = perSlide;
    window.addEventListener('resize', debounce(()=>{
      const p = calcPerSlide();
      if(p!==lastPer){
        lastPer=p;
        buildSlides();
      }
      applyPositionInstant();
      restartAutoplay();
    },120));

    // initial build
    buildSlides();
    // start autoplay
    startAutoplay();

    // cleanup function (not used now, but memory-safe pattern)
    return ()=>{
      stopAutoplay();
      nextBtn.removeEventListener('click',next);
      prevBtn.removeEventListener('click',prev);
    }
  }

  // init all
  document.addEventListener('DOMContentLoaded',()=>{
    const containers = Array.from(document.querySelectorAll(SELECTOR));
    containers.forEach(c=>init(c));
  });
})();
