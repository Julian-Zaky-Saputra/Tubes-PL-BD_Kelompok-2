<?php
declare(strict_types=1);

class Absensi extends BaseModel
{
    protected string $table = 'absensi';
    protected string $pk = 'id_absensi';
    protected string $prefix = 'A';
    protected array $columns = ['id_pegawai', 'tanggal', 'jam_masuk', 'jam_pulang'];

    public function withPegawai(): array
    {
        return $this->db->query(
            "SELECT a.*, p.nama_pegawai, p.jabatan
             FROM absensi a JOIN pegawai p ON p.id_pegawai = a.id_pegawai
             ORDER BY a.tanggal DESC, a.jam_masuk DESC, a.id_absensi DESC"
        )->fetchAll();
    }
}
