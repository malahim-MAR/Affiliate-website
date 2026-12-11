(function () {
  const header = document.querySelector('header .wrap');
  const source = header && header.querySelector('nav');
  if (!source || typeof HTMLDialogElement === 'undefined') return;

  const toggle = document.createElement('button');
  toggle.className = 'menu-toggle';
  toggle.type = 'button';
  toggle.setAttribute('aria-label', 'Open navigation menu');
  toggle.setAttribute('aria-expanded', 'false');
  toggle.setAttribute('aria-controls', 'mobile-menu');
  toggle.innerHTML = '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M3 6h18M3 12h18M3 18h18"/></svg>';
  header.appendChild(toggle);

  const dialog = document.createElement('dialog');
  dialog.id = 'mobile-menu';
  dialog.className = 'mobile-menu';
  dialog.setAttribute('aria-labelledby', 'menu-title');
  dialog.innerHTML = '<div class="menu-heading"><span id="menu-title">Explore Pure Elegance</span><button class="menu-close" type="button" aria-label="Close navigation menu" autofocus>Ã—</button></div>';
  const nav = source.cloneNode(true);
  nav.setAttribute('aria-label', 'Mobile navigation');
  nav.querySelectorAll('[id]').forEach(el => el.removeAttribute('id'));
  dialog.appendChild(nav);
  document.body.appendChild(dialog);
  document.documentElement.classList.add('has-mobile-menu');
  const breakpoint = window.matchMedia('(max-width: 1200px)');
  const search = header.querySelector('.search');
  const searchHome = document.createComment('Desktop search position');
  if (search) search.before(searchHome);
  const searchSlot = document.createElement('div');
  searchSlot.className = 'menu-search';
  dialog.insertBefore(searchSlot, nav);
  // The homepage uses live search in a label; give it a submit action in the menu.
  let mobileSearch = search;
  if (search && search.tagName !== 'FORM') {
    mobileSearch = document.createElement('form');
    mobileSearch.action = peConfig.collection;
    const type = document.createElement('input'); type.type = 'hidden'; type.name = 'post_type'; type.value = 'ews_product'; mobileSearch.appendChild(type);
    search.querySelector('input').name = 'q';
    const submit = document.createElement('button');
    submit.type = 'submit';
    submit.textContent = 'Search';
    mobileSearch.appendChild(submit);
  }
  function placeSearch() {
    if (!search) return;
    if (breakpoint.matches) {
      if (mobileSearch !== search) mobileSearch.prepend(search);
      searchSlot.appendChild(mobileSearch);
    } else {
      searchHome.after(search);
      if (mobileSearch !== search) mobileSearch.remove();
    }
  }
  placeSearch();

  function close() { if (dialog.open) dialog.close(); }
  toggle.addEventListener('click', () => {
    dialog.showModal();
    toggle.setAttribute('aria-expanded', 'true');
    document.documentElement.classList.add('menu-open');
  });
  dialog.querySelector('.menu-close').addEventListener('click', close);
  dialog.addEventListener('keydown', event => {
    if (event.key !== 'Tab') return;
    const items = Array.from(dialog.querySelectorAll('button, a[href], input'));
    const first = items[0];
    const last = items[items.length - 1];
    if (event.shiftKey && document.activeElement === first) {
      event.preventDefault();
      last.focus();
    } else if (!event.shiftKey && document.activeElement === last) {
      event.preventDefault();
      first.focus();
    }
  });
  dialog.addEventListener('click', event => {
    if (event.target.closest('a')) close();
    if (event.target === dialog) {
      const box = dialog.getBoundingClientRect();
      if (event.clientX < box.left || event.clientX > box.right || event.clientY < box.top || event.clientY > box.bottom) close();
    }
  });
  dialog.addEventListener('close', () => {
    toggle.setAttribute('aria-expanded', 'false');
    document.documentElement.classList.remove('menu-open');
    if (breakpoint.matches) toggle.focus();
  });
  breakpoint.addEventListener('change', event => {
    if (!event.matches) close();
    placeSearch();
  });
})();
