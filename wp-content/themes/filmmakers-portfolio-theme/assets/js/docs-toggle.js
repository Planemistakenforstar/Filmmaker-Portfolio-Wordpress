document.addEventListener('click', (event) => {
  if (!(event.target instanceof Element)) {
    return;
  }

  const button = event.target.closest('[data-info-toggle]');
  if (!button) {
    return;
  }

  const panelId = button.getAttribute('aria-controls');
  const panel = panelId ? document.getElementById(panelId) : null;
  if (!panel) {
    return;
  }

  const expanded = button.getAttribute('aria-expanded') === 'true';
  const isOpening = !expanded;
  const entry = button.closest('.docs-entry');

  button.setAttribute('aria-expanded', String(isOpening));
  panel.setAttribute('aria-hidden', String(!isOpening));
  const openLabel = button.getAttribute('data-open-label') || 'Hide details ↑';
  const closedLabel = button.getAttribute('data-closed-label') || 'Show details ↓';
  button.textContent = isOpening ? openLabel : closedLabel;

  if (isOpening) {
    if (entry) {
      entry.classList.add('has-details');
    }
    panel.hidden = false;
    requestAnimationFrame(() => {
      if (button.getAttribute('aria-expanded') === 'true') {
        panel.classList.add('is-open');
      }
    });
  } else {
    const wasOpen = panel.classList.contains('is-open');
    panel.classList.remove('is-open');

    if (!wasOpen || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      panel.hidden = true;
      if (entry) {
        entry.classList.remove('has-details');
      }
      return;
    }

    const hidePanelAfterTransition = (transitionEvent) => {
      if (transitionEvent.target !== panel || transitionEvent.propertyName !== 'grid-template-rows') {
        return;
      }

      panel.removeEventListener('transitionend', hidePanelAfterTransition);
      if (button.getAttribute('aria-expanded') === 'false') {
        panel.hidden = true;
        if (entry) {
          entry.classList.remove('has-details');
        }
      }
    };
    panel.addEventListener('transitionend', hidePanelAfterTransition);
  }
});
