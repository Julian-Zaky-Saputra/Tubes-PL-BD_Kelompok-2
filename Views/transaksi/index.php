<?php /*
 * Daftar semua struk (owner). Tombol 'Lihat struk' membuka rincian. Kolom 'Antrian' = nomor pemesanan pada hari operasional itu.
 */ ?>
<header class="page-head">
  <div>
    <h1>Transaksi</h1>
    <p class="sub"><?= count($rows) ?> struk tercatat</p>
  </div>
</header>

<form class="range" method="get" action="index.php">
  <input type="hidden" name="page" value="transaksi">

  <label> Dari
    <input type="date" name="dari" value="<?= e($dari) ?>">
  </label>

  <label> Sampai
    <input type="date" name="sampai" value="<?= e($sampai) ?>">
  </label>

  <button class="btn ghost sm" type="submit">Terapkan</button>

  <?php if ($dari || $sampai): ?>
    <a class="btn ghost sm" href="<?= url('transaksi') ?>">Semua data</a>
  <?php endif; ?>
</form>

<div class="card table-wrap">
  <table>
    <thead><tr><th>Waktu</th><th class="r">Antrian</th><th>No. struk</th><th>Kasir</th><th class="r">Item</th><th>Pembayaran</th><th class="r">Total</th><th class="r">Aksi</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><?= e(tgl($r['waktu_transaksi'])) ?>, <?= e(substr($r['waktu_transaksi'], 11, 5)) ?></td>
        <td class="r num">#<?= (int)($r['no_antrian'] ?? 0) ?></td>
        <td class="idc"><?= e($r['no_struk']) ?></td>
        <td><?= e($r['kasir']) ?></td>
        <td class="r num"><?= (int)$r['jumlah_item'] ?></td>
        <td><?= e($r['metode_pembayaran']) ?></td>
        <td class="r num"><?= rupiah($r['total']) ?></td>
        <td class="r actions">
          <a class="btn ghost sm" href="<?= url('transaksi', ['action' => 'show', 'id' => $r['id_transaksi']]) ?>">Lihat struk</a>
        </td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="8" class="empty">Belum ada transaksi.</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>
