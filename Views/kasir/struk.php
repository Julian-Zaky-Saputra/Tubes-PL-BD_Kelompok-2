<?php /*
 * Halaman struk setelah pembayaran berhasil. Tombol 'Cetak struk' memanggil window.print();
 * elemen berkelas 'no-print' disembunyikan oleh CSS @media print.
 */ ?>
<div class="struk-page">
  <p class="flash ok no-print">Pembayaran berhasil dicatat.</p>
  <?php require __DIR__ . '/../transaksi/_struk.php'; ?>
  <div class="struk-actions no-print">
    <button class="btn primary" type="button" data-print>Cetak struk</button>
    <a class="btn ghost" href="<?= url('kasir') ?>">Transaksi baru</a>
    <a class="btn ghost" href="<?= url('kasir') ?>">Kembali ke kasir</a>
  </div>
</div>
