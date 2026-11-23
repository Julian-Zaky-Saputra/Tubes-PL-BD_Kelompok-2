<?php
declare(strict_types=1);

/**
 * Controller CRUD generik. Turunannya hanya perlu mendefinisikan model, field form,
 * dan kolom tabel -- tampilan tabel + modal tambah/ubah dibuat otomatis oleh Views/crud/index.php.
 */
abstract class CrudController extends BaseController
{
    protected string $page;      // nama halaman di URL
    protected string $judul;     // judul halaman
    protected string $noun;      // 'menu', 'pegawai', ...
    protected string $pk;

    abstract protected function model(): BaseModel;
    /** @return array<int, array{name:string,label:string,type:string,options?:array,required?:bool}> */
    abstract protected function fields(): array;
    /** @return array<int, array{key:string,label:string,format?:string}> */
    abstract protected function columns(): array;
    protected function rows(): array { return $this->model()->all(); }
    protected function extra(): array { return []; }
    protected function validate(array $in): ?string { return null; }

    public function index(): void
    {
        $this->render('crud/index', [
            'page' => $this->page, 'judul' => $this->judul, 'noun' => $this->noun, 'pk' => $this->pk,
            'fields' => $this->fields(), 'columns' => $this->columns(),
            'rows' => $this->rows(), 'extra' => $this->extra(),
        ], $this->judul);
    }

    public function save(): void
    {
        $this->requirePost();
        $id = trim((string)($_POST['__id'] ?? ''));
        $in = [];
        foreach ($this->fields() as $f) {
            $in[$f['name']] = trim((string)($_POST[$f['name']] ?? ''));
            if (!empty($f['required']) && $in[$f['name']] === '') {
                flash('error', $f['label'] . ' wajib diisi.');
                redirect($this->page);
            }
        }
        if ($err = $this->validate($in)) { flash('error', $err); redirect($this->page); }

        try {
            if ($id === '') { $new = $this->model()->create($in); flash('ok', ucfirst($this->noun) . " $new ditambahkan."); }
            else            { $this->model()->update($id, $in);   flash('ok', ucfirst($this->noun) . " $id diperbarui."); }
        } catch (PDOException $e) {
            flash('error', $this->dbMessage($e));
        }
        redirect($this->page);
    }

    public function delete(): void
    {
        $this->requirePost();
        $id = (string)($_POST['id'] ?? '');
        try { $this->model()->delete($id); flash('ok', ucfirst($this->noun) . " $id dihapus."); }
        catch (PDOException $e) { flash('error', $this->dbMessage($e)); }
        redirect($this->page);
    }
}
