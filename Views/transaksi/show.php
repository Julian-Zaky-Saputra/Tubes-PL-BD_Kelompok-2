<?php /*
 * Halaman satu struk untuk owner. Tampilan struknya dipakai ulang dari _struk.php.
 */ ?>
<header class="page-head">
  <div><h1>Struk <?= e($s['no_struk']) ?></h1><p class="sub">Dicatat oleh <?= e($s['kasir']) ?></p></div>
  <a class="btn ghost" href="<?= url('transaksi') ?>">Kembali ke daftar</a>
</header>
<?php require __DIR__ . '/_struk.php'; ?>
