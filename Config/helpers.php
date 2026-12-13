<?php
declare(strict_types=1);

/*
 * FUNGSI BANTU yang dipakai di banyak tempat (terutama di Views).
 */

// Escape HTML: mengubah < > " ' & jadi teks aman. WAJIB dipakai setiap menampilkan data ke halaman (mencegah XSS).
function e(?string $v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
// Format angka jadi rupiah: 15000 -> 'Rp 15.000'.
function rupiah(float|int|string|null $n): string { return 'Rp ' . number_format((float)$n, 0, ',', '.'); }
// Membuat link: url('menu', ['action'=>'save']) -> index.php?page=menu&action=save
function url(string $page, array $q = []): string
{
    return 'index.php?' . http_build_query(['page' => $page] + $q);
}
// Pesan sekali tampil (flash). flash('ok','Tersimpan') menyimpan pesan di session;
// flash() tanpa argumen mengambil sekaligus menghapusnya, jadi pesan muncul satu kali saja setelah redirect.
function flash(?string $type = null, ?string $msg = null): ?array
{
    if ($type !== null) { $_SESSION['flash'] = ['type' => $type, 'msg' => $msg]; return null; }
    $f = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $f;
}
// Pindah halaman lalu hentikan script. Return type 'never' = fungsi ini tidak pernah kembali.
function redirect(string $page, array $q = []): never { header('Location: ' . url($page, $q)); exit; }
// Tanggal singkat: 2026-10-27 -> '27 Okt 2026'.
function tgl(?string $d): string
{
    if (!$d) return '-';
    static $bln = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $t = strtotime($d);
    return date('j', $t) . ' ' . $bln[(int)date('n', $t)] . ' ' . date('Y', $t);
}

// Tanggal lengkap: '27 Oktober 2026' (dipakai halaman absensi).
function tglPanjang(?string $d = null): string
{
    static $bln = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $t = $d ? strtotime($d) : time();
    return date('j', $t) . ' ' . $bln[(int)date('n', $t)] . ' ' . date('Y', $t);
}

// Data toko (nama, telepon, alamat, WiFi, ...) dari Config/toko.php. toko('telepon') -> satu nilai; toko() -> semuanya.
function toko(?string $key = null): mixed
{
    static $cfg = null;
    $cfg ??= require __DIR__ . '/toko.php';   // dibaca sekali saja
    return $key === null ? $cfg : ($cfg[$key] ?? null);
}

// 'Hari operasional' sebuah waktu: tanggal hari BUKA toko, bukan tanggal kalender.
// Contoh: 28-10 00:30 masih termasuk hari operasional 27-10 (toko tutup jam 01.00).
// Dasar nomor pemesanan harian: nomor kembali ke 1 saat hari operasional berganti.
function hariOperasional(string $waktu): string
{
    [$jam, $menit] = array_map('intval', explode(':', (string)toko('batas_hari')));
    return date('Y-m-d', strtotime($waktu) - ($jam * 3600 + $menit * 60));
}

// Alamat gambar yang diunggah: urlUpload('menu', 'menu_ab12.jpg') -> 'uploads/menu/menu_ab12.jpg'. null jika belum ada gambar.
function urlUpload(string $dir, ?string $file): ?string
{
    return $file ? 'uploads/' . $dir . '/' . rawurlencode($file) : null;
}
