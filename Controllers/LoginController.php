<?php
declare(strict_types=1);

/*
 * LOGIN dan LOGOUT.
 * Login: baca username+password -> cek CSRF -> Auth::attempt() -> sukses: redirect sesuai role; gagal: tampilkan form lagi.
 */

class LoginController extends BaseController
{
    // Tampilkan form login (jika sudah login, langsung ke halaman utama).
    public function index(): void
    {
        if (Auth::check()) redirect(Auth::home());
        $this->render('login', ['username' => '', 'error' => null], 'Masuk', 'bare');
    }

    // Memproses form login (POST).
    public function login(): void
    {
        if (!$this->isPost()) redirect('login');
        $username = trim((string)($_POST['username'] ?? ''));
        $password = (string)($_POST['password'] ?? '');

        $error = null;
        if (!hash_equals($_SESSION['csrf'], (string)($_POST['csrf'] ?? ''))) {
            $error = 'Sesi habis. Silakan coba login lagi.';
        } elseif ($username === '' || $password === '') {
            $error = 'Username dan password wajib diisi.';
        } elseif (!Auth::attempt($username, $password)) {
            // Auth::attempt memeriksa ke database dan, jika cocok, membuat session login.
            $error = 'Username atau password salah.'; // sengaja tidak membedakan username/password
        }

        if ($error === null) redirect(Auth::home());

        // Render ulang (bukan redirect) agar username tetap terisi.
        $this->render('login', ['username' => $username, 'error' => $error], 'Masuk', 'bare');
    }

    // Logout lewat POST + CSRF supaya tidak bisa dipicu dengan sekadar membuka link.
    public function logout(): void
    {
        $this->requirePost();
        Auth::logout();
        flash('ok', 'Anda sudah keluar.');
        redirect('login');
    }
}
