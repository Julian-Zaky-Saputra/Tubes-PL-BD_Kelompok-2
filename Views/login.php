<?php /*
 * HALAMAN LOGIN. Form dikirim (POST) ke LoginController::login.
 * $username dan $error dikirim controller. Saat login gagal, $username diisi ulang supaya tidak perlu mengetik lagi.
 * Tombol mata mengubah type input password <-> text lewat app.js (data-toggle-pw).
 */ ?>
<!doctype html>
<html lang="id">
<head>
  <?php require __DIR__ . '/layout/_head.php'; ?>
  <title>Masuk · Flavr Coffee</title>
</head>
<body class="login-body">
  <main class="login-card">
    <img src="assets/logo.png" alt="Flavr Coffee" width="84" height="84">
    <h1>FLAVR</h1>
    <p class="sub">Management System</p>

    <?php if ($flash): ?><div class="flash <?= e($flash['type']) ?>" role="status"><?= e($flash['msg']) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="flash error" role="alert"><?= e($error) ?></div><?php endif; ?>

    <form method="post" action="<?= url('login', ['action' => 'login']) ?>" autocomplete="on">
      <?php // Token CSRF: dicocokkan server saat form dikirim. ?>
      <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
      <label class="field">
        <span>Username</span>
        <input type="text" name="username" value="<?= e($username) ?>" placeholder="Masukkan username" autocomplete="username" required <?= $username === '' ? 'autofocus' : '' ?>>
      </label>
      <label class="field">
        <span>Password</span>
        <span class="pw">
          <input type="password" name="password" id="pw" placeholder="Masukkan password" autocomplete="current-password" required <?= $username !== '' ? 'autofocus' : '' ?>>
          <button type="button" class="pw-toggle" data-toggle-pw="#pw" aria-label="Tampilkan password" aria-pressed="false">
            <svg class="eye" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
            <svg class="eye-off" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17.9 17.9A10.1 10.1 0 0 1 12 19C5.5 19 2 12 2 12a18 18 0 0 1 5-5.9M9.9 5.2A9.7 9.7 0 0 1 12 5c6.5 0 10 7 10 7a18 18 0 0 1-2.2 3.2M1 1l22 22"/></svg>
          </button>
        </span>
      </label>
      <button class="btn primary block lg" type="submit">Login</button>
    </form>
  </main>
  <script src="assets/app.js"></script>
</body>
</html>
