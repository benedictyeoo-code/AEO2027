function initScrollRecycle(selector = '[data-recycle]', options = {}) {
  const elements = Array.from(document.querySelectorAll(selector)).filter(Boolean);
  if (!elements.length) return;

  const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (prefersReduced || !('IntersectionObserver' in window)) {
    elements.forEach((el) => {
      el.classList.add('is-in-view');
      el.classList.remove('is-out-of-view');
      el.removeAttribute('data-recycle-dir');
    });
    return;
  }

  const marginPx = options.marginPx ?? 120;
  const threshold = options.threshold ?? 0.12;
  const rootMargin = options.rootMargin ?? `${marginPx}px 0px ${marginPx}px 0px`;

  const applyDirection = (el, rect, vh) => {
    const inView = rect.bottom > vh * 0.08 && rect.top < vh * 0.92;
    if (inView) {
      el.classList.add('is-in-view');
      el.classList.remove('is-out-of-view');
      el.removeAttribute('data-recycle-dir');
      return;
    }

    el.classList.remove('is-in-view');
    el.classList.add('is-out-of-view');
    el.dataset.recycleDir = rect.top >= vh * 0.92 ? 'down' : 'up';
  };

  const observer = new IntersectionObserver(
    (entries) => {
      const vh = window.innerHeight || document.documentElement.clientHeight;
      entries.forEach((entry) => {
        const el = entry.target;
        if (entry.isIntersecting) {
          el.classList.add('is-in-view');
          el.classList.remove('is-out-of-view');
          el.removeAttribute('data-recycle-dir');
        } else {
          applyDirection(el, entry.boundingClientRect, vh);
        }
      });
    },
    { threshold, rootMargin }
  );

  // Set state awal agar elemen di layar saat load langsung tampil
  const vh = window.innerHeight || document.documentElement.clientHeight;
  elements.forEach((el) => {
    const rect = el.getBoundingClientRect();
    const nearView = rect.top < vh + marginPx && rect.bottom > -marginPx;
    if (nearView) {
      el.classList.add('is-in-view');
      el.classList.remove('is-out-of-view');
      el.removeAttribute('data-recycle-dir');
    } else {
      applyDirection(el, rect, vh);
    }
    observer.observe(el);
  });
}

function initFaqAccordion(selector = '[data-faq-accordion]') {
  const accordions = document.querySelectorAll(selector);
  if (!accordions.length) return;

  const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  accordions.forEach((accordion) => {
    if (accordion.dataset.faqBound === 'true') return;
    accordion.dataset.faqBound = 'true';

    accordion.addEventListener('click', (event) => {
      const trigger = event.target.closest('.faq-trigger');
      if (!trigger || !accordion.contains(trigger)) return;

      const item = trigger.closest('.faq-item');
      if (!item) return;

      const willOpen = !item.classList.contains('is-open');
      item.classList.toggle('is-open', willOpen);
      trigger.setAttribute('aria-expanded', String(willOpen));
    });

    if (prefersReduced) return;

    let rafId = null;
    let activeItem = null;
    let glowX = 0;
    let glowY = 0;

    accordion.addEventListener('pointermove', (event) => {
      const item = event.target.closest('.faq-item.is-open');
      if (!item || !accordion.contains(item)) {
        activeItem = null;
        return;
      }

      const rect = item.getBoundingClientRect();
      glowX = Math.max(0, Math.min(event.clientX - rect.left, rect.width));
      glowY = Math.max(0, Math.min(event.clientY - rect.top, rect.height));
      activeItem = item;

      if (rafId) return;
      rafId = requestAnimationFrame(() => {
        rafId = null;
        if (!activeItem) return;
        activeItem.style.setProperty('--faq-glow-x', `${Math.round(glowX)}px`);
        activeItem.style.setProperty('--faq-glow-y', `${Math.round(glowY)}px`);
      });
    });

    accordion.addEventListener('pointerleave', () => {
      activeItem = null;
      if (rafId) {
        cancelAnimationFrame(rafId);
        rafId = null;
      }
      accordion.querySelectorAll('.faq-item').forEach((item) => {
        item.style.removeProperty('--faq-glow-x');
        item.style.removeProperty('--faq-glow-y');
      });
    });
  });
}

function bootHome() {
  initScrollRecycle('[data-recycle]');
  initFaqAccordion('[data-faq-accordion]');
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', bootHome);
} else {
  bootHome();
}

document.addEventListener('DOMContentLoaded', () => {
  const section = document.querySelector('#invitation-letter.invitation-section');
  const card = section?.querySelector('.invitation-card');
  if (!section || !card) return;

  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    section.dataset.recycleState = 'visible';
    card.classList.add('is-visible');
    return;
  }

  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        const isVisible = entry.isIntersecting;
        section.dataset.recycleState = isVisible ? 'visible' : 'hidden';
        card.classList.toggle('is-visible', isVisible);
      });
    },
    {
      threshold: 0.18,
      rootMargin: '0px 0px -40px 0px',
    }
  );

  observer.observe(section);
});
