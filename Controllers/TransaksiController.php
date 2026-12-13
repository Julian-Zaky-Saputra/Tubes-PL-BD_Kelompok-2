<?php
declare(strict_types=1);

class TransaksiController extends BaseController
{
    private Transaksi $m;
    public function __construct() { $this->m = new Transaksi(); }

    public function index(): void
    {
        $dari = ($_GET['dari'] ?? '') ?: null;
        $sampai = ($_GET['sampai'] ?? '') ?: null;

        $this->render('transaksi/index', [
            'rows' => $this->m->withKasir($dari, $sampai),
            'dari' => $dari,
            'sampai' => $sampai,
        ], 'Transaksi');
    }

    public function show(): void
    {
        $s = $this->m->struk((string)($_GET['id'] ?? ''));
        if (!$s) { flash('error', 'Transaksi tidak ditemukan.'); redirect('transaksi'); }
        $this->render('transaksi/show', ['s' => $s], 'Struk ' . $s['no_struk']);
    }
}