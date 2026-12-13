<?php
declare(strict_types=1);

/*
 * KASIR (owner dan karyawan).
 * Keranjang disimpan di browser (kasir.js). Saat 'Konfirmasi pembayaran', daftar menu + jumlah dikirim ke checkout().
 * Server TIDAK percaya harga dari browser: harga dan total dihitung ulang dari database oleh Transaksi::createWithItems().
 */

class CashierController extends BaseController
{
    // Metode pembayaran yang diizinkan. Nilai lain ditolak.
    private const METODE = ['Cash', 'QRIS Statis'];

    public function index(): void
    {
        // Token sekali pakai: mencegah transaksi tersimpan dua kali saat tombol ditekan berulang.
        // Token sekali pakai untuk mencegah transaksi ganda (lihat checkout).
        $_SESSION['kasir_token'] ??= bin2hex(random_bytes(16));
        $this->render('kasir/index', [
            'menu'     => (new Menu())->withKategori(),
            'kategori' => (new Kategori())->all('nama_kategori'),
            'token'    => $_SESSION['kasir_token'],
            'metode'   => self::METODE,
            'tipePelanggan' => Transaksi::TIPE_PELANGGAN,
        ], 'Kasir', 'staff');
    }

    // Alur: cek POST+CSRF -> cek token sekali pakai -> baca item -> cek metode -> simpan transaksi -> tampilkan struk.
    public function checkout(): void
    {
        $this->requirePost();

        // Token sudah terpakai = form dikirim ulang. Tampilkan struk terakhir, jangan simpan lagi.
        $token = (string)($_POST['token'] ?? '');
        // Token tidak cocok/sudah habis = form dikirim ulang (mis. tombol ditekan dua kali atau halaman di-refresh). Jangan simpan lagi.
        if (!isset($_SESSION['kasir_token']) || !hash_equals($_SESSION['kasir_token'], $token)) {
            flash('error', 'Transaksi itu sudah diproses. Tidak disimpan dua kali.');
            isset($_SESSION['last_trx']) ? redirect('kasir', ['action' => 'struk', 'id' => $_SESSION['last_trx']]) : redirect('kasir');
        }
        // Token dihapus SEBELUM menyimpan, sehingga permintaan kedua pasti ditolak.
        unset($_SESSION['kasir_token']);

        // Rapikan data kiriman: id_menu[] dan jumlah[] adalah dua array paralel dari form.
        $items = [];
        foreach ((array)($_POST['id_menu'] ?? []) as $i => $idMenu) {
            $items[] = ['id_menu' => (string)$idMenu, 'jumlah' => (int)($_POST['jumlah'][$i] ?? 0)];
        }
        $metode = (string)($_POST['metode_pembayaran'] ?? '');
        if (!in_array($metode, self::METODE, true)) {
            flash('error', 'Pilih metode pembayaran.');
            redirect('kasir');
        }

        try {
            $id = (new Transaksi())->createWithItems([
                'no_struk'          => '',
                'waktu_transaksi'   => date('Y-m-d H:i:s'),   // waktu server
                'id_pegawai'        => Auth::id(),            // dari session, bukan dari form
                'metode_pembayaran' => $metode,
                'ppn'               => 0,
                'bayar'             => $metode === 'Cash' ? (string)($_POST['bayar'] ?? '0') : null,
                'tipe_pelanggan'    => (string)($_POST['tipe_pelanggan'] ?? ''),   // Walk in / Reserved customer (divalidasi Model)
            ], $items);
        } catch (InvalidArgumentException $e) {
            flash('error', $e->getMessage());
            redirect('kasir');
        } catch (PDOException $e) {
            flash('error', $this->dbMessage($e));
            redirect('kasir');
        }

        // Ingat transaksi terakhir, agar bisa menampilkan struknya bila form terkirim dua kali.
        $_SESSION['last_trx'] = $id;
        redirect('kasir', ['action' => 'struk', 'id' => $id]);
    }

    // Menampilkan struk. Karyawan hanya boleh melihat struk buatannya sendiri.
    public function struk(): void
    {
        $s = (new Transaksi())->struk((string)($_GET['id'] ?? ''));
        // Karyawan hanya boleh melihat struk yang ia buat sendiri.
        if (!$s || (!Auth::isOwner() && $s['id_pegawai'] !== Auth::id())) {
            flash('error', 'Struk tidak ditemukan.');
            redirect('kasir');
        }
        $this->render('kasir/struk', ['s' => $s], 'Struk ' . $s['no_struk'], 'staff');
    }
}
