<?php
declare(strict_types=1);

abstract class BaseController
{
    protected function render(string $view, array $data = [], string $title = ''): void
    {
        $data['title'] = $title;
        $data['flash'] = flash();
        $data['csrf']  = $_SESSION['csrf'];
        extract($data, EXTR_SKIP);
        $content = __DIR__ . '/../Views/' . $view . '.php';
        require __DIR__ . '/../Views/layout/main.php';
    }

    protected function isPost(): bool { return $_SERVER['REQUEST_METHOD'] === 'POST'; }

    protected function requirePost(): void
    {
        if (!$this->isPost() || !hash_equals($_SESSION['csrf'], (string)($_POST['csrf'] ?? ''))) {
            http_response_code(400);
            exit('Permintaan tidak valid.');
        }
    }

    /** Terjemahkan error MySQL menjadi pesan yang bisa dipahami pengguna. */
    protected function dbMessage(PDOException $e): string
    {
        return match ((int)($e->errorInfo[1] ?? 0)) {
            1062 => 'Data sudah ada (nilai unik, mis. nama atau absensi pegawai di tanggal yang sama).',
            1451 => 'Data tidak bisa dihapus karena masih dipakai data lain (mis. menu sudah ada di transaksi).',
            1452 => 'Data terkait tidak ditemukan.',
            3819, 4025 => 'Nilai melanggar aturan tabel (mis. harga negatif).',
            default => 'Kesalahan database: ' . $e->getMessage(),
        };
    }
}
