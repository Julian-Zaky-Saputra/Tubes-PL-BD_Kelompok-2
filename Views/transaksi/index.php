<header class="page-head">
  <div><h1>Transaksi</h1><p class="sub"><?= count($rows) ?> struk tercatat</p></div>
  <a class="btn primary" href="<?= url('transaksi', ['action' => 'create']) ?>">Catat transaksi</a>
</header>
<div class="card table-wrap">
  <table>
    <thead><tr><th>Waktu</th><th>No. struk</th><th>Kasir</th><th class="r">Item</th><th>Pembayaran</th><th class="r">Total</th><th class="r">Aksi</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><?= e(tgl($r['waktu_transaksi'])) ?>, <?= e(substr($r['waktu_transaksi'], 11, 5)) ?></td>
        <td class="idc"><?= e($r['no_struk']) ?></td>
        <td><?= e($r['kasir']) ?></td>
        <td class="r num"><?= (int)$r['jumlah_item'] ?></td>
        <td><?= e($r['metode_pembayaran']) ?></td>
        <td class="r num"><?= rupiah($r['total']) ?></td>
        <td class="r actions">
          <a class="btn ghost sm" href="<?= url('transaksi', ['action' => 'show', 'id' => $r['id_transaksi']]) ?>">Lihat struk</a>
          <button class="btn danger sm" type="button" data-del data-id="<?= e($r['id_transaksi']) ?>" data-label="struk <?= e($r['no_struk']) ?>">Hapus</button>
        </td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="7" class="empty">Belum ada transaksi.</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>
<dialog id="dlg-del">
  <form method="post" action="<?= url('transaksi', ['action' => 'delete']) ?>">
    <h2>Hapus transaksi?</h2>
    <p><strong data-del-label></strong> beserta rincian menunya akan dihapus permanen.</p>
    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
    <input type="hidden" name="id" value="">
    <div class="dlg-actions">
      <button class="btn ghost" type="button" data-close>Batal</button>
      <button class="btn danger solid" type="submit">Hapus</button>
    </div>
  </form>
</dialog>
