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
