/*
 * JAVASCRIPT UMUM (semua halaman). Isinya:
 *   1. Dialog tambah/ubah/hapus di halaman CRUD (memakai elemen <dialog> bawaan browser).
 *   2. Form transaksi manual: baris menu dinamis dan total otomatis.
 *   3. Tombol lihat/sembunyikan password, jam di halaman absensi, tombol cetak, dropdown profil.
 * Skrip tetap aman dimuat di semua halaman: setiap bagian mengecek dulu apakah elemennya ada.
 */
(() => {
  // ---- Dialog tambah / ubah / hapus (halaman CRUD) ----
  // Elemen dialog; bernilai null bila halaman ini tidak punya dialog tersebut.
  const dlgForm = document.getElementById('dlg-form');
  const dlgDel = document.getElementById('dlg-del');

  document.querySelectorAll('[data-close]').forEach(b => b.addEventListener('click', () => b.closest('dialog').close()));
  document.querySelectorAll('dialog').forEach(d => d.addEventListener('click', e => { if (e.target === d) d.close(); }));

  if (dlgForm) {
    const form = dlgForm.querySelector('form');
    // Membuka dialog form. Jika $row diberikan (mode ubah), isi setiap input dengan nilai data lama.
    const open = (title, id, row) => {
      form.reset();
      dlgForm.querySelector('[data-dlg-title]').textContent = title;
      form.elements['__id'].value = id || '';
      if (row) // Input file tidak boleh diisi lewat JavaScript (dilarang browser), jadi dilewati: kosong = gambar lama dipertahankan.
      Object.entries(row).forEach(([k, v]) => {
        const el = form.elements[k];
        if (el && k !== '__id' && el.type !== 'file') el.value = v ?? '';
      });
      dlgForm.showModal();
      const first = form.querySelector('input:not([type=hidden]), select');
      if (first) first.focus();
    };
    document.querySelectorAll('[data-add]').forEach(b => b.addEventListener('click', () => open(b.dataset.title)));
    document.querySelectorAll('[data-edit]').forEach(b => b.addEventListener('click', () => {
      open(b.dataset.title, b.dataset.id, JSON.parse(b.dataset.row));
    }));
  }

  if (dlgDel) {
    document.querySelectorAll('[data-del]').forEach(b => b.addEventListener('click', () => {
      dlgDel.querySelector('[name=id]').value = b.dataset.id;
      dlgDel.querySelector('[data-del-label]').textContent = b.dataset.label;
      dlgDel.showModal();
    }));
  }

  // ---- Form transaksi: baris menu dinamis + total otomatis ----
  const trx = document.getElementById('trx-form');
  if (trx) {
    const rows = document.getElementById('rows');
    const tpl = document.getElementById('row-tpl');
    const bayar = document.getElementById('bayar');
    const rp = n => 'Rp ' + Math.round(n).toLocaleString('id-ID');

    const recalc = () => {
      let total = 0;
      rows.querySelectorAll('.trx-row').forEach(r => {
        const opt = r.querySelector('select').selectedOptions[0];
        const sub = (parseFloat(opt?.dataset.harga) || 0) * (parseInt(r.querySelector('input').value, 10) || 0);
        r.querySelector('output').textContent = rp(sub);
        total += sub;
      });
      document.getElementById('t-total').textContent = rp(total);
      const kb = (parseFloat(bayar.value) || 0) - total;
      document.getElementById('t-kembali').textContent = rp(Math.max(kb, 0));
      bayar.setCustomValidity(bayar.value !== '' && kb < 0 ? 'Uang bayar kurang dari total.' : '');
    };
    const addRow = () => {
      const node = tpl.content.firstElementChild.cloneNode(true);
      node.querySelector('[data-rm]').addEventListener('click', () => {
        if (rows.children.length > 1) { node.remove(); recalc(); }
      });
      rows.appendChild(node);
    };
    document.getElementById('add-row').addEventListener('click', addRow);
    trx.addEventListener('input', recalc);
    addRow();
  }

  // ---- Tombol lihat/sembunyikan password ----
  document.querySelectorAll('[data-toggle-pw]').forEach(b => b.addEventListener('click', () => {
    const input = document.querySelector(b.dataset.togglePw);
    const show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    b.setAttribute('aria-pressed', show);
    b.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
    b.classList.toggle('on', show);
  }));

  // ---- Jam di halaman absensi (zona waktu WITA) ----
  const clock = document.querySelector('[data-clock]');
  if (clock) {
    const tick = () => { clock.textContent = new Date().toLocaleTimeString('id-ID', { timeZone: 'Asia/Makassar', hour12: false }).replace(/:/g, '.'); };
    tick(); setInterval(tick, 1000);
  }

  // ---- Cetak struk & dropdown profil ----
  document.querySelectorAll('[data-print]').forEach(b => b.addEventListener('click', () => window.print()));
  document.addEventListener('click', e => {
    document.querySelectorAll('details.profile[open]').forEach(d => { if (!d.contains(e.target)) d.removeAttribute('open'); });
  });
})();
