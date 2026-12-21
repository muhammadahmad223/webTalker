/* WebTalker: chhota sa JavaScript (menu, tabs, copy, toast, loading) */
(function () {
  function toast(msg) {
    var t = document.getElementById('toast');
    if (!t) { t = document.createElement('div'); t.id = 'toast'; t.className = 'toast'; document.body.appendChild(t); }
    t.textContent = msg;
    t.classList.add('show');
    clearTimeout(t._h);
    t._h = setTimeout(function () { t.classList.remove('show'); }, 2600);
  }

  function activateTab(id) {
    var panel = document.getElementById(id);
    if (!panel || !panel.classList.contains('tab-panel')) return false;
    document.querySelectorAll('.tab-panel').forEach(function (p) { p.classList.remove('active'); });
    document.querySelectorAll('.tab').forEach(function (b) { b.classList.toggle('active', b.getAttribute('data-tab') === id); });
    panel.classList.add('active');
    return true;
  }

  document.addEventListener('click', function (e) {
    var tg = e.target.closest('[data-toggle]');
    if (tg) {
      var el = document.getElementById(tg.getAttribute('data-toggle'));
      if (el) el.classList.toggle('open');
    }
    var tab = e.target.closest('[data-tab]');
    if (tab) {
      activateTab(tab.getAttribute('data-tab'));
      history.replaceState(null, '', '#' + tab.getAttribute('data-tab'));
    }
    var cp = e.target.closest('[data-copy]');
    if (cp) {
      var src = document.querySelector(cp.getAttribute('data-copy'));
      if (src) {
        var text = src.textContent.trim();
        var done = function () { toast('Copied to clipboard'); };
        if (navigator.clipboard && window.isSecureContext) {
          navigator.clipboard.writeText(text).then(done);
        } else {
          var ta = document.createElement('textarea');
          ta.value = text; document.body.appendChild(ta); ta.select();
          try { document.execCommand('copy'); done(); } catch (err) { toast('Press Ctrl+C to copy'); }
          document.body.removeChild(ta);
        }
      }
    }
    var demo = e.target.closest('[data-demo]');
    if (demo) { e.preventDefault(); toast(demo.getAttribute('data-demo')); }
  });

  // Create chatbot: crawl mein 10-30 second lagte hain, loading dikhao
  document.querySelectorAll('form[data-loading]').forEach(function (f) {
    f.addEventListener('submit', function () {
      var l = document.getElementById('loading');
      if (l) l.classList.add('show');
    });
  });

  // Analyzer (abhi demo): sample report dikhata hai
  document.querySelectorAll('form[data-analyze]').forEach(function (f) {
    f.addEventListener('submit', function (e) {
      e.preventDefault();
      var r = document.getElementById('report');
      if (r) { r.classList.remove('hidden'); r.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
    });
  });

  if (location.hash) activateTab(location.hash.slice(1));
})();
