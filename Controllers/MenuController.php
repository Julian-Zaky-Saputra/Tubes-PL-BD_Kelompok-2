<?php
declare(strict_types=1);

class MenuController extends CrudController
{
    protected string $page = 'menu';
    protected string $judul = 'Menu';
    protected string $noun = 'menu';
    protected string $pk = 'id_menu';

    protected function model(): BaseModel { return new Menu(); }

    protected function fields(): array
    {
        $opt = [];
        foreach ((new Kategori())->all('nama_kategori') as $k) { $opt[$k['id_kategori']] = $k['nama_kategori']; }
        return [
            ['name' => 'nama_menu',   'label' => 'Nama menu', 'type' => 'text', 'required' => true],
            ['name' => 'id_kategori', 'label' => 'Kategori',  'type' => 'select', 'options' => $opt, 'required' => true],
            ['name' => 'harga',       'label' => 'Harga (Rp)', 'type' => 'number', 'required' => true],
        ];
    }

    protected function columns(): array
    {
        return [
            ['key' => 'id_menu', 'label' => 'ID'],
            ['key' => 'nama_menu', 'label' => 'Menu'],
            ['key' => 'nama_kategori', 'label' => 'Kategori'],
            ['key' => 'harga', 'label' => 'Harga', 'format' => 'rupiah'],
        ];
    }

    protected function rows(): array { return (new Menu())->withKategori($_GET['kategori'] ?? null); }

    protected function extra(): array
    {
        return ['filter' => (new Kategori())->all('nama_kategori'), 'filterKey' => 'kategori', 'aktif' => $_GET['kategori'] ?? ''];
    }

    protected function validate(array $in): ?string
    {
        return (!is_numeric($in['harga']) || (float)$in['harga'] < 0) ? 'Harga harus angka dan tidak boleh negatif.' : null;
    }
}
