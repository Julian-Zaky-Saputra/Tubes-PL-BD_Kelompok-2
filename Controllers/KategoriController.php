<?php
declare(strict_types=1);

/*
 * Halaman Kategori (owner). Kolom 'jumlah menu' datang dari Kategori::withMenuCount().
 */

class KategoriController extends CrudController
{
    protected string $page = 'kategori';
    protected string $judul = 'Kategori';
    protected string $noun = 'kategori';
    protected string $pk = 'id_kategori';

    protected function model(): BaseModel { return new Kategori(); }
    protected function fields(): array
    {
        return [['name' => 'nama_kategori', 'label' => 'Nama kategori', 'type' => 'text', 'required' => true]];
    }
    protected function columns(): array
    {
        return [
            ['key' => 'id_kategori', 'label' => 'ID'],
            ['key' => 'nama_kategori', 'label' => 'Kategori'],
            ['key' => 'jumlah_menu', 'label' => 'Jumlah menu', 'format' => 'num'],
        ];
    }
    protected function rows(): array { return (new Kategori())->withMenuCount(); }
}
