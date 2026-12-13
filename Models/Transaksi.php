<?php
declare(strict_types=1);

/*
 * Model Transaksi (struk). Satu transaksi = 1 baris di tabel transaksi + banyak baris di detail_transaksi.
 * Bagian terpenting: createWithItems() -- menyimpan keduanya dalam SATU database transaction.
 * Setiap transaksi juga mendapat NOMOR PEMESANAN (no_antrian) yang mulai dari 1 lagi tiap hari operasional.
 */
class Transaksi extends BaseModel
{
    // Pilihan jenis pelanggan di struk. 'Reserved customer' dipakai untuk pelanggan yang sudah reservasi.
    public const TIPE_PELANGGAN = ['Walk in customer', 'Reserved customer'];

    protected string $table = 'transaksi';
    protected string $pk = 'id_transaksi';
    protected string $prefix = 'T';
    protected array $columns = [];

    /** Daftar transaksi + nama kasir + jumlah item, dengan filter tanggal dari-sampai (opsional). */
    public function withKasir(?string $dari = null, ?string $sampai = null): array
    {
        $where = [];
        $params = [];

        if ($dari) {
            $where[] = 'DATE(t.waktu_transaksi) >= ?';
            $params[] = $dari;
        }
        if ($sampai) {
            $where[] = 'DATE(t.waktu_transaksi) <= ?';
            $params[] = $sampai;
        }

        // Kolom jumlah_item dihitung dengan subquery (query kecil di dalam SELECT).
        $sql = "SELECT t.*, p.nama_pegawai AS kasir,
                    (SELECT COALESCE(SUM(d.jumlah),0)
                        FROM detail_transaksi d
                        WHERE d.id_transaksi = t.id_transaksi) AS jumlah_item
                FROM transaksi t
                JOIN pegawai p ON p.id_pegawai = t.id_pegawai";

        if ($where) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }

        $sql .= ' ORDER BY t.waktu_transaksi DESC';
        $st = $this->db->prepare($sql);
        $st->execute($params);

