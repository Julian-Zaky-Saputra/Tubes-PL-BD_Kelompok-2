<?php
declare(strict_types=1);

/*
 * Model Laporan: query ringkasan (SUM, COUNT, GROUP BY). Hanya membaca, tidak mengubah data.
 * Memakai SQL biasa karena bentuk query-nya lebih rumit daripada yang dibutuhkan Query Builder sederhana.
 */

/** Query rekap/analitik (read-only) untuk dashboard dan halaman laporan. */
class Laporan
{
    private PDO $db;
    public function __construct() { $this->db = Database::conn(); }

    // Membuat bagian WHERE untuk filter tanggal dari-sampai (kalau diisi) beserta nilai bind-nya.
    private function range(?string $dari, ?string $sampai, string $col = 't.waktu_transaksi'): array
    {
        $w = []; $a = [];
        if ($dari)   { $w[] = "DATE($col) >= ?"; $a[] = $dari; }
        if ($sampai) { $w[] = "DATE($col) <= ?"; $a[] = $sampai; }
        return [$w ? ' WHERE ' . implode(' AND ', $w) : '', $a];
    }

    // Angka untuk kartu dashboard: jumlah struk, total penjualan, item terjual, rata-rata per struk.
    public function ringkasan(?string $dari, ?string $sampai): array
    {
        [$w, $a] = $this->range($dari, $sampai);
        $st = $this->db->prepare("SELECT COUNT(*) AS jumlah_transaksi, COALESCE(SUM(t.total),0) AS total_penjualan FROM transaksi t $w");
        $st->execute($a);
        $r = $st->fetch();

        $st = $this->db->prepare(
            "SELECT COALESCE(SUM(d.jumlah),0) FROM detail_transaksi d JOIN transaksi t ON t.id_transaksi = d.id_transaksi $w"
        );
        $st->execute($a);
        $r['item_terjual'] = (int)$st->fetchColumn();
        $r['rata_rata'] = $r['jumlah_transaksi'] ? $r['total_penjualan'] / $r['jumlah_transaksi'] : 0;
        return $r;
    }

    // Total penjualan per tanggal (GROUP BY tanggal) untuk grafik batang.
    public function penjualanHarian(?string $dari, ?string $sampai): array
    {
        [$w, $a] = $this->range($dari, $sampai);
        $st = $this->db->prepare(
            "SELECT DATE(t.waktu_transaksi) AS tanggal, COUNT(*) AS transaksi, SUM(t.total) AS total
             FROM transaksi t $w GROUP BY DATE(t.waktu_transaksi) ORDER BY tanggal"
        );
        $st->execute($a);
        return $st->fetchAll();
    }

    /** Peringkat menu berdasarkan jumlah terjual. LEFT JOIN supaya menu yang belum laku (0) ikut tampil. */
    // Menu terlaris (DESC) dan tersepi (ASC). LEFT JOIN agar menu yang belum pernah terjual tetap muncul dengan jumlah 0.
    public function peringkatMenu(?string $dari, ?string $sampai, string $arah = 'DESC', int $limit = 5): array
    {
        $arah = strtoupper($arah) === 'ASC' ? 'ASC' : 'DESC';
        $cond = []; $a = [];
        if ($dari)   { $cond[] = 'DATE(t.waktu_transaksi) >= ?'; $a[] = $dari; }
        if ($sampai) { $cond[] = 'DATE(t.waktu_transaksi) <= ?'; $a[] = $sampai; }
        $on = $cond ? ' AND ' . implode(' AND ', $cond) : '';
        $limit = max(1, $limit);
        // Filter tanggal ditaruh di dalam join (d + t) supaya item di luar periode tidak ikut terhitung.
        $st = $this->db->prepare(
            "SELECT m.id_menu, m.nama_menu, k.nama_kategori, COALESCE(SUM(d.jumlah),0) AS terjual
             FROM menu m
             JOIN kategori k ON k.id_kategori = m.id_kategori
             LEFT JOIN (detail_transaksi d JOIN transaksi t ON t.id_transaksi = d.id_transaksi $on)
                    ON d.id_menu = m.id_menu
             GROUP BY m.id_menu, m.nama_menu, k.nama_kategori
             ORDER BY terjual $arah, m.nama_menu ASC LIMIT $limit"
        );
        $st->execute($a);
        return $st->fetchAll();
    }

    /** Rekap absensi per pegawai (LEFT JOIN: pegawai tanpa absensi tetap tampil dengan 0). */
    // LEFT JOIN pegawai -> absensi: pegawai tanpa absensi tetap tampil dengan 0 hari hadir.
    public function rekapAbsensi(?string $dari = null, ?string $sampai = null): array
    {
        $cond = []; $a = [];
        if ($dari)   { $cond[] = 'a.tanggal >= ?'; $a[] = $dari; }
        if ($sampai) { $cond[] = 'a.tanggal <= ?'; $a[] = $sampai; }
        $on = $cond ? ' AND ' . implode(' AND ', $cond) : '';
        $st = $this->db->prepare(
            "SELECT p.id_pegawai, p.nama_pegawai, p.jabatan,
                    COUNT(a.id_absensi) AS jumlah_hadir,
                    SUM(a.jam_pulang IS NULL AND a.id_absensi IS NOT NULL) AS belum_pulang
             FROM pegawai p LEFT JOIN absensi a ON a.id_pegawai = p.id_pegawai $on
             GROUP BY p.id_pegawai, p.nama_pegawai, p.jabatan
             ORDER BY jumlah_hadir DESC, p.id_pegawai"
        );
        $st->execute($a);
        return $st->fetchAll();
    }
}
