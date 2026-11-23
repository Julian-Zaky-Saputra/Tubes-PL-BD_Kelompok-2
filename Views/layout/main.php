<?php
$nav = [
    'Operasional' => [
        'dashboard' => 'Ringkasan',
        'transaksi' => 'Transaksi',
        'laporan'   => 'Laporan',
    ],
    'Data master' => [
        'menu'     => 'Menu',
        'kategori' => 'Kategori',
        'pegawai'  => 'Pegawai',
        'absensi'  => 'Absensi',
    ],
];
$current = $_GET['page'] ?? 'dashboard';
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?> · Flavr Coffee</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Archivo:wdth,wght@62..125,500..900&family=Figtree:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/style.css">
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
    <p class="side-foot">Buka 10.00 – 01.00 WITA<br>KM 15 Karang Joang</p>
  </aside>

  <main class="main">
    <?php if ($flash): ?>
      <div class="flash <?= e($flash['type']) ?>" role="status"><?= e($flash['msg']) ?></div>
    <?php endif; ?>
    <?php require $content; ?>
  </main>
</div>
<script src="assets/app.js"></script>
</body>
</html>
