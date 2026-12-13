-- Untuk database db_flavr_coffee yang SUDAH diimpor sebelumnya (tanpa login).
-- Jalankan sekali. Database baru cukup impor DDL.sql + DML.sql terbaru.
USE db_flavr_coffee;

ALTER TABLE pegawai
    ADD COLUMN username VARCHAR(50) NULL AFTER jabatan,
    ADD COLUMN password VARCHAR(255) NULL AFTER username,
    ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'karyawan' AFTER password;


ALTER TABLE pegawai DROP CHECK pegawai_chk_1;
ALTER TABLE pegawai ADD CONSTRAINT chk_jabatan CHECK (jabatan IN ('Owner','Kasir','Barista','Kitchen','Runner'));
ALTER TABLE pegawai ADD CONSTRAINT chk_role CHECK (role IN ('owner','karyawan'));

UPDATE pegawai SET username='kasir',   password='flavr123',   role='karyawan' WHERE id_pegawai='P001';
UPDATE pegawai SET username='barista', password='flavr123', role='karyawan' WHERE id_pegawai='P002';
UPDATE pegawai SET username='kitchen', password='flavr123', role='karyawan' WHERE id_pegawai='P003';
UPDATE pegawai SET username='runner',  password='flavr123',  role='karyawan' WHERE id_pegawai='P004';
INSERT INTO pegawai (id_pegawai, nama_pegawai, jabatan, username, password, role)
VALUES ('P005', 'Pemilik', 'Owner', 'owner', 'owner123', 'owner');

ALTER TABLE pegawai MODIFY username VARCHAR(50) NOT NULL, MODIFY password VARCHAR(255) NOT NULL;
ALTER TABLE pegawai ADD UNIQUE (username);

-- Status menu (aktif/nonaktif) untuk kasir.
ALTER TABLE menu ADD COLUMN aktif TINYINT(1) NOT NULL DEFAULT 1 AFTER harga;

UPDATE pegawai
SET password = CASE
    WHEN username = 'owner' THEN 'owner123'
    ELSE 'flavr123'
END;