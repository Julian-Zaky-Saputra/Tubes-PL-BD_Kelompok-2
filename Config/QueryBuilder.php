<?php
declare(strict_types=1);

/**
 * Query Builder sederhana di atas PDO.
 * Semua nilai dikirim lewat parameter binding (tanda ?), nama kolom/tabel divalidasi.
 *
 * Contoh:
 *   (new QueryBuilder($pdo))->table('menu m')
 *       ->select('m.id_menu', 'm.nama_menu')
 *       ->join('kategori k', 'k.id_kategori', '=', 'm.id_kategori')
 *       ->where('m.id_kategori', 'K03')
 *       ->orderBy('m.nama_menu')
 *       ->get();
 */
final class QueryBuilder
{
    // Daftar operator yang diizinkan. Operator lain ditolak agar tidak ada SQL liar.
    private const OPS = ['=', '!=', '<>', '<', '<=', '>', '>=', 'LIKE'];

    private string $table = '';
    private array $columns = ['*'];
    private array $joins = [];
    private array $wheres = [];
    // Nilai-nilai yang akan dikirim ke tanda '?' pada query (urutannya sama dengan posisi '?').
    private array $bindings = [];
    private array $groups = [];
    private array $orders = [];
    private ?int $limit = null;

    public function __construct(private PDO $pdo) {}

    /** Mulai query baru. Boleh memakai alias: table('menu m'). */
    // Mulai query baru. Setiap method di builder mengembalikan $this, sehingga bisa dirangkai (method chaining):
    // $q->table('menu')->where(...)->orderBy(...)->get();
    public function table(string $table): static
    {
        if (!preg_match('/^[A-Za-z_]\w*( [A-Za-z_]\w*)?$/', $table)) {
            throw new InvalidArgumentException("Nama tabel tidak valid: $table");
        }
        $this->table = $table;
        $this->columns = ['*'];
        $this->joins = $this->wheres = $this->bindings = $this->groups = $this->orders = [];
        $this->limit = null;
        return $this;
    }

    /** Kolom atau ekspresi SQL yang ditulis developer (jangan diisi input pengguna). */
    public function select(string ...$cols): static
    {
        $this->columns = $cols ?: ['*'];
        return $this;
    }

    public function join(string $table, string $left, string $op, string $right, string $type = 'INNER'): static
    {
        $type = strtoupper($type) === 'LEFT' ? 'LEFT' : 'INNER';
        $this->joins[] = "$type JOIN {$this->ident($table, true)} ON {$this->ident($left)} " . $this->op($op) . " {$this->ident($right)}";
        return $this;
    }

    public function leftJoin(string $table, string $left, string $op, string $right): static
    {
        return $this->join($table, $left, $op, $right, 'LEFT');
    }

    /** where('kolom', nilai)  atau  where('kolom', '>=', nilai). Nilai null -> IS NULL. */
    // Menambah kondisi WHERE. Nilainya TIDAK digabung ke string SQL; disimpan di $bindings dan dikirim terpisah (prepared statement).
    public function where(string $col, mixed $opOrValue, mixed $value = null): static
    {
        if (func_num_args() === 2) { $op = '='; $value = $opOrValue; }
        else { $op = $this->op((string)$opOrValue); }

        if ($value === null) {
            $this->wheres[] = $this->ident($col) . ($op === '!=' || $op === '<>' ? ' IS NOT NULL' : ' IS NULL');
        } else {
            $this->wheres[] = $this->ident($col) . " $op ?";
            $this->bindings[] = $value;
        }
        return $this;
    }

    public function whereNull(string $col): static
    {
        $this->wheres[] = $this->ident($col) . ' IS NULL';
        return $this;
    }

    /** Cari kata di salah satu kolom: (a LIKE ? OR b LIKE ?). */
    public function whereLike(array|string $cols, string $term): static
    {
        $parts = [];
        foreach ((array)$cols as $c) {
            $parts[] = $this->ident($c) . ' LIKE ?';
            $this->bindings[] = '%' . $term . '%';
        }
        $this->wheres[] = '(' . implode(' OR ', $parts) . ')';
        return $this;
    }

