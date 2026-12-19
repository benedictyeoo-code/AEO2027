function smoothScrollToTop(duration = 750) {
  const startY = window.scrollY || window.pageYOffset || 0;
  if (startY <= 0) return;

  const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (prefersReduced) {
    window.scrollTo(0, 0);
    return;
  }

  const startTime = performance.now();
  const easeOutCubic = (t) => 1 - Math.pow(1 - t, 3);

  function step(now) {
    const elapsed = now - startTime;
    const progress = Math.min(elapsed / duration, 1);
    const nextY = Math.round(startY * (1 - easeOutCubic(progress)));

    window.scrollTo(0, nextY);
    if (progress < 1) requestAnimationFrame(step);
  }

  requestAnimationFrame(step);
}

function observeElements(elements, options) {
  const list = Array.from(elements).filter(Boolean);
  if (!list.length) return;

  const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (prefersReduced || !('IntersectionObserver' in window)) {
    list.forEach((el) => el.classList.add('is-visible'));
    return;
  }

  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      entry.target.classList.toggle('is-visible', entry.isIntersecting);
    });
  }, options);

  requestAnimationFrame(() => {
    list.forEach((el) => observer.observe(el));
  });
}

document.addEventListener('click', (e) => {
  const btn = e.target.closest('.back-to-top, .footer-top-btn');
  if (!btn) return;

  e.preventDefault();
  smoothScrollToTop(750);
});

observeElements(document.querySelectorAll('.aeo-footer'), {
    threshold: 0.05,
    rootMargin: '0px 0px -20px 0px',
  });