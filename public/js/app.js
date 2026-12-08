(function () {
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var csrf = ($('meta[name=csrf-token]') || {}).content;
  var rp = function (n) { return 'Rp ' + Math.round(n).toLocaleString('id-ID'); };

  // Animasi muncul saat di-scroll
  var rv = $$('.rv');
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (es) { es.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } }); }, { threshold: .12 });
    rv.forEach(function (el) { io.observe(el); });
  } else rv.forEach(function (el) { el.classList.add('in'); });

  // Menu akun
  var um = $('.um');
  if (um) {
    $('.av', um).addEventListener('click', function (e) { e.stopPropagation(); um.classList.toggle('open'); });
    document.addEventListener('click', function (e) { if (!um.contains(e.target)) um.classList.remove('open'); });
  }

  // Animasi angka
  function tween(el, to, fmt) {
    var from = parseFloat(el.dataset.v || 0), t0 = performance.now(), d = 350;
    el.dataset.v = to;
    (function f(t) { var p = Math.min(1, (t - t0) / d), e = 1 - Math.pow(1 - p, 3); el.textContent = fmt(from + (to - from) * e); if (p < 1) requestAnimationFrame(f); })(t0);
  }

  // Upload dengan progress bar
  var dz = $('#dz');
  if (dz) {
    var fi = $('#fi'), bar = $('.prog', dz), fill = $('.prog i', dz), pt = $('.pt', dz), er = $('#uerr');
    var fail = function (m) { er.textContent = m; er.hidden = false; bar.hidden = pt.hidden = true; };
    var send = function (f) {
      if (!f) return; er.hidden = true;
      var ext = f.name.split('.').pop().toLowerCase();
      if (['pdf', 'doc', 'docx'].indexOf(ext) < 0) return fail('Format harus PDF, DOC, atau DOCX.');
      if (f.size > dz.dataset.max * 1048576) return fail('Ukuran file maksimal ' + dz.dataset.max + ' MB.');
      var fd = new FormData(); fd.append('file', f); fd.append('_token', csrf);
      var x = new XMLHttpRequest(); x.open('POST', dz.dataset.url); x.setRequestHeader('Accept', 'application/json');
      bar.hidden = pt.hidden = false; fill.style.width = '0';
      x.upload.onprogress = function (e) { if (e.lengthComputable) { var p = Math.round(e.loaded / e.total * 100); fill.style.width = p + '%'; pt.textContent = 'Mengunggah ' + f.name + ' … ' + p + '%'; } };
      x.onload = function () {
        var j = {}; try { j = JSON.parse(x.responseText); } catch (e) {}
        if (x.status === 200 && j.redirect) { pt.textContent = 'Memproses dokumen …'; location.href = j.redirect; }
        else fail((j.errors && j.errors.file && j.errors.file[0]) || j.message || 'Gagal mengunggah file.');
      };
      x.onerror = function () { fail('Koneksi terputus. Coba lagi.'); };
      x.send(fd);
    };
    $('#pick').addEventListener('click', function () { fi.click(); });
    fi.addEventListener('change', function () { send(fi.files[0]); });
    ['dragenter', 'dragover'].forEach(function (n) { dz.addEventListener(n, function (e) { e.preventDefault(); dz.classList.add('hv'); }); });
    ['dragleave', 'drop'].forEach(function (n) { dz.addEventListener(n, function (e) { e.preventDefault(); dz.classList.remove('hv'); }); });
    dz.addEventListener('drop', function (e) { send(e.dataTransfer.files[0]); });
  }

  // Spesifikasi: harga langsung
  var sp = $('#spec');
  if (sp) {
    var cfg = JSON.parse(sp.dataset.cfg), pe = $('#price');
    var val = function (n) { var e = $('[name=' + n + ']:checked', sp); return e ? e.value : null; };
    var calc = function () {
      var pages = Math.max(1, +sp.pages.value || 1), copies = Math.max(1, +sp.copies.value || 1);
      var rate = val('color') === '1' ? cfg.price.color : cfg.price.bw;
      var lam = $('input[type=checkbox][name=lam]', sp).checked ? cfg.lam : 0;
      var total = (pages * rate * cfg.size_mult[val('size')] + cfg.bind[val('bind')] + lam) * copies;
      tween(pe, total, function (v) { return 'Estimasi: ' + rp(v); });
      $('#pp').textContent = pages; $('#ps').textContent = val('size');
    };
    sp.addEventListener('input', calc); sp.addEventListener('change', calc);
    $$('[data-q]', sp).forEach(function (b) { b.addEventListener('click', function () { sp.copies.value = Math.max(1, (+sp.copies.value || 1) + +b.dataset.q); calc(); }); });
    calc();
  }

  // Ringkasan: metode pengambilan + total
  var sm = $('#sum');
  if (sm) {
    var ad = $('#addr'), tt = $('#total'), sub = +sm.dataset.sub, fee = +sm.dataset.fee;
    var upd = function () {
      var d = $('[name=method]:checked', sm).value === 'delivery';
      ad.classList.toggle('open', d); $('textarea', ad).required = d;
      tween(tt, sub + (d ? fee : 0), rp);
    };
    tt.dataset.v = sub; $$('[name=method]', sm).forEach(function (r) { r.addEventListener('change', upd); }); upd();
  }

  // Halaman pesanan: bayar via Midtrans + status otomatis
  var o = $('#ord');
  if (o) {
    var stp = $$('#stp .st'), bdg = $('#bdg'), pay = $('#pay');
    var paint = function (d) {
      stp.forEach(function (s, i) { s.classList.toggle('on', i <= d.stage); $('i', s).textContent = i < d.stage ? '✓' : (i === d.stage ? '●' : ''); });
      if (d.paid) { bdg.textContent = 'Lunas'; bdg.className = 'bdg ok'; if (pay) { pay.remove(); pay = null; } }
      else if (d.status === 'cancelled') location.reload();
      o.dataset.state = d.status;
    };
    var poll = function () {
      return fetch(o.dataset.status, { headers: { Accept: 'application/json' } }).then(function (r) { return r.json(); }).then(paint).catch(function () {});
    };
    setInterval(function () { if (o.dataset.state !== 'done' && o.dataset.state !== 'cancelled') poll(); }, 5000);
    if (pay) pay.addEventListener('click', function () {
      pay.disabled = true;
      fetch(o.dataset.pay, { method: 'POST', headers: { 'X-CSRF-TOKEN': csrf, Accept: 'application/json' } })
        .then(function (r) { return r.json().then(function (j) { return { ok: r.ok, j: j }; }); })
        .then(function (x) {
          if (!x.ok) { alert(x.j.message || 'Gagal memulai pembayaran.'); pay.disabled = false; return; }
          window.snap.pay(x.j.token, { onSuccess: poll, onPending: poll, onError: function () { alert('Pembayaran gagal. Coba lagi.'); }, onClose: function () { pay && (pay.disabled = false); poll(); } });
        }).catch(function () { alert('Koneksi bermasalah.'); pay.disabled = false; });
    });
  }
})();
