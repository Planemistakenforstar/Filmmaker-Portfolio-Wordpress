(() => {
  const responsiveMenus = document.querySelectorAll(
    '.wp-block-navigation__responsive-container'
  );
  const resetTimers = new WeakMap();

  const setSubmenuExpanded = (toggle, expanded) => {
    toggle.setAttribute('aria-expanded', String(expanded));

    const item = toggle.parentElement;
    item.classList.toggle('submenu-is-expanded', expanded);
    const submenu = toggle.parentElement.querySelector(
      ':scope > .wp-block-navigation__submenu-container'
    );
    if (submenu) {
      submenu.hidden = !expanded;
    }
  };

  responsiveMenus.forEach((menu) => {
    const collapseSubmenus = () => {
      menu
        .querySelectorAll('.wp-block-navigation-submenu__toggle')
        .forEach((toggle) => setSubmenuExpanded(toggle, false));
    };

    const observer = new MutationObserver(() => {
      if (menu.classList.contains('is-menu-open')) {
        collapseSubmenus();
        const timer = window.setTimeout(() => {
          if (menu.classList.contains('is-menu-open')) {
            collapseSubmenus();
          }
        }, 150);
        resetTimers.set(menu, timer);
      } else {
        const timer = resetTimers.get(menu);
        if (timer) {
          window.clearTimeout(timer);
          resetTimers.delete(menu);
        }
        collapseSubmenus();
      }
    });

    observer.observe(menu, {
      attributes: true,
      attributeFilter: ['class'],
    });

    if (menu.classList.contains('is-menu-open')) {
      collapseSubmenus();
    }
  });

  document.addEventListener(
    'click',
    (event) => {
      if (!(event.target instanceof Element)) {
        return;
      }

      const toggle = event.target.closest(
        '.wp-block-navigation__responsive-container.is-menu-open .wp-block-navigation-submenu__toggle'
      );
      if (!toggle) {
        return;
      }

      const menu = toggle.closest('.wp-block-navigation__responsive-container');
      const timer = resetTimers.get(menu);
      if (timer) {
        window.clearTimeout(timer);
        resetTimers.delete(menu);
      }

      event.preventDefault();
      event.stopImmediatePropagation();
      setSubmenuExpanded(toggle, !toggle.parentElement.classList.contains('submenu-is-expanded'));
    },
    true
  );
})();
