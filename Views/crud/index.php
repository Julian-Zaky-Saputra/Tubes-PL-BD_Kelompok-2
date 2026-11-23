<?php
/** @var string $page $judul $noun $pk; array $fields $columns $rows $extra */
$fmt = function (array $c, array $r): string {
    $v = $r[$c['key']] ?? null;
    return match ($c['format'] ?? '') {
        'rupiah' => rupiah($v),
        'tgl'    => tgl($v),
        'jam'    => $v ? substr($v, 0, 5) : '<span class="muted">belum</span>',
        'num'    => number_format((float)$v, 0, ',', '.'),
        default  => e((string)$v),
    };
};
?>
<header class="page-head">
  <div>
    <h1><?= e($judul) ?></h1>
    <p class="sub"><?= count($rows) ?> data</p>
  </div>
  <button class="btn primary" type="button" data-add data-title="Tambah <?= e($noun) ?>">Tambah <?= e($noun) ?></button>
</header>

<?php if (!empty($extra['filter'])): ?>
  <div class="chips" role="group" aria-label="Filter kategori">
    <a href="<?= url($page) ?>" class="<?= $extra['aktif'] === '' ? 'on' : '' ?>">Semua</a>
    <?php foreach ($extra['filter'] as $k): ?>
      <a href="<?= url($page, ['kategori' => $k['id_kategori']]) ?>" class="<?= $extra['aktif'] === $k['id_kategori'] ? 'on' : '' ?>"><?= e($k['nama_kategori']) ?></a>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<div class="card table-wrap">
  <table>
    <thead><tr>
      <?php foreach ($columns as $c): ?><th class="<?= ($c['format'] ?? '') === 'rupiah' || ($c['format'] ?? '') === 'num' ? 'r' : '' ?>"><?= e($c['label']) ?></th><?php endforeach; ?>
      <th class="r">Aksi</th>
    </tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <?php foreach ($columns as $c): ?>
          <td class="<?= ($c['format'] ?? '') === 'rupiah' || ($c['format'] ?? '') === 'num' ? 'r num' : '' ?> <?= $c['key'] === $pk ? 'idc' : '' ?>"><?= $fmt($c, $r) ?></td>
        <?php endforeach; ?>
        <td class="r actions">
          <button class="btn ghost sm" type="button" data-edit data-title="Ubah <?= e($noun) ?>"
                  data-id="<?= e($r[$pk]) ?>" data-row="<?= e(json_encode($r, JSON_UNESCAPED_UNICODE)) ?>">Ubah</button>
          <button class="btn danger sm" type="button" data-del data-id="<?= e($r[$pk]) ?>"
                  data-label="<?= e($r[$columns[1]['key']] ?? $r[$pk]) ?>">Hapus</button>
        </td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?>
      <tr><td colspan="<?= count($columns) + 1 ?>" class="empty">Belum ada data. Klik “Tambah <?= e($noun) ?>” untuk mengisi.</td></tr>
    <?php endif; ?>
    </tbody>
  </table>
</div>

<dialog id="dlg-form">
  <form method="post" action="<?= url($page, ['action' => 'save']) ?>">
    <h2 data-dlg-title></h2>
    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
    <input type="hidden" name="__id" value="">
    <?php foreach ($fields as $f): $req = !empty($f['required']) ? 'required' : ''; ?>
      <label class="field">
        <span><?= e($f['label']) ?></span>
        <?php if ($f['type'] === 'select'): ?>
          <select name="<?= e($f['name']) ?>" <?= $req ?>>
            <option value="">Pilih…</option>
            <?php foreach ($f['options'] as $val => $lab): ?><option value="<?= e((string)$val) ?>"><?= e($lab) ?></option><?php endforeach; ?>
          </select>
        <?php else: ?>
          <input type="<?= e($f['type']) ?>" name="<?= e($f['name']) ?>" <?= $f['type'] === 'number' ? 'min="0" step="any"' : '' ?> <?= $req ?>>
        <?php endif; ?>
      </label>
    <?php endforeach; ?>
    <div class="dlg-actions">
      <button class="btn ghost" type="button" data-close>Batal</button>
      <button class="btn primary" type="submit">Simpan</button>
    </div>
  </form>
</dialog>

<dialog id="dlg-del">
  <form method="post" action="<?= url($page, ['action' => 'delete']) ?>">
    <h2>Hapus <?= e($noun) ?>?</h2>
    <p><strong data-del-label></strong> akan dihapus permanen dari database.</p>
    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
    <input type="hidden" name="id" value="">
    <div class="dlg-actions">
      <button class="btn ghost" type="button" data-close>Batal</button>
      <button class="btn danger solid" type="submit">Hapus</button>
    </div>
  </form>
</dialog>
