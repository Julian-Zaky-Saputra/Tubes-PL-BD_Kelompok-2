<?php
declare(strict_types=1);

function e(?string $v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function rupiah(float|int|string|null $n): string { return 'Rp ' . number_format((float)$n, 0, ',', '.'); }
function url(string $page, array $q = []): string
{
    return 'index.php?' . http_build_query(['page' => $page] + $q);
}
function flash(?string $type = null, ?string $msg = null): ?array
{
    if ($type !== null) { $_SESSION['flash'] = ['type' => $type, 'msg' => $msg]; return null; }
    $f = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $f;
}
function redirect(string $page, array $q = []): never { header('Location: ' . url($page, $q)); exit; }
function tgl(?string $d): string
{
    if (!$d) return '-';
    static $bln = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $t = strtotime($d);
    return date('j', $t) . ' ' . $bln[(int)date('n', $t)] . ' ' . date('Y', $t);
}
