<?php
declare(strict_types=1);

/*
 * CRUD GENERIK. Menu, Kategori, Pegawai, dan Data absensi memakai kelas ini sebagai induk.
 * Turunannya hanya mendefinisikan: model(), fields() (isi form), columns() (kolom tabel).
 * Tabel + form tambah/ubah + dialog hapus dibuat otomatis oleh Views/crud/index.php.
 * Aksi: index (tampil), save (tambah/ubah), delete (hapus).
 * Field bertipe 'file' (mis. gambar menu) otomatis diunggah ke public/uploads/<dir>/.
 */

/**
 * Controller CRUD generik. Turunannya hanya perlu mendefinisikan model, field form,
 * dan kolom tabel -- tampilan tabel + modal tambah/ubah dibuat otomatis oleh Views/crud/index.php.
 */
// extends BaseController: mewarisi render(), requirePost(), dll.
abstract class CrudController extends BaseController
{
    protected string $page;      // nama halaman di URL
    protected string $judul;     // judul halaman
    protected string $noun;      // 'menu', 'pegawai', ...
    protected string $pk;
    // '' berarti sedang MENAMBAH data baru; berisi ID berarti sedang MENGUBAH data itu.
    protected string $editingId = ''; // '' = tambah baru, selain itu = ID yang sedang diubah

    // Method abstract: turunan WAJIB mengisinya, kalau tidak PHP akan error.
    abstract protected function model(): BaseModel;
    /** @return array<int, array{name:string,label:string,type:string,options?:array,required?:bool}> */
    abstract protected function fields(): array;
    /** @return array<int, array{key:string,label:string,format?:string}> */
    abstract protected function columns(): array;
    protected function rows(): array { return $this->model()->all(); }
    protected function extra(): array { return []; }
    protected function validate(array $in): ?string { return null; }

    // Tampilkan halaman daftar data.
    public function index(): void
    {
        $this->render('crud/index', [
            'page' => $this->page, 'judul' => $this->judul, 'noun' => $this->noun, 'pk' => $this->pk,
            'fields' => $this->fields(), 'columns' => $this->columns(),
            'rows' => $this->rows(), 'extra' => $this->extra(),
        ], $this->judul);
    }

    // Satu method untuk tambah DAN ubah: field tersembunyi __id kosong = tambah, terisi = ubah.
    public function save(): void
    {
        $this->requirePost();
        $id = trim((string)($_POST['__id'] ?? ''));
        $this->editingId = $id;
        $in = [];
        // Cek setiap field di form: ambil nilainya, dan tolak jika field wajib dikosongkan.
        foreach ($this->fields() as $f) {
            if ($f['type'] === 'file') continue;   // berkas diproses setelah validasi (lihat bawah)
            $in[$f['name']] = trim((string)($_POST[$f['name']] ?? ''));
            if (!empty($f['required']) && $in[$f['name']] === '') {
                flash('error', $f['label'] . ' wajib diisi.');
                redirect($this->page);
            }
        }
        if ($err = $this->validate($in)) { flash('error', $err); redirect($this->page); }

        // Data lama dibutuhkan untuk menghapus berkas lama bila diganti.
        $lama = $id === '' ? [] : ($this->model()->find($id) ?? []);

        // Unggah berkas (mis. gambar menu). Hanya field yang benar-benar dipilih pengguna yang diubah.
        $baru = [];   // nama kolom => nama berkas baru
        try {
            foreach ($this->fileFields() as $f) {
                $nama = $this->simpanBerkas($f['name'], $f['dir']);
                if ($nama !== null) { $in[$f['name']] = $nama; $baru[$f['name']] = $nama; }
            }
        } catch (RuntimeException $e) {
            flash('error', $e->getMessage());
            redirect($this->page);
        }

        try {
            // Tambah baru -> create(); selain itu -> update().
            if ($id === '') { $new = $this->model()->create($in); flash('ok', ucfirst($this->noun) . " $new ditambahkan."); }
            else            { $this->model()->update($id, $in);   flash('ok', ucfirst($this->noun) . " $id diperbarui."); }

            // Berkas lama yang sudah diganti dihapus agar folder tidak menumpuk.
            foreach ($this->fileFields() as $f) {
                if (isset($baru[$f['name']])) $this->hapusBerkas($f['dir'], $lama[$f['name']] ?? null);
            }
        } catch (PDOException $e) {
            // Error database (mis. nilai duplikat) ditangkap dan ditampilkan sebagai pesan ramah.
            flash('error', $this->dbMessage($e));
            // Simpan ke database gagal -> berkas yang baru diunggah ikut dibuang.
            foreach ($this->fileFields() as $f) {
                if (isset($baru[$f['name']])) $this->hapusBerkas($f['dir'], $baru[$f['name']]);
            }
        }
        redirect($this->page);
    }

