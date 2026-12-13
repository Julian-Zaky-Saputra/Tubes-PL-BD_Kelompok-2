# Panduan membaca kode Flavr

Baca dari atas ke bawah. Setiap file PHP/JS/SQL juga punya komentar pembuka yang menjelaskan fungsinya.

## 1. Gambaran besar: MVC
| Bagian | Tugas | Folder |
|---|---|---|
| **Model** | Bicara dengan database (SELECT/INSERT/UPDATE/DELETE) | `Models/` |
| **View** | Tampilan HTML. Tidak boleh query database | `Views/` |
| **Controller** | Menerima permintaan, memvalidasi, memanggil Model, memilih View | `Controllers/` |

Satu permintaan, misalnya membuka `index.php?page=menu`:
```
Browser → public/index.php (router + cek login/role)
        → MenuController::index()
        → Menu (Model) mengambil data lewat QueryBuilder → database
        → Views/crud/index.php menampilkan tabel
        → HTML dikirim ke browser
```

## 2. Konsep yang dipakai (untuk bahan presentasi)
| Konsep | Di mana | Intinya |
|---|---|---|
| **Pewarisan (inheritance)** | `BaseModel` → `Menu`, `Pegawai`, ...; `CrudController` → `MenuController`, ... | Kode CRUD ditulis sekali di induk, turunan tinggal memakai |
| **Abstract class** | `BaseModel`, `BaseController`, `CrudController` | Kelas induk yang tidak dibuat langsung, hanya diwariskan |
| **Override** | `Pegawai::all()`, `PegawaiController::delete()` | Turunan menimpa method induk untuk perilaku khusus |
| **Singleton** | `Config/Database.php` | Satu koneksi database untuk seluruh aplikasi |
| **Method chaining** | `QueryBuilder` | `->table()->where()->get()` karena tiap method `return $this` |
| **Query Builder** | `Config/QueryBuilder.php` | Menyusun SQL lewat method PHP, nilai dikirim terpisah (parameter binding) |
| **PDO + prepared statement** | `QueryBuilder`, `Laporan` | Mencegah SQL injection |
| **Session** | `Config/Auth.php` | Menyimpan siapa yang login |
| **Password hash** | `Auth`, `Pegawai` | `password_hash()` menyimpan, `password_verify()` memeriksa |
| **RBAC (role)** | `public/index.php` (`$routes`) | Setiap halaman punya daftar role yang boleh masuk, dicek di server |
| **CSRF token** | `BaseController::requirePost()` | Form hanya sah bila membawa token dari session |
| **XSS** | fungsi `e()` | Semua data ke HTML di-escape |
| **Database transaction** | `Transaksi::createWithItems()` | Header + detail struk tersimpan semuanya atau tidak sama sekali |

## 3. Tiga alur penting
**Login:** form → `LoginController::login()` → `Auth::attempt()` cari username lalu `password_verify()` → isi `$_SESSION['user']` → owner ke dashboard, karyawan ke kasir. Gagal: form tampil lagi dengan username tetap terisi.

**Nomor pemesanan:** dibuat di `Transaksi::createWithItems()` -> `hariOperasional()` (helpers) menentukan hari buka toko, lalu `nomorAntrianBerikutnya()` mengambil nomor terbesar hari itu + 1 (dikunci `FOR UPDATE` agar dua kasir tidak bentrok).

**Kasir:** klik menu → keranjang (JavaScript, `kasir.js`) → *Konfirmasi pembayaran* mengirim `id_menu[]` + `jumlah[]` → `CashierController::checkout()` memeriksa token sekali pakai → `Transaksi::createWithItems()` membaca harga dari database, menghitung total, menyimpan dalam satu transaction → halaman struk.

**Absensi:** pegawai yang login menekan tombol → `AttendanceController` memanggil `Absensi::masuk()` (INSERT) atau `pulang()` (UPDATE baris yang sama). Tanggal dan jam dari server, ID dari session.

## 4. Mau mengubah sesuatu? Buka file ini
| Keperluan | File |
|---|---|
| Koneksi database / password MySQL | `Config/Database.php` |
| Menambah halaman baru + atur siapa boleh masuk | `public/index.php` (`$routes`) lalu buat controller + view |
| Menambah menu di sidebar | `Views/layout/main.php` (`$nav`) |
| Mengubah isi form / kolom tabel Menu, Pegawai, dst. | `fields()` dan `columns()` di controller terkait |
| Metode pembayaran | `CashierController::METODE` dan `Views/kasir/index.php` |
| Warna dan font | `:root` di `public/assets/style.css` |
| Aturan absen | `Models/Absensi.php` |
| Query dashboard | `Models/Laporan.php` |
| Nomor toko, alamat, WiFi struk, jam pergantian nomor pemesanan | `Config/toko.php` |
| Tampilan struk | `Views/transaksi/_struk.php` (+ bagian 'struk' di `style.css`) |
| Gambar menu (aturan unggah) | `CrudController::simpanBerkas()` |
