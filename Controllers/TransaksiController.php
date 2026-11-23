<?php
declare(strict_types=1);

class TransaksiController extends BaseController
{
    private Transaksi $m;
    public function __construct() { $this->m = new Transaksi(); }

    public function index(): void
    {
        $this->render('transaksi/index', ['rows' => $this->m->withKasir()], 'Transaksi');
    }

    public function show(): void
    {
        $s = $this->m->struk((string)($_GET['id'] ?? ''));
        if (!$s) { flash('error', 'Transaksi tidak ditemukan.'); redirect('transaksi'); }
        $this->render('transaksi/show', ['s' => $s], 'Struk ' . $s['no_struk']);
    }

    public function create(): void
    {
        $this->render('transaksi/form', [
            'pegawai' => (new Pegawai())->all(),
            'menu' => (new Menu())->withKategori(),
        ], 'Transaksi baru');
    }

    public function store(): void
    {
        $this->requirePost();
        $items = [];
        foreach ((array)($_POST['id_menu'] ?? []) as $i => $idMenu) {
            $qty = (int)($_POST['jumlah'][$i] ?? 0);
            if ($idMenu !== '' && $qty > 0) { $items[] = ['id_menu' => $idMenu, 'jumlah' => $qty]; }
        }
        $h = [
            'no_struk' => trim((string)$_POST['no_struk']) ?: 'MAN-' . date('ymdHis'),
            'waktu_transaksi' => str_replace('T', ' ', (string)$_POST['waktu_transaksi']) . ':00',
            'id_pegawai' => (string)$_POST['id_pegawai'],
            'metode_pembayaran' => trim((string)$_POST['metode_pembayaran']) ?: 'QRIS Statis',
            'ppn' => (string)($_POST['ppn'] ?? '0'),
            'bayar' => (string)($_POST['bayar'] ?? '0'),
        ];
        try {
            $id = $this->m->createWithItems($h, $items);
            flash('ok', "Transaksi $id tersimpan.");
            redirect('transaksi', ['action' => 'show', 'id' => $id]);
        } catch (InvalidArgumentException $e) {
            flash('error', $e->getMessage());
            redirect('transaksi', ['action' => 'create']);
        } catch (PDOException $e) {
            flash('error', $this->dbMessage($e));
            redirect('transaksi', ['action' => 'create']);
        }
    }

    public function delete(): void
    {
        $this->requirePost();
        $id = (string)($_POST['id'] ?? '');
        try { $this->m->delete($id); flash('ok', "Transaksi $id dihapus."); }
        catch (PDOException $e) { flash('error', $this->dbMessage($e)); }
        redirect('transaksi');
    }
}
