<?php
declare(strict_types=1);

class Menu extends BaseModel
{
    protected string $table = 'menu';
    protected string $pk = 'id_menu';
    protected string $prefix = 'M';
    protected array $columns = ['nama_menu', 'id_kategori', 'harga'];

    /** Daftar menu + nama kategori (JOIN menu & kategori), opsional difilter kategori. */
    public function withKategori(?string $idKategori = null): array
    {
        $sql = "SELECT m.id_menu, m.nama_menu, m.id_kategori, k.nama_kategori, m.harga
                FROM menu m JOIN kategori k ON k.id_kategori = m.id_kategori";
        $args = [];
        if ($idKategori) { $sql .= ' WHERE m.id_kategori = ?'; $args[] = $idKategori; }
        $st = $this->db->prepare($sql . ' ORDER BY m.id_menu');
        $st->execute($args);
        return $st->fetchAll();
    }
}
