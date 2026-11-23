<?php
declare(strict_types=1);

class Transaksi extends BaseModel
{
    protected string $table = 'transaksi';
    protected string $pk = 'id_transaksi';
    protected string $prefix = 'T';
    protected array $columns = [];

    public function withKasir(): array
    {
        return $this->db->query(
            "SELECT t.*, p.nama_pegawai AS kasir,
                    (SELECT COALESCE(SUM(d.jumlah),0) FROM detail_transaksi d WHERE d.id_transaksi = t.id_transaksi) AS jumlah_item
             FROM transaksi t JOIN pegawai p ON p.id_pegawai = t.id_pegawai
             ORDER BY t.waktu_transaksi DESC"
        )->fetchAll();
    }

    /** Struk lengkap: header + kasir + rincian item (JOIN transaksi, pegawai, detail_transaksi, menu). */
    public function struk(string $id): ?array
    {
        $st = $this->db->prepare(
            "SELECT t.*, p.nama_pegawai AS kasir FROM transaksi t
             JOIN pegawai p ON p.id_pegawai = t.id_pegawai WHERE t.id_transaksi = ?"
        );
        $st->execute([$id]);
        $head = $st->fetch();
        if (!$head) return null;

        $st = $this->db->prepare(
            "SELECT d.id_detail, m.nama_menu, d.jumlah, d.harga_satuan, d.subtotal
             FROM detail_transaksi d JOIN menu m ON m.id_menu = d.id_menu
             WHERE d.id_transaksi = ? ORDER BY d.id_detail"
        );
        $st->execute([$id]);
        $head['items'] = $st->fetchAll();
        return $head;
    }

    /**
     * Simpan transaksi baru beserta item-itemnya dalam satu DB transaction.
     * Harga satuan selalu diambil dari tabel menu (bukan dari input form).
     * @param array $items [['id_menu'=>'M001','jumlah'=>2], ...]
     */
    public function createWithItems(array $h, array $items): string
    {
        $this->db->beginTransaction();
        try {
            $idT = $this->nextId();
            $q = $this->db->prepare('SELECT harga FROM menu WHERE id_menu = ?');
            $rows = [];
            $total = 0.0;
            foreach ($items as $it) {
                $q->execute([$it['id_menu']]);
                $harga = $q->fetchColumn();
                if ($harga === false) throw new InvalidArgumentException('Menu tidak ditemukan: ' . $it['id_menu']);
                $sub = (float)$harga * (int)$it['jumlah'];
                $total += $sub;
                $rows[] = [$it['id_menu'], (int)$it['jumlah'], (float)$harga, $sub];
            }
            if (!$rows) throw new InvalidArgumentException('Tambahkan minimal satu menu.');

            $ppn = (float)($h['ppn'] ?? 0);
            $bayar = (float)$h['bayar'];
            if ($bayar < $total) throw new InvalidArgumentException('Uang bayar kurang dari total ' . rupiah($total) . '.');

            $this->db->prepare(
                'INSERT INTO transaksi (id_transaksi, no_struk, waktu_transaksi, id_pegawai, metode_pembayaran, total, ppn, bayar, kembalian)
                 VALUES (?,?,?,?,?,?,?,?,?)'
            )->execute([$idT, $h['no_struk'], $h['waktu_transaksi'], $h['id_pegawai'], $h['metode_pembayaran'], $total, $ppn, $bayar, $bayar - $total]);

            $n = (int)$this->db->query('SELECT COALESCE(MAX(CAST(SUBSTRING(id_detail,2) AS UNSIGNED)),0) FROM detail_transaksi')->fetchColumn();
            $ins = $this->db->prepare('INSERT INTO detail_transaksi (id_detail,id_transaksi,id_menu,jumlah,harga_satuan,subtotal) VALUES (?,?,?,?,?,?)');
            foreach ($rows as $r) {
                $n++;
                $ins->execute(['D' . str_pad((string)$n, 3, '0', STR_PAD_LEFT), $idT, ...$r]);
            }
            $this->db->commit();
            return $idT;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /** Hapus transaksi: rincian dulu, baru header. */
    public function delete(string $id): void
    {
        $this->db->beginTransaction();
        try {
            $this->db->prepare('DELETE FROM detail_transaksi WHERE id_transaksi = ?')->execute([$id]);
            parent::delete($id);
            $this->db->commit();
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}
