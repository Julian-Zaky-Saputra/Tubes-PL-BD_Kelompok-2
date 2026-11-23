<header class="page-head">
  <div><h1>Catat transaksi</h1><p class="sub">Harga diambil otomatis dari daftar menu.</p></div>
  <a class="btn ghost" href="<?= url('transaksi') ?>">Batal</a>
</header>

<form method="post" action="<?= url('transaksi', ['action' => 'store']) ?>" class="card form-card" id="trx-form">
  <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
  <div class="grid-2">
    <label class="field"><span>No. struk (kosongkan untuk dibuat otomatis)</span><input type="text" name="no_struk" maxlength="20"></label>
    <label class="field"><span>Waktu transaksi</span><input type="datetime-local" name="waktu_transaksi" value="<?= date('Y-m-d\TH:i') ?>" required></label>
    <label class="field"><span>Kasir</span>
      <select name="id_pegawai" required>
        <?php foreach ($pegawai as $p): ?>
          <option value="<?= e($p['id_pegawai']) ?>" <?= $p['jabatan'] === 'Kasir' ? 'selected' : '' ?>><?= e($p['nama_pegawai']) ?> (<?= e($p['jabatan']) ?>)</option>
        <?php endforeach; ?>
      </select>
    </label>
    <label class="field"><span>Metode pembayaran</span><input type="text" name="metode_pembayaran" value="QRIS Statis" maxlength="20" required></label>
  </div>

  <h2 class="sec">Pesanan</h2>
  <div id="rows"></div>
  <button class="btn ghost" type="button" id="add-row">Tambah menu</button>

  <template id="row-tpl">
    <div class="trx-row">
      <select name="id_menu[]" required>
        <option value="">Pilih menu…</option>
        <?php
        $grup = [];
        foreach ($menu as $m) { $grup[$m['nama_kategori']][] = $m; }
        foreach ($grup as $kat => $list): ?>
          <optgroup label="<?= e($kat) ?>">
            <?php foreach ($list as $m): ?>
              <option value="<?= e($m['id_menu']) ?>" data-harga="<?= (float)$m['harga'] ?>"><?= e($m['nama_menu']) ?> · <?= rupiah($m['harga']) ?></option>
            <?php endforeach; ?>
          </optgroup>
        <?php endforeach; ?>
      </select>
      <input type="number" name="jumlah[]" value="1" min="1" aria-label="Jumlah" required>
      <output class="num">Rp 0</output>
      <button type="button" class="btn ghost sm" data-rm aria-label="Hapus baris">Hapus</button>
    </div>
  </template>

  <div class="grid-2 pay">
    <label class="field"><span>PPN (Rp, opsional)</span><input type="number" name="ppn" value="0" min="0" step="any"></label>
    <label class="field"><span>Uang bayar (Rp)</span><input type="number" name="bayar" id="bayar" min="0" step="any" required></label>
  </div>
  <div class="totals">
    <div><span>Total</span><strong id="t-total">Rp 0</strong></div>
    <div><span>Kembalian</span><strong id="t-kembali">Rp 0</strong></div>
  </div>
  <div class="dlg-actions"><button class="btn primary" type="submit">Simpan transaksi</button></div>
</form>
