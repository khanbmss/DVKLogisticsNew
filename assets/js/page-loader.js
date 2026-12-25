(() => {
  const pageLoader = document.getElementById('page-loader');
  if (!pageLoader) return;

  const startedAt = Date.now();
  let hideScheduled = false;
  const hidePageLoader = () => {
    if (hideScheduled) return;
    hideScheduled = true;

    const delay = Math.max(0, 500 - (Date.now() - startedAt));
    window.setTimeout(() => {
      pageLoader.classList.add('is-hidden');
      window.setTimeout(() => pageLoader.remove(), 400);
    }, delay);
  };

  if (document.readyState === 'complete') hidePageLoader();
  else window.addEventListener('load', hidePageLoader, { once: true });
  window.setTimeout(hidePageLoader, 8000);
})();
