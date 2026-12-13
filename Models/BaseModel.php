<?php
declare(strict_types=1);

/*
 * MODEL = kelas yang berbicara dengan database. Controller tidak menulis SQL; ia memanggil model.
 * BaseModel adalah 'induk' berisi CRUD (Create, Read, Update, Delete) yang sama untuk semua tabel.
 * Model lain (Menu, Pegawai, dst.) cukup `extends BaseModel` dan mengisi $table, $pk, $prefix, $columns.
 */

/**
 * Kelas induk semua model. CRUD generik memakai QueryBuilder (PDO + parameter binding),
 * sehingga model turunan cukup mendefinisikan tabel, primary key, prefix ID, dan kolom.
 */
// abstract = kelas ini tidak boleh dibuat langsung (`new BaseModel()` error); hanya untuk diwariskan.
abstract class BaseModel
{
    // protected = bisa dipakai kelas ini dan turunannya, tapi tidak dari luar.
    protected PDO $db;
    protected string $table;
    protected string $pk;
    // Awalan ID otomatis: 'M' menghasilkan M001, M002, ... (ID di tabel berbentuk VARCHAR, bukan auto-increment).
    protected string $prefix;      // contoh: 'M' -> M001
    // Daftar kolom yang BOLEH diisi dari form. Kolom lain di data kiriman diabaikan (perlindungan sederhana).
    protected array  $columns = []; // kolom selain PK yang boleh diisi

    public function __construct()
    {
        $this->db = Database::conn();
    }

    /** Query builder baru untuk tabel model ini (atau tabel lain, boleh dengan alias). */
    // Membuat Query Builder baru untuk tabel model ini. Dipakai di seluruh method di bawah.
    protected function query(?string $table = null): QueryBuilder
    {
        return (new QueryBuilder($this->db))->table($table ?? $this->table);
    }

    // SELECT * FROM tabel ORDER BY ... -- semua baris.
    public function all(string $order = ''): array
    {
        return $this->query()->orderBy($order ?: $this->pk)->get();
    }

    // Satu baris berdasarkan primary key, atau null jika tidak ada.
    public function find(string $id): ?array
    {
        return $this->query()->where($this->pk, $id)->first();
    }

    /** Membuat ID berikutnya, mis. M034 -> M035. */
    // Membuat ID baru: ambil angka terbesar yang ada (M034 -> 34), tambah 1, jadi M035.
    public function nextId(): string
    {
        $len = strlen($this->prefix) + 1;
        $row = $this->query()->select("MAX(CAST(SUBSTRING({$this->pk}, $len) AS UNSIGNED)) AS n")->first();
        return $this->prefix . str_pad((string)((int)$row['n'] + 1), 3, '0', STR_PAD_LEFT);
    }

    /** Hanya kolom yang ada di $columns dan dikirim di $data yang disimpan. */
    // INSERT. ID dibuat otomatis, lalu kolom dari form disimpan lewat pick().
    public function create(array $data): string
    {
        $id = $this->nextId();
        $this->query()->insert([$this->pk => $id] + $this->pick($data));
        return $id;
    }

    // UPDATE ... WHERE primary key = $id.
    public function update(string $id, array $data): void
    {
        $this->query()->where($this->pk, $id)->update($this->pick($data));
    }

    // DELETE ... WHERE primary key = $id. Gagal bila data masih dipakai tabel lain (foreign key).
    public function delete(string $id): void
    {
        $this->query()->where($this->pk, $id)->delete();
    }

    public function count(): int
    {
        return $this->query()->count();
    }

    // Menyaring data kiriman: hanya kolom yang terdaftar di $columns dan benar-benar dikirim.
    // String kosong diubah menjadi NULL (mis. jam pulang yang belum diisi).
    private function pick(array $data): array
    {
        $out = [];
        foreach ($this->columns as $c) {
            if (array_key_exists($c, $data)) {
                $out[$c] = ($data[$c] === '' ? null : $data[$c]);
            }
        }
        return $out;
    }
}
