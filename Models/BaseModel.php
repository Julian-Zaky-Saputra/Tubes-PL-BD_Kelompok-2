<?php
declare(strict_types=1);

/**
 * Kelas induk semua model. Berisi CRUD generik berbasis PDO prepared statement,
 * sehingga tiap model turunan cukup mendefinisikan tabel, primary key, prefix ID, dan kolom.
 */
abstract class BaseModel
{
    protected PDO $db;
    protected string $table;
    protected string $pk;
    protected string $prefix;      // contoh: 'M' -> M001
    protected array  $columns = []; // kolom selain PK yang boleh diisi

    public function __construct()
    {
        $this->db = Database::conn();
    }

    public function all(string $order = ''): array
    {
        $order = $order ?: $this->pk;
        return $this->db->query("SELECT * FROM {$this->table} ORDER BY $order")->fetchAll();
    }

    public function find(string $id): ?array
    {
        $st = $this->db->prepare("SELECT * FROM {$this->table} WHERE {$this->pk} = ?");
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    /** Membuat ID berikutnya, mis. M034 -> M035. */
    public function nextId(): string
    {
        $len = strlen($this->prefix);
        $st = $this->db->query("SELECT MAX(CAST(SUBSTRING({$this->pk}, " . ($len + 1) . ") AS UNSIGNED)) FROM {$this->table}");
        $n = (int)$st->fetchColumn() + 1;
        return $this->prefix . str_pad((string)$n, 3, '0', STR_PAD_LEFT);
    }

    public function create(array $data): string
    {
        $id = $this->nextId();
        $cols = array_merge([$this->pk], $this->columns);
        $vals = [$id];
        foreach ($this->columns as $c) { $vals[] = $this->nullable($data[$c] ?? null); }
        $sql = sprintf('INSERT INTO %s (%s) VALUES (%s)', $this->table, implode(',', $cols), implode(',', array_fill(0, count($cols), '?')));
        $this->db->prepare($sql)->execute($vals);
        return $id;
    }

    public function update(string $id, array $data): void
    {
        $set = implode(',', array_map(fn($c) => "$c = ?", $this->columns));
        $vals = [];
        foreach ($this->columns as $c) { $vals[] = $this->nullable($data[$c] ?? null); }
        $vals[] = $id;
        $this->db->prepare("UPDATE {$this->table} SET $set WHERE {$this->pk} = ?")->execute($vals);
    }

    public function delete(string $id): void
    {
        $this->db->prepare("DELETE FROM {$this->table} WHERE {$this->pk} = ?")->execute([$id]);
    }

    public function count(): int
    {
        return (int)$this->db->query("SELECT COUNT(*) FROM {$this->table}")->fetchColumn();
    }

    private function nullable(mixed $v): mixed
    {
        return ($v === '' || $v === null) ? null : $v;
    }
}
