<?php
declare(strict_types=1);

/*
 * Halaman Menu (owner). Cukup mendefinisikan model, field form, kolom tabel, dan aturan validasi; sisanya dari CrudController.
 */

class MenuController extends CrudController
{
    protected string $page = 'menu';
    protected string $judul = 'Menu';
    protected string $noun = 'menu';
    protected string $pk = 'id_menu';

    protected function model(): BaseModel { return new Menu(); }

    // Daftar input pada form tambah/ubah. 'select' = dropdown; 'options' = pilihan nilai => label.
    protected function fields(): array
    {
        $opt = [];
        foreach ((new Kategori())->all('nama_kategori') as $k) { $opt[$k['id_kategori']] = $k['nama_kategori']; }
        return [
            ['name' => 'nama_menu',   'label' => 'Nama menu', 'type' => 'text', 'required' => true],
            ['name' => 'id_kategori', 'label' => 'Kategori',  'type' => 'select', 'options' => $opt, 'required' => true],
            ['name' => 'harga',       'label' => 'Harga (Rp)', 'type' => 'number', 'required' => true],
            ['name' => 'aktif',       'label' => 'Status',     'type' => 'select', 'required' => true,
             'options' => ['1' => 'Aktif (bisa dipesan)', '0' => 'Nonaktif']],
            // type 'file' = unggah gambar; 'dir' = subfolder di public/uploads/. Kosongkan saat mengubah jika gambar tidak diganti.
            ['name' => 'gambar',      'label' => 'Gambar menu (JPG/PNG/WebP, maks. 2 MB)', 'type' => 'file', 'dir' => 'menu'],
        ];
    }

    // Kolom yang ditampilkan di tabel. 'format' menentukan cara menampilkan (rupiah, status, dst.).
    protected function columns(): array
    {
        return [
            ['key' => 'id_menu', 'label' => 'ID'],
            ['key' => 'gambar', 'label' => 'Gambar', 'format' => 'img', 'dir' => 'menu'],
            ['key' => 'nama_menu', 'label' => 'Menu'],
            ['key' => 'nama_kategori', 'label' => 'Kategori'],
            ['key' => 'harga', 'label' => 'Harga', 'format' => 'rupiah'],
            ['key' => 'aktif', 'label' => 'Status', 'format' => 'status'],
        ];
    }

    // Override: data tabel diambil dari Menu::withKategori() agar ada nama kategori dan bisa difilter ?kategori=.
    protected function rows(): array { return (new Menu())->withKategori($_GET['kategori'] ?? null); }

    // Data tambahan untuk View: tombol filter kategori.
    protected function extra(): array
    {
        return ['filter' => (new Kategori())->all('nama_kategori'), 'filterKey' => 'kategori', 'aktif' => $_GET['kategori'] ?? ''];
    }

    // Validasi tambahan khusus menu. Mengembalikan teks error, atau null jika lolos.
    protected function validate(array $in): ?string
    {
        return (!is_numeric($in['harga']) || (float)$in['harga'] < 0) ? 'Harga harus angka dan tidak boleh negatif.' : null;
    }
}