        return $st->fetchAll();
    }

    /** Struk lengkap: header + kasir + rincian item (transaksi, pegawai, detail_transaksi, menu). */
    public function struk(string $id): ?array
    {
        $head = $this->query('transaksi t')
            ->select('t.*', 'p.nama_pegawai AS kasir')
            ->join('pegawai p', 'p.id_pegawai', '=', 't.id_pegawai')
            ->where('t.id_transaksi', $id)->first();
        if (!$head) return null;

        $head['items'] = $this->query('detail_transaksi d')
            ->select('d.id_detail', 'm.nama_menu', 'd.jumlah', 'd.harga_satuan', 'd.subtotal')
            ->join('menu m', 'm.id_menu', '=', 'd.id_menu')
            ->where('d.id_transaksi', $id)->orderBy('d.id_detail')->get();
        return $head;
    }

    /**
     * Nomor pemesanan berikutnya untuk satu hari operasional (1, 2, 3, ...).
     * FOR UPDATE mengunci baris hari itu sampai transaction selesai, jadi dua kasir
     * yang menyimpan bersamaan tidak akan mendapat nomor yang sama.
     * Harus dipanggil di dalam transaction.
     */
    private function nomorAntrianBerikutnya(string $hariOperasional): int
    {
        $st = $this->db->prepare(
            'SELECT COALESCE(MAX(no_antrian), 0) + 1 FROM transaksi WHERE tanggal_operasional = ? FOR UPDATE'
        );
        $st->execute([$hariOperasional]);
        return (int)$st->fetchColumn();
    }

    /**
     * Simpan transaksi + item dalam satu DB transaction.
     * Harga dan status menu SELALU dibaca dari database, bukan dari browser.
     * $data: waktu_transaksi, id_pegawai, metode_pembayaran, bayar, tipe_pelanggan.
     * @param array $items [['id_menu'=>'M001','jumlah'=>2], ...]
     */
    public function createWithItems(array $data, array $items): string
    {
        if (empty($items)) {
            throw new InvalidArgumentException('Keranjang masih kosong.');
        }

        // Jenis pelanggan harus salah satu pilihan yang sah; kosong = walk in.
        $tipe = (string)($data['tipe_pelanggan'] ?? '') ?: self::TIPE_PELANGGAN[0];
        if (!in_array($tipe, self::TIPE_PELANGGAN, true)) {
            throw new InvalidArgumentException('Jenis pelanggan tidak valid.');
        }

        // DATABASE TRANSACTION dimulai. Perubahan baru permanen setelah commit().
        $this->db->beginTransaction();

        try {
            $total = 0;
            $detail = [];

            // 1. Validasi menu dan hitung total berdasarkan harga database
            foreach ($items as $item) {
                $idMenu = $item['id_menu'];
                $jumlah = (int)$item['jumlah'];

                if ($jumlah <= 0) {
                    throw new InvalidArgumentException('Jumlah menu tidak valid.');
                }

                // Harga diambil dari database, BUKAN dari browser.
                $menu = (new Menu())->hargaAktif($idMenu);

                if (!$menu || (int)$menu['aktif'] !== 1) {
                    throw new InvalidArgumentException('Menu tidak tersedia.');
                }

                $harga = (float)$menu['harga'];
                $subtotal = $harga * $jumlah;

                $total += $subtotal;

                $detail[] = [
                    'id_menu' => $idMenu,
                    'jumlah' => $jumlah,
                    'harga_satuan' => $harga,
                    'subtotal' => $subtotal
                ];
            }

            // 2. Validasi pembayaran: Cash harus cukup, QRIS otomatis pas.
            $bayar = (float)($data['bayar'] ?? 0);

            if ($data['metode_pembayaran'] === 'Cash' && $bayar < $total) {
                throw new InvalidArgumentException(
                    'Uang pembayaran kurang dari total transaksi.'
                );
            }

            if ($data['metode_pembayaran'] === 'QRIS Statis') {
                $bayar = $total;
            }

            $kembalian = $bayar - $total;

            // 3. Membuat ID transaksi
            $idTransaksi = $this->nextId();

            // 4. Nomor struk (unik) dan nomor pemesanan harian
            $noStruk = date('ymdHis') . random_int(10, 99);
            $hariOperasional = hariOperasional($data['waktu_transaksi']);
            $noAntrian = $this->nomorAntrianBerikutnya($hariOperasional);

            // 5. Menyimpan transaksi utama
            $this->query()->insert([
                'id_transaksi' => $idTransaksi,
                'no_struk' => $noStruk,
                'waktu_transaksi' => $data['waktu_transaksi'],
                'tanggal_operasional' => $hariOperasional,
                'no_antrian' => $noAntrian,
                'tipe_pelanggan' => $tipe,
                'id_pegawai' => $data['id_pegawai'],
                'metode_pembayaran' => $data['metode_pembayaran'],
                'total' => $total,
                'ppn' => 0,
                'bayar' => $bayar,
                'kembalian' => $kembalian
            ]);

            // 6. Menyimpan detail item transaksi
            foreach ($detail as $item) {
                $row = $this->query('detail_transaksi')
                    ->select('MAX(CAST(SUBSTRING(id_detail, 2) AS UNSIGNED)) AS n')
                    ->first();

                $idDetail = 'D' . str_pad(
                    (string)((int)$row['n'] + 1),
                    3,
                    '0',
                    STR_PAD_LEFT
                );

                $this->query('detail_transaksi')->insert([
                    'id_detail' => $idDetail,
                    'id_transaksi' => $idTransaksi,
                    'id_menu' => $item['id_menu'],
                    'jumlah' => $item['jumlah'],
                    'harga_satuan' => $item['harga_satuan'],
                    'subtotal' => $item['subtotal']
                ]);
            }

            // 7. Semua langkah berhasil -> simpan permanen
            $this->db->commit();

            return $idTransaksi;

        } catch (Throwable $e) {
            // Ada yang gagal -> batalkan SEMUA perubahan. Tidak ada transaksi tersimpan tanpa detailnya.
            $this->db->rollBack();

            throw $e;
        }
    }
}
