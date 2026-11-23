<?php
declare(strict_types=1);
/**
 * Front controller. Jalankan dengan:  php -S localhost:8000 -t public
 * lalu buka http://localhost:8000
 */
session_start();
$_SESSION['csrf'] ??= bin2hex(random_bytes(16));

$root = dirname(__DIR__);
require $root . '/Config/helpers.php';
spl_autoload_register(function (string $c) use ($root) {
    foreach (['Config', 'Models', 'Controllers'] as $dir) {
        $f = "$root/$dir/$c.php";
        if (is_file($f)) { require $f; return; }
    }
});

$routes = [
    'dashboard' => DashboardController::class,
    'transaksi' => TransaksiController::class,
    'laporan'   => LaporanController::class,
    'menu'      => MenuController::class,
    'kategori'  => KategoriController::class,
    'pegawai'   => PegawaiController::class,
    'absensi'   => AbsensiController::class,
];
$allowed = ['index', 'show', 'create', 'store', 'save', 'delete'];

$page   = $_GET['page'] ?? 'dashboard';
$action = $_GET['action'] ?? 'index';

if (!isset($routes[$page]) || !in_array($action, $allowed, true) || !method_exists($routes[$page], $action)) {
    http_response_code(404);
    exit('Halaman tidak ditemukan.');
}

try {
    (new $routes[$page]())->$action();
} catch (PDOException $e) {
    http_response_code(500);
    echo '<h3>Tidak bisa terhubung ke database</h3><p>' . e($e->getMessage()) . '</p>'
       . '<p>Pastikan MySQL menyala, database <b>db_flavr_coffee</b> sudah diimpor, dan Config/Database.php sudah benar.</p>';
}
