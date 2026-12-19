async function copyContactValue(text) {
  if (navigator.clipboard && window.isSecureContext) {
    try {
      await navigator.clipboard.writeText(text);
      return true;
    } catch {
      // Lanjut ke fallback
    }
  }

  const textarea = document.createElement('textarea');
  textarea.value = text;
  textarea.setAttribute('readonly', '');
  textarea.style.position = 'fixed';
  textarea.style.top = '0';
  textarea.style.left = '-9999px';
  document.body.appendChild(textarea);

  textarea.focus();
  textarea.select();

  let copied = false;
  try {
    copied = document.execCommand('copy');
  } catch {
    copied = false;
  }

  document.body.removeChild(textarea);
  return copied;
}

document.addEventListener('DOMContentLoaded', () => {
  // 1. Copy buttons (Email & Phone)
  const copyButtons = document.querySelectorAll('.copy-btn, .copy-email-btn');
  copyButtons.forEach((btn) => {
    btn.addEventListener('click', async () => {
      const value = (btn.dataset.copy || btn.dataset.email || '').trim();
      if (!value) return;

      const originalLabel = btn.textContent;
      const copied = await copyContactValue(value);

      btn.textContent = copied ? 'Copied!' : 'Failed';
      btn.disabled = true;

      window.setTimeout(() => {
        btn.textContent = originalLabel;
        btn.disabled = false;
      }, 1600);
    });
  });

  // 2. Reveal transition (.contact-section)
  const contactSection = document.querySelector('.contact-section');
  if (!contactSection) return;

  const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (prefersReduced || !('IntersectionObserver' in window)) {
    contactSection.classList.add('is-visible');
    return;
  }

  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        contactSection.classList.toggle('is-visible', entry.isIntersecting);
      });
    },
    {
      threshold: 0.05,
      rootMargin: '0px 0px -24px 0px',
    }
  );

  const syncInitialVisibility = () => {
    const vh = window.innerHeight || document.documentElement.clientHeight;
    const rect = contactSection.getBoundingClientRect();
    if (rect.top < vh && rect.bottom > 0) {
      contactSection.classList.add('is-visible');
    }
  };

  requestAnimationFrame(() => {
    observer.observe(contactSection);
    syncInitialVisibility();
  });
});

document.addEventListener('click', (e) => {
  const link = e.target.closest('a[href^="#"]');
  if (!link) return;

  const targetId = link.getAttribute('href').slice(1);
  if (!targetId) return;

  const targetEl = document.getElementById(targetId);
  if (!targetEl) return;

  e.preventDefault();

  const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  targetEl.scrollIntoView({
    behavior: prefersReduced ? 'auto' : 'smooth',
    block: 'start',
  });
});
