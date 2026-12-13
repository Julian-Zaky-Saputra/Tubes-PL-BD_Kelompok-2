# Flavr Coffee — Sistem Manajemen (Tubes PL & Basdat, Kelompok 2)

PHP 8.1+ OOP (MVC) + MySQL/PDO. Pengguna: **owner** (semua fitur) dan **karyawan** (kasir + absensi).

Baru membaca kode ini? Mulai dari **[PENJELASAN.md](PENJELASAN.md)** (peta MVC, konsep, dan alur).

## Menjalankan
1. Database baru: impor `Database/DDL.sql` lalu `Database/DML.sql`.
   Database lama: jalankan `Database/REVISI.sql` (login) lalu `Database/REVISI_STRUK.sql` (struk + gambar menu), masing-masing sekali.
2. Sesuaikan koneksi di `Config/Database.php`.
3. `php -S localhost:8000 -t public` → buka http://localhost:8000

## Akun awal (ganti segera lewat menu Pegawai)
| Username | Password | Role |
|---|---|---|
| owner | owner123 | owner |
| kasir / barista / kitchen / runner | flavr123 | karyawan |

Hash password baru: `php Database/buat_hash.php passwordbaru`.

## Hak akses
| Halaman | Owner | Karyawan |
|---|---|---|
| Kasir, Absensi saya | ✔ | ✔ |
| Ringkasan, Transaksi, Menu, Kategori, Pegawai, Data absensi | ✔ | ✘ |

Dicek di `public/index.php` (tabel `$routes`) sebelum controller dijalankan, bukan hanya menyembunyikan menu.

## Struktur
| Folder | Isi |
|---|---|
| `Config/` | `Database` (PDO), `QueryBuilder`, `Auth` (login/session/role), `helpers`, `toko.php` (data struk) |
| `Models/` | `BaseModel` (CRUD via QueryBuilder), `Pegawai`, `Menu`, `Absensi`, `Transaksi`, `Kategori`, `Laporan` (ringkasan dashboard) |
| `Controllers/` | `LoginController`, `CashierController`, `AttendanceController`, + controller CRUD/dashboard/laporan |
| `Views/` | `layout/` (main = sidebar owner, staff = bar atas kasir/absensi, bare = login), `kasir/`, `absensi.php`, dll. |
| `public/` | `index.php` (router + guard), `assets/` (style.css, app.js, kasir.js, logo) |

## Query Builder
`Config/QueryBuilder.php`: `table, select, join, leftJoin, where, whereNull, whereLike, groupBy, orderBy, limit, get, first, count, insert, update, delete`.
Nilai selalu lewat parameter binding; nama kolom divalidasi; `update/delete` wajib memakai `where`.
Dipakai di `BaseModel`, `Pegawai`, `Menu`, `Absensi`, `Transaksi`. Query rekap di `Laporan` tetap SQL biasa (GROUP BY/LEFT JOIN kompleks).

## Perubahan database
- `pegawai`: + `username` (unik), `password` (hash), `role`; jabatan boleh `Owner`.
- `menu`: + `aktif` (menu nonaktif tidak bisa dipesan) dan `gambar`.
- `transaksi`: + `tanggal_operasional`, `no_antrian` (unik per hari), `tipe_pelanggan`.
- Kolom `ppn` dipindah dari `AFTER total` (sintaks tidak valid di CREATE TABLE).
