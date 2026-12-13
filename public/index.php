<?php
declare(strict_types=1);

/*
 * PINTU MASUK APLIKASI (front controller)
 * Semua URL lewat file ini, mis. index.php?page=menu&action=index.
 * Alur setiap permintaan:
 *   1. Mulai session dan siapkan token CSRF.
 *   2. Cari controller untuk ?page=... di tabel $routes.
 *   3. Cek login dan role (guard). Gagal -> dialihkan ke login / halaman sendiri.
 *   4. Buat objek controller lalu panggil method ?action=... (default: index).
 */
/**
 * Front controller. Jalankan dengan:  php -S localhost:8000 -t public
 * lalu buka http://localhost:8000
 */
// Semua fungsi date() memakai WITA. Penting agar jam absensi dan transaksi benar.
date_default_timezone_set('Asia/Makassar'); // WITA (Balikpapan)
// Session = penyimpanan data per pengguna di server (login, token CSRF, pesan flash).
session_start();
// Token CSRF: dipasang di setiap form POST dan dicocokkan di server, supaya form tidak bisa dikirim dari situs lain.
// '??=' artinya: isi hanya jika belum ada.
$_SESSION['csrf'] ??= bin2hex(random_bytes(16));

// Halaman internal tidak boleh disimpan cache browser (tombol Back setelah logout).
// Cegah browser menyimpan halaman. Tanpa ini, tombol Back setelah logout bisa menampilkan halaman lama.
header('Cache-Control: no-store, no-cache, must-revalidate');
header('Pragma: no-cache');

$root = dirname(__DIR__);
require $root . '/Config/helpers.php';
// Autoload: saat kode menulis `new Pegawai()`, PHP mencari Pegawai.php di Config/, Models/, Controllers/.
// Jadi tidak perlu require satu per satu.
spl_autoload_register(function (string $c) use ($root) {
    foreach (['Config', 'Models', 'Controllers'] as $dir) {
        $f = "$root/$dir/$c.php";
        if (is_file($f)) { require $f; return; }
    }
});

// halaman => [controller, role yang boleh masuk (null = publik)]
// Peta URL: nama halaman => [kelas controller, role yang boleh masuk].
// null berarti halaman publik (login). Menambah halaman baru cukup menambah satu baris di sini.
$routes = [
    'login'        => [LoginController::class,      null],
    'kasir'        => [CashierController::class,    ['owner', 'karyawan']],
    'absensi'      => [AttendanceController::class, ['owner', 'karyawan']],
    'dashboard'    => [DashboardController::class,  ['owner']],
    'transaksi'    => [TransaksiController::class,  ['owner']],
    'menu'         => [MenuController::class,       ['owner']],
    'kategori'     => [KategoriController::class,   ['owner']],
    'pegawai'      => [PegawaiController::class,    ['owner']],
    'absensi-data' => [AbsensiController::class,    ['owner']],
];
// Method yang boleh dipanggil lewat ?action=. Method lain (mis. __construct, render) tidak bisa dipanggil dari URL.
$allowed = ['index', 'show', 'create', 'store', 'save', 'delete', 'login', 'logout', 'checkout', 'struk', 'masuk', 'pulang'];

// Contoh: ?page=menu&action=save -> $page = 'menu', $action = 'save'.
// Belum login -> halaman default login. Sudah login -> halaman utama sesuai role.
$page   = $_GET['page'] ?? (Auth::check() ? Auth::home() : 'login');
$action = $_GET['action'] ?? 'index';

// Halaman atau aksi tidak dikenal -> 404.
if (!isset($routes[$page]) || !in_array($action, $allowed, true) || !method_exists($routes[$page][0], $action)) {
    http_response_code(404);
    exit('Halaman tidak ditemukan.');
}

// Mengambil dua nilai sekaligus dari array rute (destructuring).
[$class, $roles] = $routes[$page];

// GUARD: dijalankan di server SEBELUM controller. Walau karyawan mengetik URL owner secara manual, tetap ditolak.
// Pemeriksaan hak akses di backend (bukan sekadar menyembunyikan menu).
if ($roles !== null) {
    if (!Auth::check()) {
        flash('error', 'Silakan login terlebih dahulu.');
        redirect('login');
    }
    if (!Auth::can($roles)) {
        flash('error', 'Anda tidak memiliki akses ke halaman itu.');
        redirect(Auth::home());
    }
}

try {
    // Membuat objek dari NAMA kelas yang tersimpan di string, lalu memanggil method sesuai $action.
    // Contoh: page=menu, action=index -> (new MenuController())->index().
    (new $class())->$action();
} catch (PDOException $e) {
    http_response_code(500);
    // Kode MySQL 1054 = kolom tidak ditemukan, 1146 = tabel tidak ditemukan -> database belum diperbarui.
    if (in_array((int)($e->errorInfo[1] ?? 0), [1054, 1146], true)) {
        echo '<h3>Database belum diperbarui</h3><p>' . e($e->getMessage()) . '</p>'
           . '<p>Jalankan <b>Database/REVISI_STRUK.sql</b> (sekali saja) di database <b>db_flavr_coffee</b>, '
           . 'atau impor ulang DDL.sql lalu DML.sql yang terbaru.</p>';
    } else {
        echo '<h3>Tidak bisa terhubung ke database</h3><p>' . e($e->getMessage()) . '</p>'
           . '<p>Pastikan MySQL menyala, database <b>db_flavr_coffee</b> sudah diimpor, dan Config/Database.php sudah benar.</p>';
    }
}
