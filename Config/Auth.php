<?php
declare(strict_types=1);

/*
 * LOGIN, SESSION, DAN ROLE
 * Semua method di sini static, jadi dipanggil tanpa membuat objek: Auth::check(), Auth::id(), dst.
 * Data pengguna yang login disimpan di $_SESSION['user'] (id, nama, username, role, jabatan).
 * Role: 'owner' (semua fitur) dan 'karyawan' (kasir + absensi). Pemeriksaannya ada di public/index.php.
 */
final class Auth
{
    // Hash palsu. Dipakai saat username tidak ditemukan supaya waktu prosesnya sama dengan username benar
    // (penyerang tidak bisa menebak username yang valid dari kecepatan respon).
    private const DUMMY_HASH = '$2y$10$e1oHHwGxR7LbGcASpBxljeTiJGGPIJz62DcY.DuM7yekE9cBL39f2';

    // Mencoba login. Mengembalikan true jika username + password cocok.
    public static function attempt(string $username, string $password): bool
    {
        // Cari akun di database berdasarkan username (lewat Model Pegawai).
        $model = new Pegawai();
        $u = $model->byUsername($username);

        $tersimpan = $u['password'] ?? self::DUMMY_HASH;

        // Password di database seharusnya berupa HASH (diawali $2y$...). Tetapi kalau password diketik langsung
        // di database sebagai teks biasa (mis. lewat phpMyAdmin), tetap diterima SEKALI, lalu langsung
        // diganti menjadi hash agar tidak tersimpan sebagai teks biasa lagi.
        $sudahHash = password_get_info($tersimpan)['algo'] !== null;

        if ($sudahHash) {
            $ok = password_verify($password, $tersimpan);   // bandingkan dengan HASH; password asli tidak disimpan
        } else {
            $ok = $u !== null && hash_equals($tersimpan, $password);
            if ($ok) {
                $model->simpanHash($u['id_pegawai'], password_hash($password, PASSWORD_DEFAULT));
            }
        }

        // Gagal jika username tidak ada ATAU password salah. Pesan ke pengguna sengaja tidak membedakan keduanya.
        if (!$u || !$ok) {
            return false;
        }

        session_regenerate_id(true);   // ganti ID session setelah login (mencegah session fixation)
        // Inilah tanda 'sudah login'. Controller lain membacanya lewat Auth::id(), Auth::role(), dst.
        $_SESSION['user'] = [
            'id' => $u['id_pegawai'], 'nama' => $u['nama_pegawai'], 'username' => $u['username'],
            'role' => $u['role'], 'jabatan' => $u['jabatan'],
        ];
        return true;
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 3600, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
        session_start(); // sesi baru yang kosong (untuk pesan flash & CSRF)
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }

    public static function check(): bool { return isset($_SESSION['user']); }
    public static function user(): ?array { return $_SESSION['user'] ?? null; }
    public static function id(): ?string { return $_SESSION['user']['id'] ?? null; }
    public static function role(): ?string { return $_SESSION['user']['role'] ?? null; }
    public static function isOwner(): bool { return self::role() === 'owner'; }
    public static function can(array $roles): bool { return self::check() && in_array(self::role(), $roles, true); }
    public static function home(): string { return self::isOwner() ? 'dashboard' : 'kasir'; }
}
