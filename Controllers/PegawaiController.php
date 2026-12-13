<?php
declare(strict_types=1);

/*
 * Halaman Pegawai (owner): kelola data pegawai sekaligus akun login mereka.
 */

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
            ['name' => 'username', 'label' => 'Username login', 'type' => 'text', 'required' => true],
            ['name' => 'role', 'label' => 'Hak akses', 'type' => 'select', 'required' => true, 'options' => Pegawai::ROLE],
            ['name' => 'password', 'label' => 'Password (kosongkan jika tidak diubah)', 'type' => 'password'],
        ];
    }

    protected function columns(): array
    {
        return [
            ['key' => 'id_pegawai', 'label' => 'ID'],
            ['key' => 'nama_pegawai', 'label' => 'Nama'],
            ['key' => 'jabatan', 'label' => 'Jabatan'],
            ['key' => 'username', 'label' => 'Username'],
            ['key' => 'role', 'label' => 'Hak akses', 'format' => 'ucfirst'],
        ];
    }

    // Aturan akun: format username, password wajib untuk akun baru (min. 6 karakter),
    // dan akun yang sedang dipakai tidak boleh diturunkan rolenya.
    protected function validate(array $in): ?string
    {
        if (!preg_match('/^[A-Za-z0-9_.]{3,50}$/', $in['username'])) {
            return 'Username 3–50 karakter: huruf, angka, titik, atau garis bawah.';
        }
        if ($this->editingId === '' && $in['password'] === '') return 'Password wajib diisi untuk pegawai baru.';
        if ($in['password'] !== '' && strlen($in['password']) < 6) return 'Password minimal 6 karakter.';
        if ($this->editingId === Auth::id() && $in['role'] !== 'owner') return 'Hak akses akun yang sedang dipakai tidak bisa diturunkan.';
        return null;
    }

    // Override: akun yang sedang login tidak boleh menghapus dirinya sendiri. Lalu diteruskan ke parent::delete() milik CrudController.
    public function delete(): void
    {
        $this->requirePost();
        if (($_POST['id'] ?? '') === Auth::id()) {
            flash('error', 'Akun yang sedang dipakai tidak bisa dihapus.');
            redirect($this->page);
        }
        parent::delete();
    }
}
