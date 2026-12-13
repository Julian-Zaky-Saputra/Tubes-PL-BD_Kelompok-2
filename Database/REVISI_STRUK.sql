-- REVISI STRUK + GAMBAR MENU
-- Untuk database db_flavr_coffee yang SUDAH ada. Jalankan SEKALI (butuh MySQL 8.0+).
-- Kalau database baru, cukup impor DDL.sql lalu DML.sql terbaru.
USE db_flavr_coffee;

-- 1) Gambar menu (nama file di folder public/uploads/menu/)
ALTER TABLE menu ADD COLUMN gambar VARCHAR(255) NULL AFTER aktif;

-- 2) Nomor pemesanan, hari operasional, dan jenis pelanggan pada transaksi
ALTER TABLE transaksi
    ADD COLUMN tanggal_operasional DATE NULL AFTER waktu_transaksi,
    ADD COLUMN no_antrian INT NULL AFTER tanggal_operasional,
    ADD COLUMN tipe_pelanggan VARCHAR(20) NOT NULL DEFAULT 'Walk in customer' AFTER no_antrian;

-- 3) Isi data lama. Hari operasional berganti jam 05.00 (toko buka 10.00-01.00),
--    jadi transaksi jam 00.30 tetap dihitung hari sebelumnya.
UPDATE transaksi SET tanggal_operasional = DATE(DATE_SUB(waktu_transaksi, INTERVAL 5 HOUR));

UPDATE transaksi t
JOIN (
    SELECT id_transaksi,
           ROW_NUMBER() OVER (PARTITION BY tanggal_operasional ORDER BY waktu_transaksi, id_transaksi) AS rn
    FROM transaksi
) x ON x.id_transaksi = t.id_transaksi
SET t.no_antrian = x.rn;

-- 4) Setelah terisi semua, kolom diwajibkan + dijaga unik
ALTER TABLE transaksi
    MODIFY tanggal_operasional DATE NOT NULL,
    MODIFY no_antrian INT NOT NULL,
    ADD UNIQUE KEY uq_antrian_harian (tanggal_operasional, no_antrian),
    ADD CONSTRAINT chk_tipe_pelanggan CHECK (tipe_pelanggan IN ('Walk in customer', 'Reserved customer'));
