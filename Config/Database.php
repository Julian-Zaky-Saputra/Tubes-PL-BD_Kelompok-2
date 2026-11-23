<?php
declare(strict_types=1);

/**
 * Koneksi database (Singleton). Ubah nilai di bawah sesuai MySQL/XAMPP kalian.
 */
final class Database
{
    private const HOST = '127.0.0.1';
    private const PORT = '3306';
    private const NAME = 'db_flavr_coffee';
    private const USER = 'root';
    private const PASS = '';

    private static ?PDO $pdo = null;

    private function __construct() {}

    public static function conn(): PDO
    {
        if (self::$pdo === null) {
            $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', self::HOST, self::PORT, self::NAME);
            self::$pdo = new PDO($dsn, self::USER, self::PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        }
        return self::$pdo;
    }
}