    // Hapus data lewat POST. Jika masih dipakai tabel lain, database menolak dan pesannya ditampilkan.
    public function delete(): void
    {
        $this->requirePost();
        $id = (string)($_POST['id'] ?? '');
        $lama = $this->model()->find($id) ?? [];
        try {
            $this->model()->delete($id);
            flash('ok', ucfirst($this->noun) . " $id dihapus.");
            // Data sudah terhapus -> berkas terkait (mis. gambar menu) ikut dibersihkan.
            foreach ($this->fileFields() as $f) $this->hapusBerkas($f['dir'], $lama[$f['name']] ?? null);
        }
        catch (PDOException $e) { flash('error', $this->dbMessage($e)); }
        redirect($this->page);
    }

    // ---------- Unggah berkas (field bertipe 'file') ----------

    /** Field form bertipe 'file'. Setiap field wajib punya 'dir' (subfolder di public/uploads/). */
    protected function fileFields(): array
    {
        return array_values(array_filter($this->fields(), fn($f) => $f['type'] === 'file'));
    }

    /**
     * Memeriksa dan menyimpan gambar kiriman form. Mengembalikan nama berkas baru,
     * atau null jika pengguna tidak memilih berkas (berarti gambar lama dibiarkan).
     * @throws RuntimeException berisi pesan yang siap ditampilkan ke pengguna
     */
    private function simpanBerkas(string $field, string $dir): ?string
    {
        $f = $_FILES[$field] ?? null;
        if (!$f || $f['error'] === UPLOAD_ERR_NO_FILE) return null;

        if ($f['error'] === UPLOAD_ERR_INI_SIZE || $f['error'] === UPLOAD_ERR_FORM_SIZE || $f['size'] > 2 * 1024 * 1024) {
            throw new RuntimeException('Ukuran gambar terlalu besar (maksimal 2 MB).');
        }
        if ($f['error'] !== UPLOAD_ERR_OK) throw new RuntimeException('Gambar gagal diunggah. Coba lagi.');

        // Jenis berkas dibaca dari ISI berkas (bukan dari nama/ekstensi yang bisa dipalsukan).
        $info = @getimagesize($f['tmp_name']);
        $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$info['mime'] ?? ''] ?? null;
        if (!$ext) throw new RuntimeException('Format gambar harus JPG, PNG, atau WebP.');

        $folder = dirname(__DIR__) . '/public/uploads/' . $dir;
        if (!is_dir($folder) && !mkdir($folder, 0775, true)) {
            throw new RuntimeException('Folder public/uploads/' . $dir . ' tidak bisa dibuat. Buat manual atau cek izin folder.');
        }

        // Nama acak buatan sistem: tidak bisa bentrok dan tidak memakai nama dari pengguna.
        $nama = $dir . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
        if (!move_uploaded_file($f['tmp_name'], "$folder/$nama")) {
            throw new RuntimeException('Gambar gagal disimpan. Cek izin tulis folder public/uploads/' . $dir . '.');
        }
        return $nama;
    }

    /** Hapus berkas di public/uploads/<dir>/. Nama dicek dulu agar tidak bisa keluar dari folder. */
    private function hapusBerkas(string $dir, ?string $nama): void
    {
        if ($nama && preg_match('/^[\w.-]+$/', $nama)) {
            @unlink(dirname(__DIR__) . '/public/uploads/' . $dir . '/' . $nama);
        }
    }
}
