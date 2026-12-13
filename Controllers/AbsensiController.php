<?php
declare(strict_types=1);

/*
 * Halaman 'Data absensi' (owner): CRUD absensi untuk koreksi manual.
 * Beda dengan AttendanceController, yang dipakai pegawai untuk absen masuk/pulang sendiri.
 */

class AbsensiController extends CrudController
{
    protected string $page = 'absensi-data';
    protected string $judul = 'Data absensi';
    protected string $noun = 'absensi';
    protected string $pk = 'id_absensi';

    protected function model(): BaseModel { return new Absensi(); }
    protected function fields(): array
    {
        $opt = [];
        foreach ((new Pegawai())->all() as $p) { $opt[$p['id_pegawai']] = $p['nama_pegawai'] . ' (' . $p['jabatan'] . ')'; }
        return [
            ['name' => 'id_pegawai', 'label' => 'Pegawai', 'type' => 'select', 'options' => $opt, 'required' => true],
            ['name' => 'tanggal', 'label' => 'Tanggal', 'type' => 'date', 'required' => true],
            ['name' => 'jam_masuk', 'label' => 'Jam masuk', 'type' => 'time', 'required' => true],
            ['name' => 'jam_pulang', 'label' => 'Jam pulang (kosongkan jika belum)', 'type' => 'time'],
        ];
    }
    protected function columns(): array
    {
        return [
            ['key' => 'tanggal', 'label' => 'Tanggal', 'format' => 'tgl'],
            ['key' => 'nama_pegawai', 'label' => 'Pegawai'],
            ['key' => 'jabatan', 'label' => 'Jabatan'],
            ['key' => 'jam_masuk', 'label' => 'Masuk', 'format' => 'jam'],
            ['key' => 'jam_pulang', 'label' => 'Pulang', 'format' => 'jam'],
        ];
    }
    protected function rows(): array { return (new Absensi())->withPegawai(); }
    // Jam pulang tidak boleh lebih awal dari jam masuk.
    protected function validate(array $in): ?string
    {
        return ($in['jam_pulang'] !== '' && $in['jam_pulang'] < $in['jam_masuk']) ? 'Jam pulang tidak boleh lebih awal dari jam masuk.' : null;
    }
}
