<?php
declare(strict_types=1);

class LaporanController extends BaseController
{
    public function index(): void
    {
        $tab = in_array($_GET['tab'] ?? '', ['absensi', 'struk', 'menu'], true) ? $_GET['tab'] : 'absensi';
        $d = ['tab' => $tab, 'dari' => ($_GET['dari'] ?? '') ?: null, 'sampai' => ($_GET['sampai'] ?? '') ?: null];
        $l = new Laporan();

        if ($tab === 'absensi') {
            $d['rekap'] = $l->rekapAbsensi($d['dari'], $d['sampai']);
        } elseif ($tab === 'struk') {
            $t = new Transaksi();
            $d['daftar'] = $t->withKasir();
            $id = $_GET['id'] ?? ($d['daftar'][0]['id_transaksi'] ?? '');
            $d['id'] = $id;
            $d['s'] = $id ? $t->struk($id) : null;
        } else {
            $kat = (new Kategori())->all('nama_kategori');
            $d['kategori'] = $kat;
            $default = '';
            foreach ($kat as $k) { if (strcasecmp($k['nama_kategori'], 'Coffee') === 0) $default = $k['id_kategori']; }
            $d['idKategori'] = $_GET['kategori'] ?? $default;
            $d['menu'] = (new Menu())->withKategori($d['idKategori'] ?: null);
        }
        $this->render('laporan', $d, 'Laporan');
    }
}
