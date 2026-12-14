/* ============================================================
   LI-MAT SOFT SOLUTIONS — PREMIUM REDESIGN JS
   ============================================================ */
(function () {
  'use strict';

  /* ── SCROLL PROGRESS ──────────────────────────────────── */
  const progressBar = document.getElementById('lm-progress');
  function updateProgress() {
    if (!progressBar) return;
    const max = document.documentElement.scrollHeight - window.innerHeight;
    const pct = max > 0 ? (window.scrollY / max) * 100 : 0;
    progressBar.style.width = pct + '%';
  }

  /* ── NAV SCROLL STATE ─────────────────────────────────── */
  const nav = document.querySelector('.lm-nav');
  function updateNav() {
    if (!nav) return;
    nav.classList.toggle('scrolled', window.scrollY > 20);
  }

  /* ── SCROLL REVEAL ────────────────────────────────────── */
  const reveals = document.querySelectorAll('.lm-reveal');
  const revealObs = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        e.target.classList.add('lm-revealed');
        revealObs.unobserve(e.target);
      }
    });
  }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });
  reveals.forEach(el => revealObs.observe(el));

  /* ── ANIMATED COUNTERS ────────────────────────────────── */
  function animateCounter(el) {
    const target = parseFloat(el.dataset.target || el.textContent.replace(/[^0-9.]/g, ''));
    const suffix = el.dataset.suffix || el.textContent.replace(/[0-9.]/g, '');
    const duration = 1600;
    const start = performance.now();
    const isDecimal = String(target).includes('.');
    const decimals  = isDecimal ? String(target).split('.')[1].length : 0;

    function tick(now) {
      const elapsed = now - start;
      const progress = Math.min(elapsed / duration, 1);
      const ease = 1 - Math.pow(1 - progress, 3);
      const current = target * ease;
      el.textContent = current.toFixed(decimals) + suffix;
      if (progress < 1) requestAnimationFrame(tick);
    }
    requestAnimationFrame(tick);
  }

  const counters = document.querySelectorAll('.lm-counter');
  const counterObs = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        animateCounter(e.target);
        counterObs.unobserve(e.target);
      }
    });
  }, { threshold: 0.5 });
  counters.forEach(el => counterObs.observe(el));

  /* ── MOBILE NAV ───────────────────────────────────────── */
  const mobileNav      = document.getElementById('lm-mobile-nav');
  const mobileToggle   = document.getElementById('lm-mobile-toggle');
  const mobileClose    = document.getElementById('lm-mobile-close');
  const mobileOverlay  = document.getElementById('lm-mobile-overlay');

  function openMobile()  { mobileNav?.classList.add('open'); document.body.style.overflow = 'hidden'; }
  function closeMobile() { mobileNav?.classList.remove('open'); document.body.style.overflow = ''; }

  mobileToggle?.addEventListener('click', openMobile);
  mobileClose?.addEventListener('click', closeMobile);
  mobileOverlay?.addEventListener('click', closeMobile);

  // Mobile accordion groups
  document.querySelectorAll('.lm-mobile-nav__group-head').forEach(head => {
    head.addEventListener('click', () => {
      const sub = head.nextElementSibling;
      const open = head.classList.toggle('open');
      if (sub) sub.classList.toggle('open', open);
    });
  });

  /* ── SIDEBAR ACCORDION ─────────────────────────────────── */
  document.querySelectorAll('.lm-sidebar__head').forEach(head => {
    head.addEventListener('click', () => {
      const group = head.closest('.lm-sidebar__group');
      const wasOpen = group.classList.contains('open');
      document.querySelectorAll('.lm-sidebar__group').forEach(g => {
        g.classList.remove('open');
        g.querySelector('.lm-sidebar__head')?.classList.remove('active');
      });
      if (!wasOpen) {
        group.classList.add('open');
        head.classList.add('active');
      }
    });
  });
  // Open first by default
  const firstGroup = document.querySelector('.lm-sidebar__group');
  if (firstGroup) {
    firstGroup.classList.add('open');
    firstGroup.querySelector('.lm-sidebar__head')?.classList.add('active');
  }

  /* ── CHATBOT ───────────────────────────────────────────── */
  const chatToggle  = document.getElementById('lm-chat-toggle');
  const chatPanel   = document.getElementById('lm-chat-panel');
  const chatInput   = document.getElementById('lm-chat-input');
  const chatSend    = document.getElementById('lm-chat-send');
  const chatMsgs    = document.getElementById('lm-chat-messages');

  let chatOpen = false;

  const botResponses = {
    fees:      'Our course fees start from ₹8,999. After our current 10% discount, many programs are available at very competitive rates. You can view exact pricing on each course page or contact us at +91 8799488096.',
    courses:   'We offer: Data Science, Machine Learning, Cyber Security (CEH, CISSP), Digital Marketing, Full Stack (MEAN/MERN/Java/Python), Cloud Computing (AWS, GCP, Azure), Agentic AI, and internship programs in VLSI, IoT, Embedded Systems and more.',
    placement: 'Yes! We have a dedicated placement cell with resume building, mock interviews, and industry connections. Many of our students have been placed at top companies.',
    location:  'We are located at 227, Axisbank Building, 4th Floor, 2nd Cross Rd, Neeladri Nagar, Electronic City Phase I, Bengaluru, Karnataka 560100.',
    contact:   'You can reach us at: 📞 +91 8799488096 (WhatsApp & Call) or visit us at our Bengaluru center.',
    default:   'Thanks for your question! For detailed information, please call us at +91 8799488096 or use the "Request a Call Back" button. Our team will be happy to help you choose the right course.'
  };

  function getBotReply(msg) {
    const m = msg.toLowerCase();
    if (m.includes('fee') || m.includes('cost') || m.includes('price') || m.includes('₹')) return botResponses.fees;
    if (m.includes('course') || m.includes('program') || m.includes('learn') || m.includes('subject')) return botResponses.courses;
    if (m.includes('place') || m.includes('job') || m.includes('hire') || m.includes('career')) return botResponses.placement;
    if (m.includes('address') || m.includes('location') || m.includes('where')) return botResponses.location;
    if (m.includes('contact') || m.includes('number') || m.includes('call') || m.includes('phone')) return botResponses.contact;
    return botResponses.default;
  }

  function appendMsg(text, role) {
    if (!chatMsgs) return;
    const el = document.createElement('div');
    el.className = `lm-chat__msg lm-chat__msg--${role}`;
    el.textContent = text;
    chatMsgs.appendChild(el);
    chatMsgs.scrollTop = chatMsgs.scrollHeight;
  }

  function showTyping() {
    if (!chatMsgs) return null;
    const el = document.createElement('div');
    el.className = 'lm-chat__typing';
    el.innerHTML = '<span></span><span></span><span></span>';
    chatMsgs.appendChild(el);
    chatMsgs.scrollTop = chatMsgs.scrollHeight;
    return el;
  }

  function sendMessage() {
    const msg = chatInput?.value.trim();
    if (!msg) return;
    chatInput.value = '';
    appendMsg(msg, 'user');

    const typing = showTyping();
    setTimeout(() => {
      typing?.remove();
      appendMsg(getBotReply(msg), 'bot');
    }, 900 + Math.random() * 400);
  }

  chatToggle?.addEventListener('click', () => {
    chatOpen = !chatOpen;
    chatPanel?.classList.toggle('open', chatOpen);
    chatToggle.classList.toggle('open', chatOpen);
    chatToggle.innerHTML = chatOpen
      ? '<i class="fa-solid fa-xmark"></i>'
      : '<i class="fa-solid fa-comment"></i>';
    if (chatOpen) chatInput?.focus();
  });

  chatSend?.addEventListener('click', sendMessage);
  chatInput?.addEventListener('keydown', e => { if (e.key === 'Enter') sendMessage(); });

  document.addEventListener('click', (event) => {
    if (!chatOpen) return;
    const target = event.target;
    if (!(target instanceof Node)) return;
    if (chatPanel?.contains(target) || chatToggle?.contains(target)) return;

    chatOpen = false;
    chatPanel?.classList.remove('open');
    chatToggle?.classList.remove('open');
    chatToggle?.setAttribute('aria-expanded', 'false');
    chatToggle.innerHTML = '<i class="fa-solid fa-comment"></i>';
  });

  // Quick reply buttons
  document.querySelectorAll('.lm-chat__quick-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      if (chatInput) chatInput.value = btn.textContent;
      sendMessage();
    });
  });

  /* ── BACK TO TOP ───────────────────────────────────────── */
  const backTop = document.querySelector('.lm-back-top');
  backTop?.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

  /* ── MAGNETIC BUTTONS ──────────────────────────────────── */
  document.querySelectorAll('.lm-btn--primary, .lm-btn--dark, .lm-btn--gold').forEach(btn => {
    btn.addEventListener('mousemove', e => {
      const rect = btn.getBoundingClientRect();
      const x = e.clientX - rect.left - rect.width / 2;
      const y = e.clientY - rect.top - rect.height / 2;
      btn.style.transform = `translate(${x * 0.15}px, ${y * 0.2}px) translateY(-2px)`;
    });
    btn.addEventListener('mouseleave', () => {
      btn.style.transform = '';
    });
  });

  /* ── SMOOTH ANCHOR SCROLL ──────────────────────────────── */
  document.querySelectorAll('a[href^="#"]').forEach(link => {
    link.addEventListener('click', e => {
      const target = document.querySelector(link.getAttribute('href'));
      if (target) {
        e.preventDefault();
        const offset = 80;
        const top = target.getBoundingClientRect().top + window.scrollY - offset;
        window.scrollTo({ top, behavior: 'smooth' });
      }
    });
  });

  /* ── SCROLL EVENTS ─────────────────────────────────────── */
  let ticking = false;
  window.addEventListener('scroll', () => {
    if (!ticking) {
      requestAnimationFrame(() => {
        updateProgress();
        updateNav();
        ticking = false;
      });
      ticking = true;
    }
  }, { passive: true });

  updateProgress();
  updateNav();

  /* ── FORM VALIDATION (Enroll page) ────────────────────── */
  const enrollForm = document.getElementById('lm-enroll-form');
  if (enrollForm) {
    enrollForm.addEventListener('submit', e => {
      let valid = true;
      enrollForm.querySelectorAll('[required]').forEach(field => {
        const err = field.parentElement.querySelector('.lm-alert-error');
        if (!field.value.trim()) {
          valid = false;
          field.style.borderColor = '#ef4444';
          if (err) err.style.display = 'block';
        } else {
          field.style.borderColor = '';
          if (err) err.style.display = 'none';
        }
      });
      if (!valid) e.preventDefault();
    });
  }

})();
