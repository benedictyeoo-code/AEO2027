const AEO_HISTORY = [
  { year: '2012', theme: 'Inspiring Asia', logo: '/images/AEOlogo/2012.png', scale: 1.5 },
  { year: '2013', theme: 'Asia In Tune', logo: '/images/AEOlogo/2013.png', scale: 1.22 },
  { year: '2014', theme: 'Apex In Youth', logo: '/images/AEOlogo/2014.png', scale: 1.55 },
  { year: '2015', theme: 'Tribe Of Aces', logo: '/images/AEOlogo/2015.png', scale: 1.4 },
  { year: '2016', theme: 'Radiate Your Light', logo: '/images/AEOlogo/2016.png', scale: 1.9 },
  { year: '2017', theme: 'Live Your Aspiration', logo: '/images/AEOlogo/2017.png', scale: 1.6 },
  { year: '2018', theme: 'Discover Your Extraordinary', logo: '/images/AEOlogo/2018.png', scale: 1.4 },
  { year: '2019', theme: 'Broaden Your Horizon', logo: '/images/AEOlogo/2019.png', scale: 1 },
  { year: '2020', theme: 'Manifest Your Dream', logo: '/images/AEOlogo/2020.png', scale: 1.2 },
  { year: '2021', theme: 'Exceed Our Possibilities', logo: '/images/AEOlogo/2021.png', scale: 1.17 },
  { year: '2022', theme: 'Echo Your Forte', logo: '/images/AEOlogo/2022.png', scale: 1.4 },
  { year: '2023', theme: 'Unveil Your Sparks', logo: '/images/AEOlogo/2023.png', scale: 1.7 },
  { year: '2027', theme: 'Convey Your Essence', logo: '/images/AEOlogo/2027.png', scale: 1.13 },
];

function observeTimelineElements(elements, options = {}) {
  const list = Array.from(elements || []).filter(Boolean);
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

  const syncInitialVisibility = () => {
    const vh = window.innerHeight || document.documentElement.clientHeight;
    list.forEach((el) => {
      const rect = el.getBoundingClientRect();
      if (rect.top < vh && rect.bottom > 0) {
        el.classList.add('is-visible');
      }
    });
  };

  requestAnimationFrame(() => {
    list.forEach((el) => observer.observe(el));
    syncInitialVisibility();
  });
}

document.addEventListener('DOMContentLoaded', () => {
  const container = document.getElementById('zigzagTimeline');
  if (container) {
    container.innerHTML = AEO_HISTORY.map((item, index) => {
      const sideClass = index % 2 === 0 ? 'zigzag-item--left' : 'zigzag-item--right';
      const scale = item.scale ?? 1;
      const label = item.edition ? `${item.edition} (${item.year})` : `AEO ${item.year}`;
      return `
        <article class="zigzag-item ${sideClass}">
          <div class="zigzag-card">
            <div class="zigzag-year">${item.year}</div>
            <div class="zigzag-body">
              <div class="zigzag-logo-box">
                <img
                  src="${item.logo}"
                  alt="${label} logo"
                  class="zigzag-logo"
                  style="--logo-scale: ${scale};"
                />
              </div>
              <div>
                <h3 class="zigzag-theme">${item.theme}</h3>
              </div>
            </div>
          </div>
        </article>
      `;
    }).join('');

    observeTimelineElements(container.querySelectorAll('.zigzag-item'), {
      threshold: 0.15,
      rootMargin: '0px 0px -40px 0px',
    });
  }

  observeTimelineElements(document.querySelectorAll('.aboutAEO, .pm-section'), {
    threshold: 0.05,
    rootMargin: '0px 0px -24px 0px',
  });
});
