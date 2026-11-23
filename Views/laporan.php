<?php
$tabs = ['absensi' => 'Rekap absensi', 'struk' => 'Rincian struk', 'menu' => 'Menu per kategori'];
?>
<header class="page-head">
  <div><h1>Laporan</h1></div>
</header>

<nav class="tabs" aria-label="Jenis laporan">
  <?php foreach ($tabs as $k => $label): ?>
    <a href="<?= url('laporan', ['tab' => $k]) ?>" class="<?= $tab === $k ? 'on' : '' ?>"><?= e($label) ?></a>
  <?php endforeach; ?>
</nav>

<?php if ($tab === 'absensi'): ?>
  <form class="range" method="get" action="index.php">
    <input type="hidden" name="page" value="laporan"><input type="hidden" name="tab" value="absensi">
    <label>Dari <input type="date" name="dari" value="<?= e($dari) ?>"></label>
    <label>Sampai <input type="date" name="sampai" value="<?= e($sampai) ?>"></label>
    <button class="btn ghost sm" type="submit">Terapkan</button>
  </form>
  <div class="card table-wrap">
    <table>
      <thead><tr><th>ID</th><th>Pegawai</th><th>Jabatan</th><th class="r">Hari hadir</th><th class="r">Belum absen pulang</th></tr></thead>
      <tbody>
      <?php foreach ($rekap as $r): ?>
        <tr>
          <td class="idc"><?= e($r['id_pegawai']) ?></td><td><?= e($r['nama_pegawai']) ?></td><td><?= e($r['jabatan']) ?></td>
          <td class="r num"><?= (int)$r['jumlah_hadir'] ?></td><td class="r num"><?= (int)$r['belum_pulang'] ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <p class="note">Pegawai yang belum punya catatan absensi tetap tampil dengan 0 hari.</p>

<?php elseif ($tab === 'struk'): ?>
  <form class="range" method="get" action="index.php">
    <input type="hidden" name="page" value="laporan"><input type="hidden" name="tab" value="struk">
    <label>Pilih struk
      <select name="id" onchange="this.form.submit()">
        <?php foreach ($daftar as $t): ?>
          <option value="<?= e($t['id_transaksi']) ?>" <?= $t['id_transaksi'] === $id ? 'selected' : '' ?>>
            <?= e($t['no_struk']) ?> · <?= e(tgl($t['waktu_transaksi'])) ?> · <?= e(rupiah($t['total'])) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </label>
    <noscript><button class="btn ghost sm" type="submit">Tampilkan</button></noscript>
  </form>
  <?php if ($s): require __DIR__ . '/transaksi/_struk.php'; else: ?><p class="empty">Belum ada transaksi.</p><?php endif; ?>

<?php else: ?>
  <div class="chips" role="group" aria-label="Pilih kategori">
    <?php foreach ($kategori as $k): ?>
      <a href="<?= url('laporan', ['tab' => 'menu', 'kategori' => $k['id_kategori']]) ?>" class="<?= $idKategori === $k['id_kategori'] ? 'on' : '' ?>"><?= e($k['nama_kategori']) ?></a>
    <?php endforeach; ?>
  </div>
  <div class="card table-wrap">
    <table>
      <thead><tr><th>ID</th><th>Menu</th><th>Kategori</th><th class="r">Harga</th></tr></thead>
      <tbody>
      <?php foreach ($menu as $m): ?>
        <tr><td class="idc"><?= e($m['id_menu']) ?></td><td><?= e($m['nama_menu']) ?></td><td><?= e($m['nama_kategori']) ?></td><td class="r num"><?= rupiah($m['harga']) ?></td></tr>
      <?php endforeach; ?>
      <?php if (!$menu): ?><tr><td colspan="4" class="empty">Belum ada menu di kategori ini.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>
