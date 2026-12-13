<?php /*
 * HALAMAN ABSENSI. Kartu status + dua tombol (masuk/pulang) untuk pegawai yang sedang login.
 * Tombol dinonaktifkan sesuai kondisi di database ($row): sudah masuk -> Absen masuk mati; belum masuk / sudah pulang -> Absen pulang mati.
 * Owner juga melihat tabel absensi seluruh pegawai di bawahnya.
 */ ?>
<?php
// Warna label status: Belum Absen (abu-abu), Sedang Bekerja (kuning), Selesai (hijau).
$badge = ['Belum Absen' => 'off', 'Sedang Bekerja' => 'warn', 'Selesai' => 'ok'][$status];
$sudahMasuk = $row !== null;
$sudahPulang = $row !== null && $row['jam_pulang'] !== null;
?>
<section class="att-card card">
  <p class="att-date"><?= e(tglPanjang()) ?></p>
  <p class="att-clock num" data-clock>--.--.--</p>

  <h1><?= e($user['nama']) ?></h1>
  <p class="sub"><?= e($user['jabatan']) ?></p>

  <div class="att-status">
    <span class="muted">Status hari ini</span>
    <span class="badge <?= $badge ?> lg"><?= e($status) ?></span>
  </div>
  <dl class="att-times">
    <div><dt>Masuk</dt><dd class="num"><?= $sudahMasuk ? e(substr($row['jam_masuk'], 0, 5)) : '–' ?></dd></div>
    <div><dt>Pulang</dt><dd class="num"><?= $sudahPulang ? e(substr($row['jam_pulang'], 0, 5)) : '–' ?></dd></div>
  </dl>

  <div class="att-actions">
    <form method="post" action="<?= url('absensi', ['action' => 'masuk']) ?>">
      <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
      <button class="btn primary block lg" type="submit" <?= $sudahMasuk ? 'disabled' : '' ?>>Absen masuk</button>
    </form>
    <form method="post" action="<?= url('absensi', ['action' => 'pulang']) ?>">
      <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
      <button class="btn ghost block lg" type="submit" <?= (!$sudahMasuk || $sudahPulang) ? 'disabled' : '' ?>>Absen pulang</button>
    </form>
  </div>
</section>

<?php if (Auth::isOwner()): ?>
  <section class="att-history">
    <header class="page-head">
      <div><h2>Absensi seluruh pegawai</h2><p class="sub">60 catatan terakhir</p></div>
      <a class="btn ghost sm" href="<?= url('absensi-data') ?>">Kelola data absensi</a>
    </header>
    <div class="card table-wrap">
      <table>
        <thead><tr><th>Tanggal</th><th>Pegawai</th><th>Masuk</th><th>Pulang</th><th>Status</th></tr></thead>
        <tbody>
        <?php foreach ($riwayat as $r):
          $st = Absensi::status($r); $b = ['Belum Absen' => 'off', 'Sedang Bekerja' => 'warn', 'Selesai' => 'ok'][$st]; ?>
          <tr>
            <td><?= e(tgl($r['tanggal'])) ?></td>
            <td><?= e($r['nama_pegawai']) ?> <span class="muted"><?= e($r['jabatan']) ?></span></td>
            <td class="num"><?= e(substr($r['jam_masuk'], 0, 5)) ?></td>
            <td class="num"><?= $r['jam_pulang'] ? e(substr($r['jam_pulang'], 0, 5)) : '–' ?></td>
            <td><span class="badge <?= $b ?>"><?= e($st) ?></span></td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$riwayat): ?><tr><td colspan="5" class="empty">Belum ada catatan absensi.</td></tr><?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>
<?php endif; ?>
