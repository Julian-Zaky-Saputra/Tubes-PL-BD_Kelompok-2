<?php
declare(strict_types=1);

class Kategori extends BaseModel
{
    protected string $table = 'kategori';
    protected string $pk = 'id_kategori';
    protected string $prefix = 'K';
    protected array $columns = ['nama_kategori'];

    /** Kategori beserta jumlah menunya. */
    // LEFT JOIN: kategori yang belum punya menu tetap tampil (jumlahnya 0). Kalau memakai JOIN biasa, kategori kosong akan hilang.
    public function withMenuCount(): array
    {
        return $this->db->query(
            "SELECT k.*, COUNT(m.id_menu) AS jumlah_menu
             FROM kategori k LEFT JOIN menu m ON m.id_kategori = k.id_kategori
             GROUP BY k.id_kategori, k.nama_kategori ORDER BY k.id_kategori"
        )->fetchAll();
    }
}
