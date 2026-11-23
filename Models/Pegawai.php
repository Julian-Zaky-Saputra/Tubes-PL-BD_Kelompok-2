<?php
declare(strict_types=1);

class Pegawai extends BaseModel
{
    public const JABATAN = ['Kasir', 'Barista', 'Kitchen', 'Runner'];

    protected string $table = 'pegawai';
    protected string $pk = 'id_pegawai';
    protected string $prefix = 'P';
    protected array $columns = ['nama_pegawai', 'jabatan'];
}
