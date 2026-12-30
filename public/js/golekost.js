document.addEventListener('DOMContentLoaded', () => {
  const $$ = (s, r = document) => r.querySelectorAll(s);
  const bsModal = el => bootstrap.Modal.getOrCreateInstance(el);

  // Lihat / sembunyikan password
  $$('[data-toggle-password]').forEach(btn => btn.addEventListener('click', () => {
    const input = document.getElementById(btn.dataset.togglePassword);
    const show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    btn.textContent = show ? 'Sembunyikan' : 'Lihat';
    btn.setAttribute('aria-pressed', show);
  }));

  // Modal masuk / daftar: pilih peran -> masuk -> daftar
  const auth = document.getElementById('modalAuth');
  if (auth) {
    const step = name => $$('[data-step]', auth).forEach(el => el.classList.toggle('d-none', el.dataset.step !== name));
    const setRole = role => {
      $$('input[name="role"]', auth).forEach(i => i.value = role);
      $$('[data-role-label]', auth).forEach(el => el.textContent = role === 'owner' ? 'Pemilik Properti' : 'Pelanggan');
      $$('[data-only-owner]', auth).forEach(el => {
        el.classList.toggle('d-none', role !== 'owner');
        $$('input', el).forEach(i => i.disabled = role !== 'owner');
      });
    };
    $$('[data-pick-role]', auth).forEach(b => b.addEventListener('click', () => { setRole(b.dataset.pickRole); step('masuk'); }));
    $$('[data-goto]', auth).forEach(b => b.addEventListener('click', () => step(b.dataset.goto)));
    if (auth.dataset.open) { setRole(auth.dataset.role || 'pelanggan'); step(auth.dataset.open); bsModal(auth).show(); }
    else { setRole('pelanggan'); auth.addEventListener('hidden.bs.modal', () => step('peran')); }
  }

  // Modal aksi bersama (moderasi & konfirmasi): diisi dari atribut data-* tombol pemicu
  $$('[data-action-modal]').forEach(modal => {
    const form = modal.querySelector('form');
    const fill = d => {
      form.action = d.action;
      form.querySelector('[name="_aksi"]').value = d.action;
      $$('[data-fill]', modal).forEach(el => el.textContent = d[el.dataset.fill] || '');
      $$('[data-input]', modal).forEach(el => { if (d[el.dataset.input] !== undefined) el.value = d[el.dataset.input]; });
      const select = modal.querySelector('select[data-options]');
      if (select && d.opsi) select.replaceChildren(...d.opsi.split(',').map(v => new Option(v[0].toUpperCase() + v.slice(1), v)));
    };
    modal.addEventListener('show.bs.modal', e => {
      if (!e.relatedTarget) return;
      $$('textarea:not([data-input])', modal).forEach(el => el.value = '');
      fill(e.relatedTarget.dataset);
    });
    // Buka kembali setelah validasi gagal
    if (modal.dataset.reopen) {
      const trigger = [...$$(`[data-bs-target="#${modal.id}"]`)].find(b => b.dataset.action === modal.dataset.reopen);
      if (trigger) { fill(trigger.dataset); $$('[data-old]', modal).forEach(el => { if (el.dataset.old) el.value = el.dataset.old; }); bsModal(modal).show(); }
    }
  });

  // Geser carousel horizontal
  $$('[data-scroll]').forEach(btn => btn.addEventListener('click', () => {
    const track = document.getElementById(btn.dataset.scroll);
    track.scrollBy({ left: Number(btn.dataset.dir) * track.clientWidth * .8, behavior: 'smooth' });
  }));

  // Hitung total sewa (server tetap wajib menghitung ulang)
  $$('[data-harga]').forEach(form => {
    const durasi = form.querySelector('[name="durasi_bulan"]');
    const total = form.querySelector('[data-total]');
    const update = () => total.textContent = 'Rp' + (Math.max(1, parseInt(durasi.value) || 1) * Number(form.dataset.harga)).toLocaleString('id-ID');
    durasi.addEventListener('input', update); update();
  });

  // Saring FAQ
  const search = document.getElementById('faqSearch');
  if (search) {
    const run = () => {
      const q = search.value.trim().toLowerCase(); let count = 0;
      $$('[data-faq]').forEach(el => { const hit = el.textContent.toLowerCase().includes(q); el.classList.toggle('d-none', !hit); count += hit; });
      $$('[data-faq-group]').forEach(g => g.classList.toggle('d-none', !g.querySelector('[data-faq]:not(.d-none)')));
      document.getElementById('faqEmpty').classList.toggle('d-none', count > 0);
    };
    search.addEventListener('input', run);
    search.form.addEventListener('submit', e => { e.preventDefault(); run(); document.getElementById('faq').scrollIntoView(); });
  }

  // Cegah kirim ganda
  $$('form[data-once]').forEach(f => f.addEventListener('submit', () => setTimeout(() => f.querySelectorAll('button:not([type="button"])').forEach(b => b.disabled = true))));

  const thread = document.querySelector('.gk-thread');
  if (thread) thread.scrollTop = thread.scrollHeight;

  // Tampilkan navbar utama saat beranda sudah di-scroll melewati area hero
  const scrollNav = document.querySelector('[data-scroll-nav]');
  if (scrollNav) {
    const hero = document.querySelector('.gk-hero');
    const toggleScrollNav = () => {
      const threshold = hero ? Math.max(120, hero.offsetHeight - 100) : 120;
      scrollNav.classList.toggle('is-visible', window.scrollY > threshold);
    };
    window.addEventListener('scroll', toggleScrollNav, { passive: true });
    window.addEventListener('resize', toggleScrollNav, { passive: true });
    toggleScrollNav();
  }

  // Toggle kolom pencarian dari tombol search lingkaran di layar mobile
  $$('[data-search-toggle]').forEach(btn => {
    const target = document.getElementById(btn.dataset.searchToggle);
    if (!target) return;
    const setOpen = open => {
      target.classList.toggle('is-open', open);
      btn.setAttribute('aria-expanded', String(open));
      if (open) {
        const input = target.querySelector('input[type="search"]');
        if (input) setTimeout(() => input.focus(), 40);
      }
    };
    btn.addEventListener('click', () => setOpen(!target.classList.contains('is-open')));
    document.addEventListener('keydown', e => {
      if (e.key === 'Escape' && target.classList.contains('is-open')) setOpen(false);
    });
    document.addEventListener('click', e => {
      if (target.classList.contains('is-open') && !target.contains(e.target) && !btn.contains(e.target)) {
        setOpen(false);
      }
    });
  });
});
