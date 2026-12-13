<?php
declare(strict_types=1);

/*
 * KONEKSI DATABASE (pola Singleton)
 * Seluruh aplikasi memakai SATU koneksi PDO yang sama lewat Database::conn().
 * PDO adalah cara PHP bicara ke MySQL. Ubah HOST/USER/PASS di bawah sesuai komputer kalian.
 */

/**
 * Koneksi database (Singleton). Ubah nilai di bawah sesuai MySQL/XAMPP kalian.
 */
final class Database
{
    // Pengaturan koneksi. Sesuaikan dengan MySQL/XAMPP kalian.
    private const HOST = '127.0.0.1';
    private const PORT = '3306';
    private const NAME = 'db_flavr_coffee';
    private const USER = 'root';
    private const PASS = '';

    // static = milik kelas (bukan milik objek), jadi satu nilai dipakai bersama. null = belum terhubung.
    private static ?PDO $pdo = null;

    // Constructor private: orang lain tidak bisa melakukan `new Database()`. Ini inti pola Singleton.
    private function __construct() {}

    public static function conn(): PDO
    {
        // Koneksi dibuat HANYA saat pertama kali dibutuhkan, selanjutnya dipakai ulang.
        if (self::$pdo === null) {
            $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', self::HOST, self::PORT, self::NAME);
            self::$pdo = new PDO($dsn, self::USER, self::PASS, [
                // Jika query error, lempar exception (bisa ditangkap dengan try/catch) -- bukan diam-diam gagal.
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                // Hasil query berupa array asosiatif: $row['nama_menu'].
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                // false = prepared statement asli di MySQL. Nilai dikirim terpisah dari SQL, sehingga aman dari SQL injection.
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        }
        return self::$pdo;
    }
}
