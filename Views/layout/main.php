<?php /*
 * LAYOUT OWNER: sidebar di kiri + konten di kanan. Konten halaman (variabel $content) disisipkan di <main>.
 * Menu sidebar dibuat dari array $nav. Layout ini hanya dipakai halaman owner.
 */ ?>
<?php
// Menu sidebar: kelompok => [halaman => label]. Mau menambah menu? Tambah satu baris di sini
// (dan daftarkan halamannya di public/index.php).
$nav = [
    'Operasional' => [
        'dashboard' => 'Ringkasan',
        'kasir'     => 'Kasir',
        'absensi'   => 'Absensi saya',
        'transaksi' => 'Transaksi',
    ],
    'Data master' => [
        'menu'         => 'Menu',
        'kategori'     => 'Kategori',
        'pegawai'      => 'Pegawai',
        'absensi-data' => 'Data absensi',
    ],
];
// Halaman yang sedang dibuka, untuk menandai menu aktif.
$current = $_GET['page'] ?? 'dashboard';
?>
<!doctype html>
<html lang="id">
<head>
  <?php require __DIR__ . '/_head.php'; ?>
  <title><?= e($title) ?> · Flavr Coffee</title>
</head>
<body>
<div class="shell">
  <aside class="side">
    <a class="brand" href="<?= url('dashboard') ?>">
      <img src="assets/logo.png" alt="" width="44" height="44">
      <span>Flavr Coffee<small>Admin</small></span>
    </a>
    <nav>
      <?php foreach ($nav as $group => $items): ?>
        <p class="nav-group"><?= e($group) ?></p>
        <?php foreach ($items as $slug => $label): ?>
          <a href="<?= url($slug) ?>" class="<?= $current === $slug ? 'on' : '' ?>" <?= $current === $slug ? 'aria-current="page"' : '' ?>><?= e($label) ?></a>
        <?php endforeach; ?>
      <?php endforeach; ?>
    </nav>
    <div class="side-foot">
      <?php require __DIR__ . '/_profile.php'; ?>
    </div>
  </aside>

  <main class="main">
    <?php if ($flash): ?>
      <div class="flash <?= e($flash['type']) ?>" role="status"><?= e($flash['msg']) ?></div>
    <?php endif; ?>
    <?php // Di sini isi halaman (mis. Views/dashboard.php) dimasukkan. ?>
    <?php require $content; ?>
  </main>
</div>
<script src="assets/app.js"></script>
</body>
</html>
