/* GIFTORY — interaksi frontend (vanilla JS, tanpa dependensi) */
(function () {
  'use strict';
  var $ = function (s, c) { return (c || document).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ---------- tema ---------- */
  function applyThemeIcons() {
    var dark = document.documentElement.getAttribute('data-theme') === 'dark';
    $$('.t-moon').forEach(function (e) { e.style.display = dark ? 'none' : ''; });
    $$('.t-sun').forEach(function (e) { e.style.display = dark ? '' : 'none'; });
  }
  applyThemeIcons();
  $$('[data-theme-toggle]').forEach(function (b) {
    b.addEventListener('click', function () {
      var dark = document.documentElement.getAttribute('data-theme') === 'dark';
      if (dark) document.documentElement.removeAttribute('data-theme'); else document.documentElement.setAttribute('data-theme', 'dark');
      try { localStorage.setItem('giftory-theme', dark ? 'light' : 'dark'); } catch (e) {}
      applyThemeIcons();
    });
  });

  /* ---------- dropdown ---------- */
  $$('[data-dd]').forEach(function (dd) {
    var btn = $('[data-dd-btn]', dd);
    if (!btn) return;
    btn.addEventListener('click', function (e) { e.stopPropagation(); $$('[data-dd].open').forEach(function (o) { if (o !== dd) o.classList.remove('open'); }); dd.classList.toggle('open'); });
  });
  document.addEventListener('click', function () { $$('[data-dd].open').forEach(function (o) { o.classList.remove('open'); }); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') { $$('[data-dd].open').forEach(function (o) { o.classList.remove('open'); }); closeConfirm(); closeDrawer(); } });

  /* ---------- drawer & sidebar admin ---------- */
  var drawer = $('#drawer');
  function closeDrawer() { if (drawer) drawer.classList.remove('open'); }
  $$('[data-drawer-open]').forEach(function (b) { b.addEventListener('click', function () { drawer.classList.add('open'); }); });
  $$('[data-drawer-close]').forEach(function (b) { b.addEventListener('click', closeDrawer); });
  $$('[data-adm-toggle]').forEach(function (b) { b.addEventListener('click', function () { $('#admside').classList.toggle('open'); }); });

  /* ---------- header saat scroll ---------- */
  var hdr = $('#hdr');
  function onScroll() {
    if (hdr) hdr.classList.toggle('is-scrolled', window.scrollY > 40);
    if (!reduce) $$('[data-parallax]').forEach(function (el) {
      var r = el.getBoundingClientRect(); if (r.bottom < 0 || r.top > innerHeight) return;
      var k = parseFloat(el.getAttribute('data-parallax')) || 0.08;
      el.style.transform = 'translate3d(0,' + ((r.top + r.height / 2 - innerHeight / 2) * -k).toFixed(1) + 'px,0)';
    });
  }
  window.addEventListener('scroll', onScroll, { passive: true }); onScroll();

  /* ---------- reveal ---------- */
  requestAnimationFrame(function () { document.documentElement.classList.add('ready'); document.body.classList.add('ready'); });
  $$('.reveal-stagger').forEach(function (g) { Array.prototype.forEach.call(g.children, function (c, i) { c.style.setProperty('--d', (i * 0.09) + 's'); }); });
  if ('IntersectionObserver' in window && !reduce) {
    var io = new IntersectionObserver(function (es) { es.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } }); }, { threshold: 0.12, rootMargin: '0px 0px -6% 0px' });
    $$('.rv').forEach(function (el) { io.observe(el); });
  } else { $$('.rv').forEach(function (el) { el.classList.add('in'); }); }

  /* ---------- count up ---------- */
  $$('[data-count]').forEach(function (el) {
    var target = parseInt(el.getAttribute('data-count'), 10) || 0, pad = parseInt(el.getAttribute('data-pad') || '0', 10);
    var fmt = function (n) { var s = String(n); while (s.length < pad) s = '0' + s; return s; };
    if (reduce) { el.textContent = fmt(target); return; }
    var start = null;
    function step(t) { if (!start) start = t; var p = Math.min((t - start) / 1100, 1); el.textContent = fmt(Math.round(target * (1 - Math.pow(1 - p, 3)))); if (p < 1) requestAnimationFrame(step); }
    requestAnimationFrame(step);
  });

  /* ---------- transisi halaman ---------- */
  var bar = $('#pageload');
  document.addEventListener('click', function (e) {
    var a = e.target.closest && e.target.closest('a[href]');
    if (!a || e.defaultPrevented || e.metaKey || e.ctrlKey || e.shiftKey || a.target === '_blank') return;
    var u = new URL(a.href, location.href);
    if (u.origin !== location.origin || u.pathname === location.pathname && u.search === location.search || a.hasAttribute('download') || u.hash && u.pathname === location.pathname) return;
    if (reduce) return;
    if (bar) bar.style.width = '70%';
    document.body.classList.add('leaving');
  });
  window.addEventListener('pageshow', function (e) { if (e.persisted) { document.body.classList.remove('leaving'); if (bar) bar.style.width = '0'; } });

  /* ---------- toast ---------- */
  $$('.toast').forEach(function (t, i) { setTimeout(function () { t.classList.add('out'); setTimeout(function () { t.remove(); }, 450); }, 5200 + i * 600); t.addEventListener('click', function () { t.remove(); }); });
  window.giftoryToast = function (msg, err) {
    var box = $('#toasts'); if (!box) return;
    var t = document.createElement('div'); t.className = 'toast' + (err ? ' error' : ''); t.textContent = msg; box.appendChild(t);
    setTimeout(function () { t.classList.add('out'); setTimeout(function () { t.remove(); }, 450); }, 3200);
  };

  /* ---------- dialog konfirmasi ---------- */
  var modal = $('#confirm'), pending = null;
  function closeConfirm() { if (modal) modal.classList.remove('open'); pending = null; }
  if (modal) {
    $$('[data-close]', modal).forEach(function (b) { b.addEventListener('click', closeConfirm); });
    $('#cf-ok').addEventListener('click', function () {
      if (!pending) return;
      var f = pending.form, ta = $('#cf-reason');
      if (ta) {
        if (pending.reasonRequired && !ta.value.trim()) { ta.focus(); ta.style.borderColor = '#b3283d'; return; }
        var h = f.querySelector('input[name="' + pending.reasonName + '"]');
        if (!h) { h = document.createElement('input'); h.type = 'hidden'; h.name = pending.reasonName; f.appendChild(h); }
        h.value = ta.value;
      }
      f.setAttribute('data-confirmed', '1'); closeConfirm();
      if (f.requestSubmit) f.requestSubmit(pending.submitter || undefined); else f.submit();
    });
    document.addEventListener('submit', function (e) {
      var f = e.target; if (!f.hasAttribute || !f.hasAttribute('data-confirm') || f.getAttribute('data-confirmed')) return;
      e.preventDefault();
      pending = { form: f, submitter: e.submitter, reasonName: f.getAttribute('data-reason-name'), reasonRequired: f.getAttribute('data-reason-required') === '1' };
      $('#cf-title').textContent = f.getAttribute('data-confirm');
      $('#cf-text').textContent = f.getAttribute('data-confirm-text') || '';
      $('#cf-ok').textContent = f.getAttribute('data-confirm-ok') || 'OK';
      var ex = $('#cf-extra'); ex.innerHTML = '';
      if (pending.reasonName) {
        var l = document.createElement('label'); l.className = 'lbl'; l.setAttribute('for', 'cf-reason'); l.textContent = f.getAttribute('data-reason-label') || '';
        var ta = document.createElement('textarea'); ta.id = 'cf-reason'; ta.className = 'input'; ta.rows = 3; ta.maxLength = 500; ta.placeholder = f.getAttribute('data-reason-placeholder') || '';
        ex.appendChild(l); ex.appendChild(ta);
      }
      modal.classList.add('open'); setTimeout(function () { var t = $('#cf-reason'); if (t) t.focus(); else $('#cf-ok').focus(); }, 60);
    }, true);
  }

  /* ---------- state loading tombol submit ---------- */
  document.addEventListener('submit', function (e) {
    var f = e.target; if (e.defaultPrevented || (f.hasAttribute && f.hasAttribute('data-confirm') && !f.getAttribute('data-confirmed'))) return;
    var b = e.submitter || $('button[type=submit]', f);
    if (b && !b.hasAttribute('data-noload')) { setTimeout(function () { b.classList.add('is-loading'); }, 0); }
  });

  /* ---------- stepper jumlah ---------- */
  $$('[data-qty]').forEach(function (q) {
    var inp = $('input', q); if (!inp) return; var min = parseInt(q.getAttribute('data-min') || '1', 10), max = parseInt(q.getAttribute('data-max') || '100', 10);
    function set(v) { v = Math.max(min, Math.min(max, v)); inp.value = v; inp.dispatchEvent(new Event('input', { bubbles: true })); inp.dispatchEvent(new Event('change', { bubbles: true })); }
    $('[data-dec]', q).addEventListener('click', function () { set((parseInt(inp.value, 10) || min) - 1); });
    $('[data-inc]', q).addEventListener('click', function () { set((parseInt(inp.value, 10) || min) + 1); });
  });
  var tot = $('[data-live-total]');
  if (tot) {
    var unit = parseFloat(tot.getAttribute('data-unit')), qi = $('[data-qty] input');
    var upd = function () { tot.textContent = 'Rp ' + Math.round(unit * (parseInt(qi.value, 10) || 1)).toLocaleString('id-ID'); };
    qi.addEventListener('input', upd); upd();
  }

  /* ---------- salin ---------- */
  $$('[data-copy]').forEach(function (b) {
    b.addEventListener('click', function () {
      var v = b.getAttribute('data-copy');
      var done = function () { window.giftoryToast(b.getAttribute('data-copied') || 'OK'); };
      if (navigator.clipboard) navigator.clipboard.writeText(v).then(done, done); else { var t = document.createElement('textarea'); t.value = v; document.body.appendChild(t); t.select(); try { document.execCommand('copy'); } catch (e) {} t.remove(); done(); }
    });
  });

  /* ---------- tab metode pembayaran ---------- */
  $$('[data-tabs]').forEach(function (wrap) {
    var btns = $$('[data-tab]', wrap), panels = $$('[data-panel]', wrap.parentNode), input = $(wrap.getAttribute('data-input'));
    function go(name) {
      btns.forEach(function (b) { b.classList.toggle('on', b.getAttribute('data-tab') === name); });
      panels.forEach(function (p) { p.style.display = p.getAttribute('data-panel') === name ? '' : 'none'; });
      if (input) input.value = name;
    }
    btns.forEach(function (b) { b.addEventListener('click', function () { go(b.getAttribute('data-tab')); }); });
    go(input && input.value ? input.value : btns[0].getAttribute('data-tab'));
  });

  /* ---------- input file ---------- */
  $$('.filebox input[type=file]').forEach(function (inp) {
    inp.addEventListener('change', function () {
      var f = inp.files[0], lbl = inp.closest('.filebox').querySelector('[data-fname]'); if (!f || !lbl) return;
      var mb = f.size / 1048576, max = parseFloat(inp.getAttribute('data-max') || '5');
      lbl.textContent = f.name + ' · ' + (mb < 1 ? Math.round(f.size / 1024) + ' KB' : mb.toFixed(1) + ' MB');
      if (mb > max) { lbl.textContent += ' — ' + (inp.getAttribute('data-too-big') || 'too large'); lbl.style.color = '#b3283d'; inp.value = ''; } else lbl.style.color = '';
    });
  });

  /* ---------- kartu ucapan toggle ---------- */
  $$('[data-toggle-target]').forEach(function (cb) {
    var t = $(cb.getAttribute('data-toggle-target'));
    function sync() { t.style.display = cb.checked ? '' : 'none'; $$('input,textarea', t).forEach(function (i) { i.disabled = !cb.checked; }); }
    cb.addEventListener('change', sync); sync();
  });

  /* ---------- wizard custom hampers ---------- */
  var wiz = $('[data-wiz]');
  if (wiz) {
    var cur = parseInt(wiz.getAttribute('data-start') || '1', 10);
    var panels = $$('[data-step]', wiz), marks = $$('[data-mark]', wiz);
    var items = $$('[data-item]', wiz), q = $('[data-search]', wiz), typeSel = $('[data-filter-type]', wiz);
    var sumItems = $('[data-sum-items]'), sumPack = $('[data-sum-pack]'), sumCount = $('[data-sum-count]'), sumOccasion = $('[data-sum-occ]'), sumQty = $('[data-sum-qty]');
    var msgs = { items: wiz.getAttribute('data-msg-items'), pack: wiz.getAttribute('data-msg-pack') };

    function chosen() { return items.filter(function (it) { return (parseInt($('input[type=number]', it).value, 10) || 0) > 0; }); }
    function refresh() {
      items.forEach(function (it) {
        var n = parseInt($('input[type=number]', it).value, 10) || 0, sel = n > 0;
        it.classList.toggle('on', sel);
        $('[data-add]', it).style.display = sel ? 'none' : '';
        $('[data-qtyw]', it).style.display = sel ? '' : 'none'; var qv = $('.qv', it); if (qv) qv.textContent = n;
        $('[data-state]', it).textContent = sel ? it.getAttribute('data-lbl-sel') : '';
      });
      var c = chosen();
      sumCount.textContent = c.length;
      sumItems.innerHTML = '';
      c.forEach(function (it) { var li = document.createElement('li'); li.textContent = it.getAttribute('data-name') + ' × ' + $('input[type=number]', it).value; sumItems.appendChild(li); });
      var pk = $('input[name=id_kemasan]:checked', wiz);
      sumPack.textContent = pk ? pk.getAttribute('data-name') : '—'; var rp = $('[data-rev-pack]', wiz); if (rp) rp.textContent = pk ? pk.getAttribute('data-name') : '—'; var ri = $('[data-rev-items]', wiz); if (ri) ri.innerHTML = sumItems.innerHTML;
      var occ = $('[name=id_kategori]', wiz); if (occ && sumOccasion) sumOccasion.textContent = occ.options[occ.selectedIndex] ? occ.options[occ.selectedIndex].text : '—';
      var jq = $('[name=jumlah]', wiz); if (jq && sumQty) sumQty.textContent = jq.value || '1';
      // ringkasan langkah 4
      $$('[data-rev]', wiz).forEach(function (el) {
        var src = $('[name="' + el.getAttribute('data-rev') + '"]', wiz); if (!src) return;
        el.textContent = src.tagName === 'SELECT' ? (src.options[src.selectedIndex] || {}).text : (src.value || '—');
      });
      var card = $('[name=kartu_aktif]', wiz); var revCard = $('[data-rev-card]', wiz);
      if (revCard) revCard.style.display = card && card.checked ? '' : 'none';
    }
    function show(n) {
      cur = n;
      panels.forEach(function (p) { p.style.display = parseInt(p.getAttribute('data-step'), 10) === n ? '' : 'none'; });
      marks.forEach(function (m) { var i = parseInt(m.getAttribute('data-mark'), 10); m.classList.toggle('on', i === n); m.classList.toggle('done', i < n); });
      refresh(); window.scrollTo({ top: wiz.getBoundingClientRect().top + scrollY - 110, behavior: reduce ? 'auto' : 'smooth' });
    }
    function valid(n) {
      if (n === 1 && chosen().length === 0) { window.giftoryToast(msgs.items, true); return false; }
      if (n === 2 && !$('input[name=id_kemasan]:checked', wiz)) { window.giftoryToast(msgs.pack, true); return false; }
      if (n === 3) { var ok = true; $$('[data-step="3"] [required]', wiz).forEach(function (f) { if (!f.disabled && !f.value.trim()) { f.style.borderColor = '#b3283d'; ok = ok && false; } else f.style.borderColor = ''; }); if (!ok) { window.giftoryToast(wiz.getAttribute('data-msg-fill'), true); return false; } }
      return true;
    }
    $$('[data-next]', wiz).forEach(function (b) { b.addEventListener('click', function () { if (valid(cur)) show(cur + 1); }); });
    $$('[data-prev]', wiz).forEach(function (b) { b.addEventListener('click', function () { show(cur - 1); }); });
    $$('[data-goto]', wiz).forEach(function (b) { b.addEventListener('click', function () { show(parseInt(b.getAttribute('data-goto'), 10)); }); });
    items.forEach(function (it) {
      var inp = $('input[type=number]', it);
      $('[data-add]', it).addEventListener('click', function () { inp.value = 1; refresh(); });
      $('[data-dec]', it).addEventListener('click', function () { inp.value = Math.max(0, (parseInt(inp.value, 10) || 0) - 1); refresh(); });
      $('[data-inc]', it).addEventListener('click', function () { inp.value = Math.min(50, (parseInt(inp.value, 10) || 0) + 1); refresh(); });
    });
    function filter() {
      var term = (q.value || '').toLowerCase().trim(); var any = false;
      items.forEach(function (it) { var ok = it.getAttribute('data-name').toLowerCase().indexOf(term) > -1; it.style.display = ok ? '' : 'none'; any = any || ok; });
      var em = $('[data-empty]', wiz); if (em) em.style.display = any ? 'none' : '';
    }
    if (q) q.addEventListener('input', filter);
    $$('input,select,textarea', wiz).forEach(function (i) { i.addEventListener('change', refresh); i.addEventListener('input', refresh); });
    show(cur);
  }
})();
