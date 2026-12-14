/* --- Combined JS Code --- */

// Intersection Observer reveal logic
document.addEventListener('DOMContentLoaded', () => {
    // 1. SCROLL REVEAL ENGINE
    const revealSelectors = [
        '.badge', '.hero h1', '.hero .description', '.hero .cta-group', '.info-card',
        '.stats-bar', '.section-header', '.feature-card', '.da-left-panel', '.da-right-panel',
        '.da-service-card', '.roadmap-card', '.roadmap-cta', '.tech-stack-container',
        '.tech-pill', '.choose-card', '.hiring-companies-section', '.pricing-card',
        '.stat-card', '.final-cta .container', '.compliances-wrapper', '.cert-item', '.faq-item'
    ];

    const observerOptions = {
        threshold: 0.12,
        rootMargin: '0px 0px -60px 0px'
    };

    const scrollObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('scroll-visible');
                scrollObserver.unobserve(entry.target);
            }
        });
    }, observerOptions);

    revealSelectors.forEach(sel => {
        document.querySelectorAll(sel).forEach(el => {
            el.classList.add('scroll-hidden');
            scrollObserver.observe(el);
        });
    });

    // 2. HEADER INTERACTION
    const header = document.querySelector('header');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            header.style.padding = '0.4rem 0';
            header.style.boxShadow = '0 5px 20px rgba(0,0,0,0.1)';
        } else {
            header.style.padding = '0.8rem 0';
            header.style.boxShadow = 'none';
        }
    });

    // 3. FAQ ACCORDION
    const faqItems = document.querySelectorAll('.faq-item');
    faqItems.forEach(item => {
        const question = item.querySelector('.faq-question');
        if (question) {
            question.addEventListener('click', () => {
                const isActive = item.classList.contains('active');
                faqItems.forEach(i => i.classList.remove('active'));
                if (!isActive) item.classList.add('active');
            });
        }
    });

    // 4. COUNTDOWN TIMER
    function updateCountdown() {
        const targetDate = new Date("March 25, 2026 23:59:59").getTime();
        const now = new Date().getTime();
        const difference = targetDate - now;

        if (difference > 0) {
            const days = Math.floor(difference / (1000 * 60 * 60 * 24));
            const hours = Math.floor((difference % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((difference % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((difference % (1000 * 60)) / 1000);

            if (document.getElementById("days")) {
                document.getElementById("days").innerText = String(days).padStart(2, '0');
                document.getElementById("hours").innerText = String(hours).padStart(2, '0');
                document.getElementById("minutes").innerText = String(minutes).padStart(2, '0');
                document.getElementById("seconds").innerText = String(seconds).padStart(2, '0');
            }
        }
    }
    if (document.getElementById("days")) {
        setInterval(updateCountdown, 1000);
        updateCountdown();
    }

    // 5. BACK TO TOP
    const backToTop = document.getElementById('backToTop');
    if (backToTop) {
        backToTop.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // 6. COUNTER ANIMATION (Used for stat cards)
    function animateCounter(el, target, suffix, duration = 1800) {
        let start = null;
        const step = (timestamp) => {
            if (!start) start = timestamp;
            const progress = Math.min((timestamp - start) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 4);
            const current = eased * target;
            el.textContent = Math.floor(current).toLocaleString() + suffix;
            if (progress < 1) window.requestAnimationFrame(step);
        };
        window.requestAnimationFrame(step);
    }

    const counterObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const el = entry.target;
                const text = el.textContent.trim();
                const num = parseFloat(text.replace(/[^0-9.]/g, ''));
                const suffix = text.replace(/[0-9.,]/g, '');
                if (!isNaN(num)) animateCounter(el, num, suffix);
                counterObserver.unobserve(el);
            }
        });
    }, { threshold: 0.5 });

    document.querySelectorAll('.stat-card h2').forEach(c => counterObserver.observe(c));
});
