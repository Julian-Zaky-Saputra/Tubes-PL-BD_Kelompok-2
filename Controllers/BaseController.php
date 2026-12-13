<?php
declare(strict_types=1);

/*
 * CONTROLLER = penghubung antara permintaan pengguna, Model (data), dan View (tampilan).
 * Alur: terima permintaan -> validasi -> panggil Model -> tampilkan View atau redirect.
 * BaseController berisi fungsi umum yang dipakai semua controller.
 */

// abstract: hanya untuk diwariskan.
abstract class BaseController
{
    // Menampilkan sebuah View di dalam layout. $view = file di folder Views, $data = variabel yang dikirim ke View.
    protected function render(string $view, array $data = [], string $title = '', string $layout = 'main'): void
    {
        $data['title'] = $title;
        $data['flash'] = flash();
        $data['csrf']  = $_SESSION['csrf'];
        $data['user']  = Auth::user();
        // extract() mengubah isi array jadi variabel: ['rows'=>$x] menjadi $rows yang bisa dipakai di View.
        extract($data, EXTR_SKIP);
        $content = __DIR__ . '/../Views/' . $view . '.php';
        require __DIR__ . '/../Views/layout/' . $layout . '.php';
    }

    protected function isPost(): bool { return $_SERVER['REQUEST_METHOD'] === 'POST'; }

    // Semua aksi yang MENGUBAH data harus lewat POST dengan token CSRF yang cocok. Kalau tidak, ditolak.
    protected function requirePost(): void
    {
        if (!$this->isPost() || !hash_equals($_SESSION['csrf'], (string)($_POST['csrf'] ?? ''))) {
            http_response_code(400);
            exit('Permintaan tidak valid.');
        }
    }

    /** Terjemahkan error MySQL menjadi pesan yang bisa dipahami pengguna. */
    // Mengubah kode error MySQL (mis. 1451) menjadi kalimat yang mudah dipahami pengguna.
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
