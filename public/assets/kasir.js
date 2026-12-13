/*
 * LOGIKA KASIR di sisi browser (keranjang, filter, dialog pembayaran).
 * PENTING: perhitungan di sini hanya untuk tampilan. Saat dikirim, server menghitung ulang harga dan total dari database.
 */
(() => {
  const $ = s => document.querySelector(s);
  const rp = n => 'Rp ' + Math.round(n).toLocaleString('id-ID');
  const esc = t => String(t).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

  // Keranjang: Map berisi id_menu -> {id, nama, harga, qty}. Map dipilih agar menu yang sama tidak dobel; cukup qty yang bertambah.
  const cart = new Map(); // id_menu -> {id, nama, harga, qty}
  const cards = [...document.querySelectorAll('.menu-card')];
  let kat = '', q = '';

  // ---------- filter & pencarian (keranjang tidak ikut berubah) ----------
  // Menyembunyikan kartu menu yang tidak cocok dengan kategori/kata pencarian. Keranjang tidak disentuh.
  const applyFilter = () => {
    let n = 0;
    cards.forEach(c => {
      const ok = (!kat || c.dataset.kat === kat) && (!q || c.dataset.nama.toLowerCase().includes(q));
      c.hidden = !ok; if (ok) n++;
    });
    $('#no-result').hidden = n > 0;
  };
  $('#q').addEventListener('input', e => { q = e.target.value.trim().toLowerCase(); applyFilter(); });
  $('#kats').addEventListener('click', e => {
    const b = e.target.closest('button'); if (!b) return;
    kat = b.dataset.kat;
    document.querySelectorAll('#kats button').forEach(x => x.classList.toggle('on', x === b));
    applyFilter();
  });

  // ---------- keranjang ----------
  // Hitung total harga dan jumlah item dari isi keranjang.
  const totals = () => {
    let total = 0, count = 0;
    cart.forEach(i => { total += i.harga * i.qty; count += i.qty; });
    return { total, count };
  };

  // Menggambar ulang daftar keranjang setiap ada perubahan, lalu memperbarui total dan status tombol.
  const render = () => {
    const list = $('#cart-list');
    list.innerHTML = '';
    cart.forEach(i => {
      const li = document.createElement('li');
      li.dataset.id = i.id;
      li.innerHTML =
        `<div class="ci-info"><strong>${esc(i.nama)}</strong><span class="muted">${rp(i.harga)} × ${i.qty}</span></div>` +
        `<div class="ci-qty">` +
          `<button type="button" data-act="dec" aria-label="Kurangi ${esc(i.nama)}">−</button>` +
          `<span class="num">${i.qty}</span>` +
          `<button type="button" data-act="inc" aria-label="Tambah ${esc(i.nama)}">+</button>` +
        `</div>` +
        `<div class="ci-sub num">${rp(i.harga * i.qty)}</div>` +
        `<button type="button" class="ci-rm" data-act="rm" aria-label="Hapus ${esc(i.nama)}">Hapus</button>`;
      list.appendChild(li);
    });
    const { total, count } = totals();
    $('#cart-empty').hidden = cart.size > 0;
    $('#cart-total').textContent = rp(total);
    $('#bar-total').textContent = rp(total);
    $('#bar-count').textContent = count;
    $('#pay-btn').disabled = cart.size === 0;
    $('#clear-btn').disabled = cart.size === 0;
  };

  // Klik menu: jika sudah ada di keranjang, qty ditambah; jika belum, dibuat baris baru dengan qty 1.
  const add = card => {
    const id = card.dataset.id;
    const it = cart.get(id);
    if (it) it.qty++;
    else cart.set(id, { id, nama: card.dataset.nama, harga: parseFloat(card.dataset.harga), qty: 1 });
    render();
  };

  document.getElementById('menu-grid').addEventListener('click', e => {
    const c = e.target.closest('.menu-card');
    if (c && !c.disabled) add(c);
  });

  $('#cart-list').addEventListener('click', e => {
    const b = e.target.closest('button[data-act]'); if (!b) return;
    const id = b.closest('li').dataset.id, it = cart.get(id);
    if (b.dataset.act === 'inc') it.qty++;
    if (b.dataset.act === 'dec') { it.qty--; if (it.qty < 1) cart.delete(id); }
    if (b.dataset.act === 'rm') cart.delete(id);
    render();
  });
  $('#clear-btn').addEventListener('click', () => { cart.clear(); render(); });

  // keranjang versi HP (panel bawah)
  $('#cart-toggle').addEventListener('click', () => {
    const open = $('#cart').classList.toggle('open');
    $('#cart-toggle').setAttribute('aria-expanded', open);
  });

  // ---------- pembayaran ----------
  const dlg = $('#dlg-pay'), form = $('#pay-form');
  const uang = $('#uang');

  const metode = () => form.querySelector('[name=metode_pembayaran]:checked').value;
  const refreshPay = () => {
    const { total } = totals();
    const cash = metode() === 'Cash';
    $('#cash-box').hidden = !cash;
    uang.required = cash;
    const kb = (parseFloat(uang.value) || 0) - total;
    $('#pay-kembali').textContent = rp(Math.max(kb, 0));
    uang.setCustomValidity(cash && kb < 0 ? 'Uang diterima kurang dari total.' : '');
  };

  // Buka dialog pembayaran: salin isi keranjang ke tabel ringkasan dan ke input tersembunyi (id_menu[], jumlah[]) yang akan dikirim ke server.
  $('#pay-btn').addEventListener('click', () => {
    if (!cart.size) return;
    const rows = $('#pay-rows'), hid = $('#pay-items');
    rows.innerHTML = ''; hid.innerHTML = '';
    cart.forEach(i => {
      rows.insertAdjacentHTML('beforeend',
        `<tr><td>${esc(i.nama)}<br><span class="muted">${i.qty} × ${rp(i.harga)}</span></td><td class="r num">${rp(i.harga * i.qty)}</td></tr>`);
      hid.insertAdjacentHTML('beforeend',
        `<input type="hidden" name="id_menu[]" value="${esc(i.id)}"><input type="hidden" name="jumlah[]" value="${i.qty}">`);
    });
    $('#pay-total').textContent = rp(totals().total);
    uang.value = '';
    $('#confirm-btn').disabled = false;
    $('#confirm-btn').textContent = 'Konfirmasi pembayaran';
    refreshPay();
    dlg.showModal();
  });

  form.addEventListener('input', refreshPay);
  $('#uang-pas').addEventListener('click', () => { uang.value = totals().total; refreshPay(); });
  document.querySelectorAll('[data-uang]').forEach(b => b.addEventListener('click', () => { uang.value = b.dataset.uang; refreshPay(); }));

  // cegah klik ganda: tombol langsung dinonaktifkan (server juga memakai token sekali pakai)
  form.addEventListener('submit', () => {
    const b = $('#confirm-btn'); b.disabled = true; b.textContent = 'Menyimpan…';
  });

  render();
})();
