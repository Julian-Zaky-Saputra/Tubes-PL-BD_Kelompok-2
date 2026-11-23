<?php /** @var array $s struk dari Transaksi::struk() */ ?>
<article class="struk">
  <header>
    <img src="assets/logo.png" alt="" width="40" height="40">
    <div><strong>Flavr Coffee</strong><br><span class="muted">KM 15 Karang Joang</span></div>
  </header>
  <dl class="meta">
    <div><dt>No. struk</dt><dd><?= e($s['no_struk']) ?></dd></div>
    <div><dt>Waktu</dt><dd><?= e(tgl($s['waktu_transaksi'])) ?>, <?= e(substr($s['waktu_transaksi'], 11, 5)) ?></dd></div>
    <div><dt>Kasir</dt><dd><?= e($s['kasir']) ?></dd></div>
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
  <dl class="sum">
    <?php if ((float)$s['ppn'] > 0): ?><div><dt>PPN</dt><dd><?= rupiah($s['ppn']) ?></dd></div><?php endif; ?>
    <div class="tot"><dt>Total</dt><dd><?= rupiah($s['total']) ?></dd></div>
    <div><dt>Bayar</dt><dd><?= rupiah($s['bayar']) ?></dd></div>
    <div><dt>Kembalian</dt><dd><?= rupiah($s['kembalian']) ?></dd></div>
  </dl>
</article>
