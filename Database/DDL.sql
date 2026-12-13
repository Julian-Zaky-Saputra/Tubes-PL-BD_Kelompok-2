CREATE DATABASE db_flavr_coffee;
USE db_flavr_coffee;

-- 1. Tabel Kategori
CREATE TABLE kategori (
    id_kategori VARCHAR(10) PRIMARY KEY,
    nama_kategori VARCHAR(50) NOT NULL UNIQUE
);

-- 2. Tabel Pegawai sekaligus akun login
-- Password disimpan dalam bentuk HASH.
CREATE TABLE pegawai (
    id_pegawai VARCHAR(10) PRIMARY KEY,
    nama_pegawai VARCHAR(100) NOT NULL,
    jabatan VARCHAR(20) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'karyawan',
    CHECK (jabatan IN ('Owner', 'Kasir', 'Barista', 'Kitchen', 'Runner')),
    CHECK (role IN ('owner', 'karyawan'))
);

-- 3. Tabel Menu
-- aktif: 1 = bisa dipesan, 0 = nonaktif.
-- gambar menyimpan nama/path file gambar menu.
CREATE TABLE menu (
    id_menu VARCHAR(10) PRIMARY KEY,
    nama_menu VARCHAR(100) NOT NULL,
    id_kategori VARCHAR(10) NOT NULL,
    harga DECIMAL(10,2) NOT NULL,
    aktif TINYINT(1) NOT NULL DEFAULT 1,
    gambar VARCHAR(255) NULL,
    FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori),
    CHECK (harga >= 0)
);

-- 4. Tabel Transaksi
-- Menyimpan informasi utama transaksi dan nomor struk.
CREATE TABLE transaksi (
    id_transaksi VARCHAR(10) PRIMARY KEY,
    no_struk VARCHAR(20) NOT NULL UNIQUE,
    waktu_transaksi DATETIME NOT NULL,
    tanggal_operasional DATE NOT NULL,
    no_antrian INT NOT NULL,
    tipe_pelanggan VARCHAR(20) NOT NULL DEFAULT 'Walk in customer',
    id_pegawai VARCHAR(10) NOT NULL,
    metode_pembayaran VARCHAR(20) NOT NULL DEFAULT 'QRIS Statis',
    total DECIMAL(10,2) NOT NULL DEFAULT 0,
    ppn DECIMAL(10,2) NOT NULL DEFAULT 0,
    bayar DECIMAL(10,2) NOT NULL,
    kembalian DECIMAL(10,2) NOT NULL DEFAULT 0,
    FOREIGN KEY (id_pegawai) REFERENCES pegawai(id_pegawai),
    UNIQUE (tanggal_operasional, no_antrian),
    CHECK (total >= 0),
    CHECK (bayar >= total),
    CHECK (tipe_pelanggan IN ('Walk in customer', 'Reserved customer'))
);

-- 5. Tabel Detail Transaksi
-- Menyimpan rincian menu yang dibeli dalam transaksi.
-- harga_satuan disimpan agar riwayat struk tidak berubah
-- ketika harga menu diperbarui.
CREATE TABLE detail_transaksi (
    id_detail VARCHAR(10) PRIMARY KEY,
    id_transaksi VARCHAR(10) NOT NULL,
    id_menu VARCHAR(10) NOT NULL,
    jumlah INT NOT NULL,
    harga_satuan DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (id_transaksi) REFERENCES transaksi(id_transaksi),
    FOREIGN KEY (id_menu) REFERENCES menu(id_menu),
    CHECK (jumlah > 0),
    CHECK (subtotal >= 0)
);

-- 6. Tabel Absensi
-- Satu pegawai hanya memiliki satu catatan absensi per tanggal.
-- jam_pulang boleh NULL jika pegawai belum melakukan absen pulang.
CREATE TABLE absensi (
    id_absensi VARCHAR(10) PRIMARY KEY,
    id_pegawai VARCHAR(10) NOT NULL,
    tanggal DATE NOT NULL,
    jam_masuk TIME NOT NULL,
    jam_pulang TIME NULL,
    FOREIGN KEY (id_pegawai) REFERENCES pegawai(id_pegawai),
    UNIQUE (id_pegawai, tanggal)
);
