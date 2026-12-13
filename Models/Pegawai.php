<?php
declare(strict_types=1);

/*
 * Model Pegawai: data karyawan sekaligus AKUN LOGIN (username, password hash, role).
 * Jabatan (Kasir, Barista, ...) adalah pekerjaannya; role (owner/karyawan) adalah hak akses di sistem. Keduanya berbeda.
 */
class Pegawai extends BaseModel
{
    // const = nilai tetap, dipakai untuk mengisi pilihan di form.
    public const JABATAN = ['Owner', 'Kasir', 'Barista', 'Kitchen', 'Runner'];
    public const ROLE = ['owner' => 'Owner', 'karyawan' => 'Karyawan'];

    protected string $table = 'pegawai';
    protected string $pk = 'id_pegawai';
    protected string $prefix = 'P';
    protected array $columns = ['nama_pegawai', 'jabatan', 'username', 'password', 'role'];

    // Override: method ini MENIMPA all() milik BaseModel. Kolom password sengaja tidak diambil
    // supaya hash tidak ikut terkirim ke halaman.
    public function all(string $order = ''): array
    {
        return $this->query()
            ->select('id_pegawai', 'nama_pegawai', 'jabatan', 'username', 'role')
            ->orderBy($order ?: $this->pk)->get();
    }

    /** Dipakai saat login: ambil akun (termasuk password) berdasarkan username. */
    public function byUsername(string $username): ?array
    {
        return $this->query()->where('username', $username)->first();
    }

    /** Simpan hash baru untuk satu pegawai (dipakai Auth saat meng-upgrade password lama). */
    public function simpanHash(string $id, string $hash): void
    {
        $this->query()->where($this->pk, $id)->update(['password' => $hash]);
    }

    // Password diubah jadi hash dulu (password_hash) sebelum disimpan, lalu diteruskan ke create() milik BaseModel (parent).
    public function create(array $data): string
    {
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        return parent::create($data);
    }

    // Password kosong = tidak diubah (kolomnya dibuang dari data). Jika diisi, di-hash lalu disimpan.
    public function update(string $id, array $data): void
    {
        if (($data['password'] ?? '') === '') {
            unset($data['password']);
        } else {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }

        parent::update($id, $data);
    }
}
