// Sakani public site: navigation, on-page property search, gallery, form guards.
(function () {
  'use strict';
  var burger = document.querySelector('[data-sk-burger]');
  var panel = document.getElementById('sk-nav-panel');
  if (burger && panel) burger.addEventListener('click', function () {
    var open = panel.classList.toggle('open');
    burger.setAttribute('aria-expanded', open);
  });
  var user = document.querySelector('[data-sk-user]');
  if (user) {
    var btn = user.querySelector('button');
    btn.addEventListener('click', function () {
      btn.setAttribute('aria-expanded', user.classList.toggle('open'));
    });
    document.addEventListener('click', function (e) {
      if (!user.contains(e.target)) { user.classList.remove('open'); btn.setAttribute('aria-expanded', 'false'); }
    });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') user.classList.remove('open'); });
  }

  // Properties: filters ONLY the cards already rendered on this page.
  var grid = document.querySelector('[data-sk-properties]');
  if (grid) {
    var input = document.getElementById('sk-q'), sort = document.getElementById('sk-sort'),
        count = document.getElementById('sk-count'), empty = document.getElementById('sk-empty'),
        cards = Array.prototype.slice.call(grid.children),
        norm = function (s) { return (s || '').toLowerCase().replace(/[إأآ]/g, 'ا').replace(/ة/g, 'ه').replace(/ى/g, 'ي').replace(/[\u064B-\u0652]/g, ''); };
    var q = new URLSearchParams(location.search).get('q');
    if (q && input) input.value = q;
    function apply() {
      var term = norm(input.value.trim()), visible = 0;
      cards.forEach(function (c) {
        var show = !term || norm(c.dataset.search).indexOf(term) > -1;
        c.hidden = !show; if (show) visible++;
      });
      var mode = sort.value, ordered = cards.slice();
      if (mode === 'price-asc') ordered.sort(function (a, b) { return a.dataset.price - b.dataset.price; });
      if (mode === 'price-desc') ordered.sort(function (a, b) { return b.dataset.price - a.dataset.price; });
      if (mode === 'rooms-desc') ordered.sort(function (a, b) { return b.dataset.rooms - a.dataset.rooms; });
      ordered.forEach(function (c) { grid.appendChild(c); });
      count.textContent = 'معروض الآن ' + visible + ' من ' + cards.length + ' سكن';
      empty.hidden = visible !== 0; grid.hidden = visible === 0;
    }
    input.addEventListener('input', apply); sort.addEventListener('change', apply);
    document.querySelectorAll('[data-sk-reset]').forEach(function (b) {
      b.addEventListener('click', function () { input.value = ''; sort.value = 'default'; apply(); input.focus(); });
    });
    apply();
  }

  // Gallery + lightbox
  var main = document.querySelector('[data-sk-gallery-main]');
  if (main) {
    document.querySelectorAll('[data-sk-thumb]').forEach(function (t) {
      t.addEventListener('click', function () {
        main.src = t.dataset.src; main.alt = t.dataset.alt || main.alt;
        document.querySelectorAll('[data-sk-thumb]').forEach(function (x) { x.setAttribute('aria-current', x === t); });
      });
    });
    var dlg = document.getElementById('sk-lightbox');
    if (dlg && dlg.showModal) {
      main.addEventListener('click', function () { dlg.querySelector('img').src = main.src; dlg.querySelector('img').alt = main.alt; dlg.showModal(); });
      dlg.querySelector('button').addEventListener('click', function () { dlg.close(); });
      dlg.addEventListener('click', function (e) { if (e.target === dlg) dlg.close(); });
    }
  }

  document.querySelectorAll('[data-sk-toggle-pw]').forEach(function (b) {
    b.addEventListener('click', function () {
      var f = document.getElementById(b.dataset.skTogglePw), show = f.type === 'password';
      f.type = show ? 'text' : 'password';
      b.setAttribute('aria-label', show ? 'إخفاء كلمة السر' : 'إظهار كلمة السر');
      b.querySelector('i').className = show ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye';
    });
  });

  // Prevent double submission (after native validation passes)
  document.querySelectorAll('form[data-sk-once]').forEach(function (form) {
    form.addEventListener('submit', function () {
      var b = form.querySelector('[type="submit"]');
      if (b) { b.disabled = true; b.dataset.label = b.textContent; b.textContent = 'جارٍ الإرسال…'; }
    });
  });
})();
