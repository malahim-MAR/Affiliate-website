(function () {
  const side = document.getElementById('side');
  const toggle = document.getElementById('fb');
  if (!side || !toggle || typeof HTMLDialogElement === 'undefined') return;
  const home = document.createComment('Desktop filter position');
  side.before(home);
  const dialog = document.createElement('dialog');
  dialog.className = 'mobile-menu filter-drawer';
  dialog.id = 'filter-drawer';
  dialog.setAttribute('aria-labelledby', 'filter-title');
  dialog.innerHTML = '<div class="menu-heading"><span id="filter-title">Filter products</span><button class="menu-close" type="button" aria-label="Close filters" autofocus>×</button></div>';
  const done = document.createElement('button');
  done.type = 'button';
  done.className = 'filter-done';
  done.textContent = 'Show results';
  dialog.appendChild(done);
  document.body.appendChild(dialog);
  document.documentElement.classList.add('has-filter-drawer');
  toggle.setAttribute('aria-controls', dialog.id);
  toggle.setAttribute('aria-expanded', 'false');
  const breakpoint = matchMedia('(max-width: 1200px)');
  function close() { if (dialog.open) dialog.close(); }
  function placeFilters() {
    if (breakpoint.matches) dialog.insertBefore(side, done);
    else { close(); home.after(side); }
  }
  placeFilters();
  breakpoint.addEventListener('change', placeFilters);
  toggle.onclick = function () {
    dialog.showModal();
    toggle.setAttribute('aria-expanded', 'true');
    document.documentElement.classList.add('filters-open');
  };
  dialog.querySelector('.menu-close').onclick = close;
  done.onclick = close;
  dialog.addEventListener('close', () => {
    document.documentElement.classList.remove('filters-open');
    toggle.setAttribute('aria-expanded', 'false');
    if (breakpoint.matches) toggle.focus();
  });
  dialog.addEventListener('click', event => {
    const box = dialog.getBoundingClientRect();
    if (event.target === dialog && (event.clientX < box.left || event.clientX > box.right || event.clientY < box.top || event.clientY > box.bottom)) close();
  });
  dialog.addEventListener('keydown', event => {
    if (event.key !== 'Tab') return;
    const first = dialog.querySelector('.menu-close');
    if (event.shiftKey && document.activeElement === first) { event.preventDefault(); done.focus(); }
    else if (!event.shiftKey && document.activeElement === done) { event.preventDefault(); first.focus(); }
  });
})();
