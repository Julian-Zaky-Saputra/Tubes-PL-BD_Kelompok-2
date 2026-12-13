<?php /*
 * KARTU STRUK yang dipakai di dua tempat: halaman struk kasir dan halaman struk owner.
 * Variabel $s berisi header transaksi dan daftar item ($s['items']). Kelas CSS 'struk' mengatur tampilan cetaknya.
 * Susunan mengikuti struk asli toko: identitas toko, nomor pemesanan besar, data transaksi, pesanan,
 * total, WiFi tiap lantai, lalu ucapan terima kasih. Data toko (telepon, alamat, WiFi) ada di Config/toko.php.
 */ ?>
<?php
/** @var array $s struk dari Transaksi::struk() */
$toko = toko();

// Total Item = jumlah seluruh subtotal; Jumlah Belanjaan = banyaknya barang (qty).
// Total Item = jumlah barang yang dibeli (qty), bukan harga.
$totalItem = 0;
foreach ($s['items'] as $it) {
    $totalItem += (int)$it['jumlah'];
}
$tipePelanggan = $s['tipe_pelanggan'] ?? 'Walk in customer';
?>
<article class="struk">
  <header class="struk-head">
    <img src="assets/logo.png" alt="" width="44" height="44">
    <strong><?= e($toko['nama']) ?></strong>
    <span><?= e($toko['telepon']) ?></span>
    <span class="muted"><?= e($toko['alamat']) ?></span>
    <span class="muted">#<?= e($s['no_struk']) ?></span>
  </header>

  <?php // Nomor pemesanan: 1, 2, 3, ... dan kembali ke 1 setiap hari operasional baru. ?>
  <p class="antrian" aria-label="Nomor pemesanan">#<?= (int)($s['no_antrian'] ?? 0) ?></p>

  <dl class="meta">
    <div><dt>Tanggal</dt><dd><?= e(date('d-m-Y H:i', strtotime($s['waktu_transaksi']))) ?></dd></div>
    <div><dt>Kasir</dt><dd><?= e($s['kasir']) ?></dd></div>
    <div><dt>Pelanggan</dt><dd><?= e($tipePelanggan) ?></dd></div>
  </dl>
  <dl class="meta">
    <div><dt>Pembayaran</dt><dd><?= e($s['metode_pembayaran']) ?></dd></div>
  </dl>

  <table>
    <?php foreach ($s['items'] as $it): ?>
      <tr>
        <td><?= e($it['nama_menu']) ?><br><span class="muted"><?= (int)$it['jumlah'] ?> × <?= rupiah($it['harga_satuan']) ?></span></td>
        <td class="r num"><?= rupiah($it['subtotal']) ?></td>
      </tr>
    <?php endforeach; ?>
  </table>
 <hr class="garis">

  <dl class="sum">
    <div><dt>Total Item</dt><dd><?= $totalItem ?></dd></div>
    <?php if ((float)$s['ppn'] > 0): ?><div><dt>PPN</dt><dd><?= rupiah($s['ppn']) ?></dd></div><?php endif; ?>
    <div><dt>Total Keseluruhan</dt><dd><?= rupiah($s['total']) ?></dd></div>
  </dl>
  <dl class="sum bayar">
    <div class="tot"><dt>Total Bayar</dt><dd><?= rupiah($s['total']) ?></dd></div>
    <div><dt>Bayar</dt><dd><?= rupiah($s['bayar']) ?></dd></div>
    <div><dt>Kembalian</dt><dd><?= rupiah($s['kembalian']) ?></dd></div>
  </dl>

  <?php // WiFi tiap lantai: nama WiFi (user) dan kata sandi di dalam kurung. Ubah di Config/toko.php. ?>
  <section class="wifi" aria-label="WiFi">
    <?php foreach ($toko['wifi'] as $w): ?>
      <p>Lantai <?= (int)$w['lantai'] ?> &middot; user: <?= e($w['user']) ?> (<?= e($w['password']) ?>)</p>
    <?php endforeach; ?>
  </section>

  <p class="thanks"><?= e($toko['ucapan']) ?></p>
</article>
