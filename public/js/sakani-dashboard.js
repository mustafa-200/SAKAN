/* سكني — تحسينات واجهة فقط: بحث في الصفوف المعروضة، معاينة صور،
   إظهار كلمة السر، تأكيد حذف، ومنع الإرسال المزدوج. لا يغيّر أي رابط أو حقل. */
(function () {
  'use strict';

  /* ---------- جداول: تمرير آمن + بحث فوري في الصفوف المعروضة ---------- */
  document.querySelectorAll('table.table').forEach(function (table, i) {
    var wrap = table.closest('.sakani-table-wrap, .table-responsive');
    if (!wrap) {
      wrap = document.createElement('div');
      wrap.className = 'sakani-table-wrap';
      wrap.tabIndex = 0;
      wrap.setAttribute('role', 'region');
      wrap.setAttribute('aria-label', 'جدول البيانات — قابل للتمرير أفقيًا');
      table.parentNode.insertBefore(wrap, table);
      wrap.appendChild(table);
    }
    var tbody = table.tBodies[0];
    if (!tbody || table.hasAttribute('data-no-search')) return;
    var rows = Array.prototype.filter.call(tbody.rows, function (r) {
      return !r.querySelector('td[colspan]');           // صف حالة الفراغ
    });
    if (!rows.length) return;                            // لا بحث في جدول فارغ

    var tools = document.createElement('div');
    tools.className = 'sk-table-tools';
    var id = 'sk-search-' + (table.id || i);
    tools.innerHTML =
      '<div class="sk-search"><label for="' + id + '">بحث في هذا الجدول</label>' +
      '<input type="search" id="' + id + '" placeholder="ابحث في الصفوف المعروضة…" autocomplete="off"></div>' +
      '<span class="sk-count" role="status" aria-live="polite"></span>';
    wrap.parentNode.insertBefore(tools, wrap);

    var input = tools.querySelector('input');
    var count = tools.querySelector('.sk-count');
    var cols = table.rows[0] ? table.rows[0].cells.length : 1;
    var noResults = document.createElement('tr');
    noResults.className = 'sk-no-results';
    noResults.hidden = true;
    noResults.innerHTML = '<td colspan="' + cols + '">لا توجد نتائج مطابقة في الصفوف المعروضة. جرّب كلمة أخرى أو امسح البحث.</td>';
    tbody.appendChild(noResults);

    function normalize(t) {
      return t.toLowerCase().replace(/[ً-ٰٟ]/g, '')
              .replace(/[إأآ]/g, 'ا').replace(/ى/g, 'ي').replace(/ة/g, 'ه').trim();
    }
    // نص الصف من خلاياه فقط، من غير نص نوافذ تأكيد الحذف المخفية داخله
    var texts = rows.map(function (r) {
      var clone = r.cloneNode(true);
      clone.querySelectorAll('.modal, script, style').forEach(function (n) { n.remove(); });
      return normalize(clone.textContent);
    });
    function render(shown) {
      count.textContent = shown === rows.length
        ? rows.length + ' صف معروض'
        : 'عرض ' + shown + ' من ' + rows.length + ' صف';
      noResults.hidden = shown !== 0;
    }
    render(rows.length);
    input.addEventListener('input', function () {
      var q = normalize(input.value), shown = 0;
      rows.forEach(function (r, n) {
        var hit = !q || texts[n].indexOf(q) !== -1;
        r.hidden = !hit;
        if (hit) shown++;
      });
      render(shown);
    });
    input.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') { input.value = ''; input.dispatchEvent(new Event('input')); }
    });
  });

  /* ---------- معاينة الصور قبل الرفع ---------- */
  document.querySelectorAll('input[type="file"]').forEach(function (input) {
    var box = document.createElement('div');
    box.className = 'sk-previews';
    box.setAttribute('aria-live', 'polite');
    input.insertAdjacentElement('afterend', box);
    var urls = [];
    input.addEventListener('change', function () {
      urls.forEach(URL.revokeObjectURL); urls = []; box.innerHTML = '';
      Array.prototype.forEach.call(input.files || [], function (file) {
        if (!/^image\//.test(file.type)) return;
        var url = URL.createObjectURL(file); urls.push(url);
        var fig = document.createElement('figure');
        var img = document.createElement('img');
        img.src = url; img.alt = 'معاينة: ' + file.name;
        var cap = document.createElement('figcaption');
        cap.textContent = file.name + ' · ' + Math.round(file.size / 1024) + ' ك.ب';
        fig.appendChild(img); fig.appendChild(cap); box.appendChild(fig);
      });
    });
  });

  /* ---------- إظهار / إخفاء كلمة السر ---------- */
  document.querySelectorAll('input[type="password"]').forEach(function (input) {
    if (input.closest('.sakani-password')) return;
    var wrap = document.createElement('div');
    wrap.className = 'sakani-password';
    input.parentNode.insertBefore(wrap, input);
    wrap.appendChild(input);
    var btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'sk-pass-toggle';
    btn.textContent = 'إظهار';
    btn.setAttribute('aria-pressed', 'false');
    btn.setAttribute('aria-label', 'إظهار كلمة السر');
    btn.addEventListener('click', function () {
      var show = input.type === 'password';
      input.type = show ? 'text' : 'password';
      btn.textContent = show ? 'إخفاء' : 'إظهار';
      btn.setAttribute('aria-pressed', String(show));
      btn.setAttribute('aria-label', show ? 'إخفاء كلمة السر' : 'إظهار كلمة السر');
      input.focus();
    });
    wrap.appendChild(btn);
  });

  /* ---------- تأكيد الحذف + منع الإرسال المزدوج ---------- */
  document.querySelectorAll('form').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      var method = form.querySelector('input[name="_method"]');
      var isDelete = method && method.value.toUpperCase() === 'DELETE';
      var message = form.getAttribute('data-confirm');
      // حذف بلا نافذة تأكيد وبلا confirm مضمّن في الزر: نطلب تأكيدًا هنا
      if (!message && isDelete && document.body.classList.contains('sakani-admin')
          && !form.closest('.modal') && !form.querySelector('[onclick*="confirm"]')) {
        message = 'هل أنت متأكد من الحذف؟ هذا الإجراء لا يمكن التراجع عنه.';
      }
      if (message && !window.confirm(message)) { e.preventDefault(); return; }
      if (form.dataset.skSubmitted) { e.preventDefault(); return; }
      form.dataset.skSubmitted = '1';
      form.setAttribute('aria-busy', 'true');
      // التعطيل بعد أن يلتقط المتصفح الإرسال، حتى لا يُلغى الإرسال نفسه
      setTimeout(function () {
        form.querySelectorAll('button[type="submit"], input[type="submit"], button:not([type])')
          .forEach(function (b) { b.disabled = true; b.classList.add('is-submitting'); });
      }, 0);
    });
  });
  // الرجوع بزر المتصفح لا يترك النموذج معطّلًا
  window.addEventListener('pageshow', function () {
    document.querySelectorAll('form[data-sk-submitted]').forEach(function (f) {
      delete f.dataset.skSubmitted; f.removeAttribute('aria-busy');
      f.querySelectorAll('.is-submitting').forEach(function (b) { b.disabled = false; b.classList.remove('is-submitting'); });
    });
  });

  /* ---------- Select2 إن وُجد (كان محمّلًا ولا يُفعَّل أبدًا) ---------- */
  if (window.jQuery && jQuery.fn.select2) {
    jQuery('select[multiple]').each(function () {
      jQuery(this).select2({ dir: 'rtl', width: '100%', placeholder: 'اختر…', allowClear: true });
    });
  }
})();
