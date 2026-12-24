/*
 * Chatbot widget. Kisi bhi website mein yeh ek line se lagta hai:
 * <script src="https://aapka-app.com/widget.js" data-bot="BOT_PUBLIC_KEY"></script>
 * Shadow DOM use hota hai taake host site ki CSS is ko kharab na kare.
 */
(function () {
  var script = document.currentScript;
  if (!script) return;
  var botId = script.getAttribute('data-bot');
  if (!botId) return;
  var api = new URL(script.src).origin + '/api/bot/' + encodeURIComponent(botId);

  fetch(api + '/config', { headers: { Accept: 'application/json' } })
    .then(function (r) { if (!r.ok) throw new Error('config ' + r.status); return r.json(); })
    .then(build)
    .catch(function (e) { console.error('[chatbot]', e); });

  // Rang halka ho to text kala, gehra ho to safed
  function textOn(hex) {
    hex = String(hex).replace('#', '');
    if (hex.length === 3) hex = hex.split('').map(function (c) { return c + c; }).join('');
    var r = parseInt(hex.substr(0, 2), 16), g = parseInt(hex.substr(2, 2), 16), b = parseInt(hex.substr(4, 2), 16);
    return (0.299 * r + 0.587 * g + 0.114 * b) > 160 ? '#111111' : '#ffffff';
  }

  function build(cfg) {
    var color = cfg.color || '#2563eb';
    var host = document.createElement('div');
    document.body.appendChild(host);
    var root = host.attachShadow({ mode: 'open' });

    root.innerHTML =
      '<style>' +
      '*{box-sizing:border-box;font-family:system-ui,Segoe UI,Arial,sans-serif}' +
      '.fab{position:fixed;right:20px;bottom:20px;width:56px;height:56px;border-radius:50%;border:0;background:var(--c);color:var(--t);font-size:26px;cursor:pointer;box-shadow:0 4px 14px rgba(0,0,0,.3);z-index:2147483647}' +
      '.panel{position:fixed;right:20px;bottom:88px;width:340px;max-width:calc(100vw - 40px);height:460px;max-height:calc(100vh - 110px);background:#fff;border-radius:14px;box-shadow:0 8px 30px rgba(0,0,0,.25);display:none;flex-direction:column;overflow:hidden;z-index:2147483647}' +
      '.panel.open{display:flex}' +
      '.head{background:var(--c);color:var(--t);padding:14px 16px;font-weight:600}' +
      '.msgs{flex:1;overflow-y:auto;padding:12px;background:#f5f6f8;display:flex;flex-direction:column;gap:8px}' +
      '.m{max-width:85%;padding:8px 12px;border-radius:12px;font-size:14px;line-height:1.45;white-space:pre-wrap;word-wrap:break-word}' +
      '.m.bot{background:#fff;color:#222;align-self:flex-start;border:1px solid #e5e7eb}' +
      '.m.user{background:var(--c);color:var(--t);align-self:flex-end}' +
      '.row{display:flex;gap:6px;padding:10px;border-top:1px solid #e5e7eb;background:#fff}' +
      '.row input{flex:1;border:1px solid #d1d5db;border-radius:8px;padding:9px 10px;font-size:14px;outline:none}' +
      '.row button{border:0;border-radius:8px;padding:0 14px;background:var(--c);color:var(--t);cursor:pointer;font-size:14px}' +
      '.row button:disabled{opacity:.6;cursor:default}' +
      '</style>' +
      '<div class="wrap">' +
      '<button class="fab" aria-label="Chat"></button>' +
      '<div class="panel"><div class="head"></div><div class="msgs"></div>' +
      '<div class="row"><input type="text" maxlength="500" placeholder="Sawal likhein..."><button>Bhejein</button></div>' +
      '</div></div>';

    var $ = function (s) { return root.querySelector(s); };
    var wrap = $('.wrap');
    wrap.style.setProperty('--c', color);
    wrap.style.setProperty('--t', textOn(color));

    $('.head').textContent = cfg.name || 'Assistant';
    $('.fab').textContent = '\uD83D\uDCAC';
    $('.fab').onclick = function () { $('.panel').classList.toggle('open'); };

    function add(text, who) {
      var d = document.createElement('div');
      d.className = 'm ' + who;
      d.textContent = text; // textContent: HTML inject nahi ho sakta
      $('.msgs').appendChild(d);
      $('.msgs').scrollTop = 1e9;
      return d;
    }
    add(cfg.greeting || 'Assalam o Alaikum!', 'bot');

    var input = $('.row input'), btn = $('.row button');
    var history = []; // aakhri sawal-jawab, taake "uski fees?" jaise follow-up sawal samajh aayein

    // Markdown ki nishaniyan (** aur #) hata do, chat mein saada text dikhao
    function clean(t) {
      return String(t).replace(/\*\*/g, '').replace(/^#+\s*/gm, '').trim();
    }

    function send() {
      var text = input.value.trim();
      if (!text || btn.disabled) return;
      input.value = '';
      add(text, 'user');
      var wait = add('...', 'bot');
      btn.disabled = true;

      var ctrl = window.AbortController ? new AbortController() : null;
      var timer = setTimeout(function () { if (ctrl) ctrl.abort(); }, 50000);

      fetch(api + '/chat', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify({ message: text, history: history.slice(-6) }),
        signal: ctrl ? ctrl.signal : undefined
      })
        .then(function (r) {
          return r.json().catch(function () { return {}; }).then(function (d) { return { ok: r.ok, d: d || {} }; });
        })
        .then(function (x) {
          var reply = clean(x.d.reply || 'Maazrat, kuch masla aa gaya.');
          wait.textContent = reply;
          if (x.ok && x.d.reply) {
            history.push({ role: 'user', content: text }, { role: 'assistant', content: reply });
            if (history.length > 12) history.splice(0, history.length - 12);
          }
        })
        .catch(function () { wait.textContent = 'Network ka masla hai. Dobara try karein.'; })
        .then(function () {
          clearTimeout(timer);
          btn.disabled = false;
          $('.msgs').scrollTop = 1e9;
        });
    }

    btn.onclick = send;
    input.onkeydown = function (e) { if (e.key === 'Enter') send(); };
  }
})();
