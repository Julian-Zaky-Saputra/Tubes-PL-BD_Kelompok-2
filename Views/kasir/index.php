<?php /*
 * HALAMAN KASIR. Terdiri dari: daftar menu (kiri), keranjang (kanan; di HP menjadi panel bawah), dan dialog pembayaran.
 * Semua menu dimuat sekaligus; filter kategori dan pencarian hanya menyembunyikan kartu lewat JavaScript,
 * jadi keranjang tidak ikut hilang. Logika keranjang ada di public/assets/kasir.js.
 * Menu nonaktif tampil abu-abu dan tidak bisa diklik (atribut disabled).
 */ ?>
<div class="pos">
  <section class="pos-menu" aria-label="Daftar menu">
    <div class="pos-tools">
      <input type="search" id="q" placeholder="Cari menu…" aria-label="Cari menu" autocomplete="off">
      <div class="chips scroll" id="kats" role="group" aria-label="Filter kategori">
        <button type="button" class="on" data-kat="">Semua menu</button>
        <?php foreach ($kategori as $k): ?>
          <button type="button" data-kat="<?= e($k['id_kategori']) ?>"><?= e($k['nama_kategori']) ?></button>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="menu-grid" id="menu-grid">
      <?php foreach ($menu as $m): $aktif = (int)$m['aktif'] === 1; ?>
        <?php // Data menu disimpan di atribut data-* (id, nama, harga, kategori) agar bisa dibaca kasir.js saat kartu diklik. ?>
        <button type="button" class="menu-card" <?= $aktif ? '' : 'disabled' ?>
                data-id="<?= e($m['id_menu']) ?>" data-nama="<?= e($m['nama_menu']) ?>"
                data-harga="<?= (float)$m['harga'] ?>" data-kat="<?= e($m['id_kategori']) ?>">
          <?php // Foto menu. Jika belum diunggah, tampil kotak dengan huruf pertama nama menu. loading=lazy: gambar dimuat saat mendekati layar. ?>
          <span class="mc-img">
            <?php if ($foto = urlUpload('menu', $m['gambar'] ?? null)): ?>
              <img src="<?= e($foto) ?>" alt="<?= e($m['nama_menu']) ?>" loading="lazy">
            <?php else: ?>
              <span class="mc-ph" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($m['nama_menu'], 0, 1))) ?></span>
            <?php endif; ?>
          </span>
          <span class="mc-kat"><?= e($m['nama_kategori']) ?></span>
          <strong><?= e($m['nama_menu']) ?></strong>
          <span class="mc-foot">
            <span class="num"><?= rupiah($m['harga']) ?></span>
            <span class="mc-add"><?= $aktif ? 'Tambah' : 'Tidak tersedia' ?></span>
          </span>
        </button>
      <?php endforeach; ?>
    </div>
    <p class="empty" id="no-result" hidden>Tidak ada menu yang cocok.</p>
  </section>

  <aside class="cart" id="cart" aria-label="Keranjang pesanan">
    <button type="button" class="cart-bar" id="cart-toggle" aria-expanded="false" aria-controls="cart-body">
      <span><b id="bar-count">0</b> item</span>
      <strong class="num" id="bar-total">Rp 0</strong>
      <span class="cart-chev">Lihat pesanan</span>
    </button>
    <div class="cart-body" id="cart-body">
      <h2>Pesanan</h2>
      <ul id="cart-list" class="cart-list"></ul>
      <p class="empty" id="cart-empty">Pilih menu di sebelah kiri untuk memulai pesanan.</p>
      <div class="cart-total"><span>Total</span><strong class="num" id="cart-total">Rp 0</strong></div>
      <button type="button" class="btn primary block lg" id="pay-btn" disabled>Proses pembayaran</button>
      <button type="button" class="btn ghost block" id="clear-btn" disabled>Kosongkan pesanan</button>
    </div>
  </aside>
</div>

<?php // Dialog pembayaran. Item pesanan diisi oleh kasir.js sebagai input tersembunyi id_menu[] dan jumlah[]. ?>
<?php // Input 'token' mencegah transaksi tersimpan dua kali. ?>
<dialog id="dlg-pay">
  <form method="post" action="<?= url('kasir', ['action' => 'checkout']) ?>" id="pay-form">
    <h2>Ringkasan pesanan</h2>
    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
    <input type="hidden" name="token" value="<?= e($token) ?>">
    <div id="pay-items"></div>
    <table class="pay-table"><tbody id="pay-rows"></tbody></table>
    <div class="cart-total"><span>Total pembayaran</span><strong class="num" id="pay-total">Rp 0</strong></div>

    <?php // Jenis pelanggan: tampil di struk. 'Reserved customer' untuk pelanggan yang sudah reservasi. ?>
    <fieldset class="methods">
      <legend>Jenis pelanggan</legend>
      <?php foreach ($tipePelanggan as $i => $tp): ?>
        <label class="method"><input type="radio" name="tipe_pelanggan" value="<?= e($tp) ?>" <?= $i === 0 ? 'checked' : '' ?>>
          <span><?= e($tp === 'Walk in customer' ? 'Walk in' : 'Reservasi') ?></span></label>
      <?php endforeach; ?>
    </fieldset>

    <fieldset class="methods">
      <legend>Metode pembayaran</legend>
      <?php foreach ($metode as $i => $mt): ?>
        <label class="method"><input type="radio" name="metode_pembayaran" value="<?= e($mt) ?>" <?= $i === 0 ? 'checked' : '' ?>>
          <span><?= e($mt === 'QRIS Statis' ? 'QRIS' : $mt) ?></span></label>
      <?php endforeach; ?>
    </fieldset>

    <div id="cash-box">
      <label class="field"><span>Uang diterima (Rp)</span>
        <input type="number" name="bayar" id="uang" min="0" step="any" inputmode="numeric">
      </label>
      <div class="quick">
        <button type="button" class="btn ghost sm" id="uang-pas">Uang pas</button>
        <button type="button" class="btn ghost sm" data-uang="50000">50.000</button>
        <button type="button" class="btn ghost sm" data-uang="100000">100.000</button>
      </div>
      <p class="kembali">Kembalian <strong class="num" id="pay-kembali">Rp 0</strong></p>
    </div>

    <div class="dlg-actions">
      <button class="btn ghost" type="button" data-close>Kembali</button>
      <button class="btn primary" type="submit" id="confirm-btn">Konfirmasi pembayaran</button>
    </div>
  </form>
</dialog>
