<?php
declare(strict_types=1);

/*
 * Dashboard owner: mengumpulkan angka dari Model Laporan lalu mengirimnya ke Views/dashboard.php. Filter tanggal lewat ?dari= dan ?sampai=.
 */

class DashboardController extends BaseController
{
    public function index(): void
    {
        $dari = ($_GET['dari'] ?? '') ?: null;
        $sampai = ($_GET['sampai'] ?? '') ?: null;
        $l = new Laporan();
        $this->render('dashboard', [
            'dari' => $dari, 'sampai' => $sampai,
            'ringkasan' => $l->ringkasan($dari, $sampai),
            'harian' => $l->penjualanHarian($dari, $sampai),
            'terlaris' => $l->peringkatMenu($dari, $sampai, 'DESC', 5),
            'tersepi' => $l->peringkatMenu($dari, $sampai, 'ASC', 5),
            'absensi' => $l->rekapAbsensi($dari, $sampai),
            'jumlahMenu' => (new Menu())->count(),
        ], 'Ringkasan');
    }
}