    public function groupBy(string ...$cols): static
    {
        foreach ($cols as $c) { $this->groups[] = $this->ident($c); }
        return $this;
    }

    public function orderBy(string $col, string $dir = 'ASC'): static
    {
        $this->orders[] = $this->ident($col) . (strtoupper($dir) === 'DESC' ? ' DESC' : ' ASC');
        return $this;
    }

    public function limit(int $n): static
    {
        $this->limit = max(1, $n);
        return $this;
    }

    // ---------- membaca ----------

    // Menjalankan SELECT. Hasil: array berisi banyak baris.
    public function get(): array
    {
        $st = $this->pdo->prepare($this->selectSql());
        $st->execute($this->bindings);
        return $st->fetchAll();
    }

    // Menjalankan SELECT dan mengambil SATU baris pertama (atau null jika kosong).
    public function first(): ?array
    {
        $this->limit ??= 1;
        return $this->get()[0] ?? null;
    }

    public function count(): int
    {
        $this->columns = ['COUNT(*) AS n'];
        $this->orders = [];
        return (int)($this->first()['n'] ?? 0);
    }

    // ---------- menulis ----------

    /** @return bool true jika berhasil */
    public function insert(array $data): bool
    {
        $cols = array_map(fn($c) => $this->ident($c), array_keys($data));
        $sql = 'INSERT INTO ' . $this->table . ' (' . implode(', ', $cols) . ') VALUES ('
             . implode(', ', array_fill(0, count($data), '?')) . ')';
        return $this->pdo->prepare($sql)->execute(array_values($data));
    }

    /** @return int jumlah baris yang berubah. Wajib ada where() agar tidak mengubah seluruh tabel. */
    // Wajib ada where() -- supaya tidak sengaja mengubah seluruh isi tabel.
    public function update(array $data): int
    {
        $this->needWhere();
        $set = implode(', ', array_map(fn($c) => $this->ident($c) . ' = ?', array_keys($data)));
        $st = $this->pdo->prepare("UPDATE {$this->table} SET $set" . $this->whereSql());
        $st->execute([...array_values($data), ...$this->bindings]);
        return $st->rowCount();
    }

    public function delete(): int
    {
        $this->needWhere();
        $st = $this->pdo->prepare("DELETE FROM {$this->table}" . $this->whereSql());
        $st->execute($this->bindings);
        return $st->rowCount();
    }

    // ---------- internal ----------

    private function selectSql(): string
    {
        $sql = 'SELECT ' . implode(', ', $this->columns) . ' FROM ' . $this->table;
        if ($this->joins)  $sql .= ' ' . implode(' ', $this->joins);
        $sql .= $this->whereSql();
        if ($this->groups) $sql .= ' GROUP BY ' . implode(', ', $this->groups);
        if ($this->orders) $sql .= ' ORDER BY ' . implode(', ', $this->orders);
        if ($this->limit !== null) $sql .= ' LIMIT ' . $this->limit;
        return $sql;
    }

    private function whereSql(): string
    {
        return $this->wheres ? ' WHERE ' . implode(' AND ', $this->wheres) : '';
    }

    private function needWhere(): void
    {
        if (!$this->wheres) throw new LogicException('update()/delete() wajib memakai where().');
    }

    // Validasi nama kolom/tabel dengan pola regex. Nama tidak bisa dikirim lewat '?', jadi dicek ketat agar tidak disusupi.
    private function ident(string $name, bool $allowAlias = false): string
    {
        $re = $allowAlias ? '/^[A-Za-z_]\w*(\.\w+)?( [A-Za-z_]\w*)?$/' : '/^[A-Za-z_]\w*(\.\w+)?$/';
        if (!preg_match($re, $name)) throw new InvalidArgumentException("Nama kolom/tabel tidak valid: $name");
        return $name;
    }

    private function op(string $op): string
    {
        $op = strtoupper($op);
        if (!in_array($op, self::OPS, true)) throw new InvalidArgumentException("Operator tidak valid: $op");
        return $op;
    }
}
