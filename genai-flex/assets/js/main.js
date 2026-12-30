(() => {
  const root = document.documentElement;
  const toggle = document.querySelector('.theme-toggle');
  const storageKey = 'genai-flex-theme';

  function setTheme(mode) {
    root.dataset.theme = mode;
    try {
      localStorage.setItem(storageKey, mode);
    } catch (error) {
      // Theme preference storage may be unavailable in private browsing.
    }
  }

  if (!toggle) {
    return;
  }

  let savedTheme = 'light';
  try {
    savedTheme = localStorage.getItem(storageKey) || 'light';
  } catch (error) {
    // Use the default light theme if storage is unavailable.
  }

  setTheme(savedTheme);
  toggle.addEventListener('click', () => {
    const currentTheme = root.dataset.theme === 'dark' ? 'dark' : 'light';
    setTheme(currentTheme === 'dark' ? 'light' : 'dark');
  });
})();

// Header: shrink on scroll, and the tablet/mobile menu drawer.
(() => {
  const header = document.querySelector('.gaf-header');
  if (!header) {
    return;
  }
  const button = header.querySelector('.gaf-menu-toggle');
  const nav = header.querySelector('#gaf-primary-nav');
  const desktop = window.matchMedia('(min-width: 1024px)');

  let ticking = false;
  const onScroll = () => {
    if (ticking) {
      return;
    }
    ticking = true;
    window.requestAnimationFrame(() => {
      header.classList.toggle('is-scrolled', window.scrollY > 12);
      ticking = false;
    });
  };
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  if (!button || !nav) {
    return;
  }

  const setOpen = (open) => {
    header.classList.toggle('nav-open', open);
    document.body.classList.toggle('gaf-nav-locked', open);
    button.setAttribute('aria-expanded', open ? 'true' : 'false');
    button.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
    if (open) {
      const first = nav.querySelector('a');
      if (first) {
        first.focus({ preventScroll: true });
      }
    }
  };

  button.addEventListener('click', () => setOpen(!header.classList.contains('nav-open')));
  nav.addEventListener('click', (event) => {
    if (event.target.closest('a')) {
      setOpen(false);
    }
  });
  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && header.classList.contains('nav-open')) {
      setOpen(false);
      button.focus();
    }
  });
  document.addEventListener('click', (event) => {
    if (header.classList.contains('nav-open') && !header.contains(event.target)) {
      setOpen(false);
    }
  });
  const onBreakpoint = () => {
    if (desktop.matches) {
      setOpen(false);
    }
  };
  if (desktop.addEventListener) {
    desktop.addEventListener('change', onBreakpoint);
  } else if (desktop.addListener) {
    desktop.addListener(onBreakpoint);
  }
})();
