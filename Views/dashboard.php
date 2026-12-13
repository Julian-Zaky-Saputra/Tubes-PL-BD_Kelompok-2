<?php /*
 * DASHBOARD OWNER. Semua angka datang dari DashboardController (Model Laporan).
 * Grafik batang dibuat dengan HTML+CSS biasa (tinggi batang = persentase dari nilai terbesar), tanpa library grafik.
 */ ?>
<?php
// Nilai terbesar dipakai sebagai 100% untuk menghitung tinggi tiap batang/bar. Angka 1 dicampur agar tidak membagi dengan nol.
$maxHarian = max(array_merge([1], array_map(fn($h) => (float)$h['total'], $harian)));
$maxTerlaris = max(array_merge([1], array_map(fn($m) => (int)$m['terjual'], $terlaris)));
$maxTersepi  = max(array_merge([1], array_map(fn($m) => (int)$m['terjual'], $tersepi)));
$pendek = fn(string $d) => substr(tgl($d), 0, -5);
if ($harian) {
    $periode = ($dari || $sampai)
        ? ($dari ? tgl($dari) : 'awal') . ' – ' . ($sampai ? tgl($sampai) : 'sekarang')
        : tgl($harian[0]['tanggal']) . ' – ' . tgl($harian[count($harian) - 1]['tanggal']);
} else { $periode = 'Belum ada transaksi pada periode ini'; }
?>
<header class="page-head">
  <div><h1>Ringkasan</h1><p class="sub"><?= e($periode) ?></p></div>
  <form class="range" method="get" action="index.php">
    <input type="hidden" name="page" value="dashboard">
    <label>Dari <input type="date" name="dari" value="<?= e($dari) ?>"></label>
    <label>Sampai <input type="date" name="sampai" value="<?= e($sampai) ?>"></label>
    <button class="btn ghost sm" type="submit">Terapkan</button>
    <?php if ($dari || $sampai): ?><a class="btn ghost sm" href="<?= url('dashboard') ?>">Semua data</a><?php endif; ?>
  </form>
</header>

<section class="hero">
  <div class="hero-main">
    <p>Total penjualan</p>
    <strong class="big num"><?= rupiah($ringkasan['total_penjualan']) ?></strong>
  </div>
  <dl class="hero-side">
    <div><dt>Struk</dt><dd class="num"><?= (int)$ringkasan['jumlah_transaksi'] ?></dd></div>
    <div><dt>Item terjual</dt><dd class="num"><?= (int)$ringkasan['item_terjual'] ?></dd></div>
    <div><dt>Rata-rata per struk</dt><dd class="num"><?= rupiah($ringkasan['rata_rata']) ?></dd></div>
  </dl>
</section>

<div class="grid-main">
  <section class="card pad">
    <h2>Penjualan per hari</h2>
    <?php if ($harian): ?>
      <div class="bars">
        <?php foreach ($harian as $h): ?>
          <div class="bar" title="<?= e(tgl($h['tanggal'])) ?>: <?= e(rupiah($h['total'])) ?>, <?= (int)$h['transaksi'] ?> struk">
            <span class="bar-val num"><?= number_format($h['total'] / 1000, 0, ',', '.') ?>rb</span>
            <i style="height: <?= max(4, round($h['total'] / $maxHarian * 100)) ?>%"></i>
            <span class="bar-lbl"><?= e($pendek($h['tanggal'])) ?></span>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?><p class="empty">Tidak ada penjualan pada periode ini.</p><?php endif; ?>
  </section>

  <section class="card pad">
    <h2>Kehadiran pegawai</h2>
    <ul class="plain">
      <?php foreach ($absensi as $a): ?>
        <li><span><?= e($a['nama_pegawai']) ?> <span class="muted"><?= e($a['jabatan']) ?></span></span>
            <b class="num"><?= (int)$a['jumlah_hadir'] ?> hari</b></li>
      <?php endforeach; ?>
    </ul>
  </section>
</div>

<div class="grid-2">
  <section class="card pad">
    <h2>Menu terlaris</h2>
    <ol class="rank">
      <?php foreach ($terlaris as $m): ?>
        <li>
          <div><strong><?= e($m['nama_menu']) ?></strong><span class="muted"><?= e($m['nama_kategori']) ?></span></div>
          <div class="meter"><i style="width: <?= round($m['terjual'] / $maxTerlaris * 100) ?>%"></i></div>
          <b class="num"><?= (int)$m['terjual'] ?></b>
        </li>
      <?php endforeach; ?>
    </ol>
  </section>
  <section class="card pad">
    <h2>Menu tersepi</h2>
    <ol class="rank low">
      <?php foreach ($tersepi as $m): ?>
        <li>
          <div><strong><?= e($m['nama_menu']) ?></strong><span class="muted"><?= e($m['nama_kategori']) ?></span></div>
          <div class="meter"><i style="width: <?= round($m['terjual'] / $maxTersepi * 100) ?>%"></i></div>
          <b class="num"><?= (int)$m['terjual'] > 0 ? (int)$m['terjual'] : 'belum laku' ?></b>
        </li>
      <?php endforeach; ?>
    </ol>
  </section>
</div>
