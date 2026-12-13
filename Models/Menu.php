<?php
declare(strict_types=1);

/*
 * Model Menu. withKategori() menggabungkan tabel menu dan kategori (JOIN) supaya nama kategori ikut tampil.
 */

class Menu extends BaseModel
{
    protected string $table = 'menu';
    protected string $pk = 'id_menu';
    protected string $prefix = 'M';
    protected array $columns = ['nama_menu', 'id_kategori', 'harga', 'aktif', 'gambar'];

    /** Daftar menu + nama kategori, dengan filter kategori / kata kunci / hanya yang aktif. */
    // Semua parameter opsional. Filter hanya ditambahkan jika ada nilainya, jadi satu method melayani
    // halaman Menu, laporan, dan kasir.
    public function withKategori(?string $idKategori = null, ?string $cari = null, bool $hanyaAktif = false): array
    {
        // Contoh Query Builder: SELECT kolom FROM menu m JOIN kategori k ON ... Huruf 'm' dan 'k' adalah alias tabel.
        $q = $this->query('menu m')
            ->select('m.id_menu', 'm.nama_menu', 'm.id_kategori', 'k.nama_kategori', 'm.harga', 'm.aktif', 'm.gambar')
            ->join('kategori k', 'k.id_kategori', '=', 'm.id_kategori');
        if ($idKategori) $q->where('m.id_kategori', $idKategori);
        if ($cari)       $q->whereLike('m.nama_menu', $cari);
        // Menu nonaktif tidak ikut diambil bila diminta.
        if ($hanyaAktif) $q->where('m.aktif', 1);
        return $q->orderBy('m.id_menu')->get();
    }

    /** Harga + status satu menu (dipakai kasir untuk menghitung ulang total). */
    // Dipakai kasir untuk membaca harga ASLI dari database (bukan harga kiriman browser).
    public function hargaAktif(string $idMenu): ?array
    {
        return $this->query()->select('id_menu', 'nama_menu', 'harga', 'aktif')->where('id_menu', $idMenu)->first();
    }
}
