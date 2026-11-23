<?php
declare(strict_types=1);

class PegawaiController extends CrudController
{
    protected string $page = 'pegawai';
    protected string $judul = 'Pegawai';
    protected string $noun = 'pegawai';
    protected string $pk = 'id_pegawai';

    protected function model(): BaseModel { return new Pegawai(); }
    protected function fields(): array
    {
        return [
            ['name' => 'nama_pegawai', 'label' => 'Nama pegawai', 'type' => 'text', 'required' => true],
            ['name' => 'jabatan', 'label' => 'Jabatan', 'type' => 'select', 'required' => true,
             'options' => array_combine(Pegawai::JABATAN, Pegawai::JABATAN)],
        ];
    }
    protected function columns(): array
    {
        return [
            ['key' => 'id_pegawai', 'label' => 'ID'],
            ['key' => 'nama_pegawai', 'label' => 'Nama'],
            ['key' => 'jabatan', 'label' => 'Jabatan'],
        ];
    }
}
