<?php /*
 * LAYOUT KASIR & ABSENSI: bar atas + konten selebar layar (tanpa sidebar), lebih cocok untuk HP dan tablet.
 * kasir.js hanya dimuat di halaman kasir.
 */ ?>
<?php
/** Layout kasir & absensi: bar atas + konten lebar penuh (tanpa sidebar). */
$current = $_GET['page'] ?? 'kasir';
$links = ['kasir' => 'Kasir', 'absensi' => 'Absensi'];
?>
<!doctype html>
<html lang="id">
<head>
  <?php require __DIR__ . '/_head.php'; ?>
  <title><?= e($title) ?> · Flavr Coffee</title>
</head>
<body class="staff">
<header class="topbar no-print">
  <a class="brand" href="<?= url(Auth::home()) ?>">
    <img src="assets/logo.png" alt="" width="38" height="38">
    <span>Flavr Coffee</span>
  </a>
  <nav>
    <?php if (Auth::isOwner()): ?><a href="<?= url('dashboard') ?>">Dashboard owner</a><?php endif; ?>
    <?php foreach ($links as $slug => $label): ?>
      <a href="<?= url($slug) ?>" class="<?= $current === $slug ? 'on' : '' ?>" <?= $current === $slug ? 'aria-current="page"' : '' ?>><?= e($label) ?></a>
    <?php endforeach; ?>
  </nav>
  <?php require __DIR__ . '/_profile.php'; ?>
</header>

<main class="staff-main">
  <?php if ($flash): ?>
    <div class="flash <?= e($flash['type']) ?> no-print" role="status"><?= e($flash['msg']) ?></div>
  <?php endif; ?>
  <?php require $content; ?>
</main>
<script src="assets/app.js"></script>
<?php // Skrip keranjang hanya dimuat di halaman kasir (bukan halaman struk). ?>
<?php if ($current === 'kasir' && ($_GET['action'] ?? 'index') === 'index'): ?><script src="assets/kasir.js"></script><?php endif; ?>
</body>
</html>
