CREATE DATABASE db_flavr_coffee;
USE db_flavr_coffee;

CREATE TABLE kategori (
    id_kategori VARCHAR(10) PRIMARY KEY,
    nama_kategori VARCHAR(50) NOT NULL UNIQUE
);

CREATE TABLE pegawai (
    id_pegawai VARCHAR(10) PRIMARY KEY,
    nama_pegawai VARCHAR(100) NOT NULL,
    jabatan VARCHAR(20) NOT NULL,
    CHECK (jabatan IN ('Kasir', 'Barista', 'Kitchen', 'Runner'))
);

CREATE TABLE menu (
    id_menu VARCHAR(10) PRIMARY KEY,
    nama_menu VARCHAR(100) NOT NULL,
    id_kategori VARCHAR(10) NOT NULL,
    harga DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori),
    CHECK (harga >= 0)
);

CREATE TABLE transaksi (
    id_transaksi VARCHAR(10) PRIMARY KEY,
    no_struk VARCHAR(20) NOT NULL UNIQUE,
    waktu_transaksi DATETIME NOT NULL,
    id_pegawai VARCHAR(10) NOT NULL,
    metode_pembayaran VARCHAR(20) NOT NULL DEFAULT 'QRIS Statis',
    total DECIMAL(10,2) NOT NULL DEFAULT 0,
    bayar DECIMAL(10,2) NOT NULL,
    kembalian DECIMAL(10,2) NOT NULL DEFAULT 0,
    ppn DECIMAL(10,2) NOT NULL DEFAULT 0 AFTER total,
    FOREIGN KEY (id_pegawai) REFERENCES pegawai(id_pegawai),
    CHECK (total >= 0),
    CHECK (bayar >= total)
);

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

CREATE TABLE absensi (
    id_absensi VARCHAR(10) PRIMARY KEY,
    id_pegawai VARCHAR(10) NOT NULL,
    tanggal DATE NOT NULL,
    jam_masuk TIME NOT NULL,
    jam_pulang TIME NULL,
    FOREIGN KEY (id_pegawai) REFERENCES pegawai(id_pegawai),
    UNIQUE (id_pegawai, tanggal)
);
