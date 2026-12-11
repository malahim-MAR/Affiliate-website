(function () {
  'use strict';
  var root = document.getElementById('ews-product-data');
  if (!root) return;
  var tablist = root.querySelector('[role="tablist"]');
  var tabs = Array.prototype.slice.call(tablist.querySelectorAll('[role="tab"]'));
  function selectTab(index, focus) {
    tabs.forEach(function (tab, i) {
      var active = index === i;
      tab.setAttribute('aria-selected', String(active));
      tab.tabIndex = active ? 0 : -1;
      var panel = document.getElementById(tab.getAttribute('aria-controls'));
      panel.hidden = !active;
      panel.setAttribute('role', 'tabpanel');
    });
    if (focus) tabs[index].focus();
  }
  tabs.forEach(function (tab, i) {
    tab.addEventListener('click', function () { selectTab(i, false); });
    tab.addEventListener('keydown', function (event) {
      var next;
      if (event.key === 'ArrowRight' || event.key === 'ArrowDown') next = (i + 1) % tabs.length;
      else if (event.key === 'ArrowLeft' || event.key === 'ArrowUp') next = (i + tabs.length - 1) % tabs.length;
      else if (event.key === 'Home') next = 0;
      else if (event.key === 'End') next = tabs.length - 1;
      else return;
      event.preventDefault(); selectTab(next, true);
    });
  });
  tablist.hidden = false;
  selectTab(0, false);
  // Reveal the relevant tab if a native input fails validation while hidden.
  root.addEventListener('invalid', function (event) {
    var panel = event.target.closest('.ews-admin-panel');
    if (!panel || !panel.hidden) return;
    tabs.forEach(function (tab, i) { if (tab.getAttribute('aria-controls') === panel.id) selectTab(i, false); });
  }, true);
  function updateStore() {
    var selected = root.querySelector('input[name="ews_store"]:checked');
    if (!selected) return;
    var store = selected.value;
    var name = ({A:'Amazon',W:'Walmart',T:'TikTok',E:'eBay'})[store];
    var preview = root.querySelector('[data-ews-preview]');
    if (preview) { preview.classList.remove('A','W','T','E'); preview.classList.add(store); preview.firstChild.nodeValue = 'Buy on ' + name + ' '; }
    var label = document.querySelector('[data-ews-store-label]');
    if (label) { label.classList.remove('A','W','T','E'); label.classList.add(store); label.textContent = name; }
  }
  root.querySelectorAll('input[name="ews_store"]').forEach(function (input) { input.addEventListener('change', updateStore); });
  updateStore();
}());
