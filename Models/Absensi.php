<?php
declare(strict_types=1);

/*
 * Model Absensi. Aturan: satu pegawai hanya punya SATU baris per tanggal (UNIQUE di database).
 * Absen masuk = INSERT baris baru. Absen pulang = UPDATE baris yang sama (kolom jam_pulang).
 * Tanggal dan jam selalu diambil dari server (date()), tidak pernah dari input pengguna.
 */

class Absensi extends BaseModel
{
    protected string $table = 'absensi';
    protected string $pk = 'id_absensi';
    protected string $prefix = 'A';
    protected array $columns = ['id_pegawai', 'tanggal', 'jam_masuk', 'jam_pulang'];

    /** Dipakai CRUD Data absensi (owner). */
    // Daftar absensi + nama pegawai (JOIN). $limit > 0 membatasi jumlah baris.
    public function withPegawai(int $limit = 0): array
    {
        $q = $this->query('absensi a')
            ->select('a.*', 'p.nama_pegawai', 'p.jabatan')
            ->join('pegawai p', 'p.id_pegawai', '=', 'a.id_pegawai')
            ->orderBy('a.tanggal', 'DESC')->orderBy('a.jam_masuk', 'DESC')->orderBy('a.id_absensi', 'DESC');
        if ($limit > 0) $q->limit($limit);
        return $q->get();
    }

    // Baris absensi milik pegawai itu untuk tanggal hari ini, atau null jika belum absen.
    public function hariIni(string $idPegawai): ?array
    {
        return $this->query()->where('id_pegawai', $idPegawai)->where('tanggal', date('Y-m-d'))->first();
    }

    /** Belum Absen / Sedang Bekerja / Selesai -- berdasarkan data di database. */
    // Status ditentukan dari DATA database, bukan dari tampilan:
    // belum ada baris = Belum Absen; jam_pulang kosong = Sedang Bekerja; jam_pulang terisi = Selesai.
    public static function status(?array $row): string
    {
        if (!$row) return 'Belum Absen';
        return $row['jam_pulang'] === null ? 'Sedang Bekerja' : 'Selesai';
    }

    /** @throws DomainException jika aturan absensi dilanggar */
    // throw DomainException = melempar error aturan bisnis; ditangkap controller dan ditampilkan sebagai pesan.
    public function masuk(string $idPegawai): string
    {
        if ($this->hariIni($idPegawai)) {
            throw new DomainException('Anda sudah melakukan absensi masuk hari ini.');
        }
        try {
            $this->create(['id_pegawai' => $idPegawai, 'tanggal' => date('Y-m-d'), 'jam_masuk' => date('H:i:s')]);
        } catch (PDOException $e) {
            // Jaga-jaga jika dua permintaan datang bersamaan: UNIQUE di database menolak yang kedua (kode error MySQL 1062).
            if ((int)($e->errorInfo[1] ?? 0) === 1062) { // UNIQUE (id_pegawai, tanggal)
                throw new DomainException('Anda sudah melakukan absensi masuk hari ini.');
            }
            throw $e;
        }
        return date('H.i');
    }

    /** @throws DomainException jika aturan absensi dilanggar */
    // Urutan pengecekan: sudah masuk? belum pulang? baru kemudian UPDATE.
    public function pulang(string $idPegawai): string
    {
        $row = $this->hariIni($idPegawai);
        if (!$row) throw new DomainException('Anda belum melakukan absensi masuk hari ini.');
        if ($row['jam_pulang'] !== null) throw new DomainException('Anda sudah melakukan absensi pulang hari ini.');

        // whereNull('jam_pulang') memastikan hanya baris yang BELUM pulang yang diubah.
        // update() mengembalikan jumlah baris yang berubah; 0 berarti sudah ada yang mengisi lebih dulu.
        $n = $this->query()->where('id_absensi', $row['id_absensi'])->whereNull('jam_pulang')
                  ->update(['jam_pulang' => date('H:i:s')]);
        if ($n === 0) throw new DomainException('Anda sudah melakukan absensi pulang hari ini.');
        return date('H.i');
    }
}
