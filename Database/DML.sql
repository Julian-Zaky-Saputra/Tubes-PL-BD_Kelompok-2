USE db_flavr_coffee;

-- DML = Data Manipulation Language: mengisi data contoh. Jalankan SETELAH DDL.sql.
INSERT INTO kategori (id_kategori, nama_kategori) VALUES
    ('K01', 'Non Coffee'),
    ('K02', 'Top Tier Fla'),
    ('K03', 'Coffee'),
    ('K04', 'Snack'),
    ('K05', 'Rice Bowl'),
    ('K06', 'Noodle Dish'),
    ('K07', 'Special Fla'),
    ('K08', 'Additional');

INSERT INTO menu (id_menu, nama_menu, id_kategori, harga) VALUES
    ('M001', 'Iced Chocolate', 'K01', 15000),
    ('M002', 'Iced Matcha', 'K01', 15000),
    ('M003', 'Lime Squash', 'K01', 15000),
    ('M004', 'Iced Tea', 'K01', 7000),
    ('M005', 'Butterscotch Luxe Crema', 'K02', 18000),
    ('M006', 'Chocolate Dubai', 'K02', 18000),
    ('M007', 'Aren Pandan Latte', 'K02', 15000),
    ('M008', 'Regal Aren Latte', 'K02', 15000),
    ('M009', 'Espresso', 'K03', 6000),
    ('M010', 'Americano Arabica', 'K03', 15000),
    ('M011', 'Americano Robusta', 'K03', 10000),
    ('M012', 'Spanish Latte', 'K03', 18000),
    ('M013', 'Quaker Latte', 'K03', 15000),
    ('M014', 'Coconut Latte', 'K03', 15000),
    ('M015', 'Banana Latte', 'K03', 15000),
    ('M016', 'Aren Latte', 'K03', 15000),
    ('M017', 'Flavr Nugbites', 'K04', 10000),
    ('M018', 'Potato Bites', 'K04', 10000),
    ('M019', 'Siomay', 'K04', 15000),
    ('M020', 'Sauziz', 'K04', 10000),
    ('M021', 'Mix Platter', 'K04', 25000),
    ('M022', 'Kongs Bites', 'K04', 10000),
    ('M023', 'Rice Bowl Sambal Ayam', 'K05', 17500),
    ('M024', 'Rice Bowl Sambal Paru', 'K05', 17500),
    ('M025', 'Rice Bowl Sambal Telur', 'K05', 15000),
    ('M026', 'Rice Bowl Sambal Sosis', 'K05', 17500),
    ('M027', 'Mie Goreng Telur', 'K06', 12000),
    ('M028', 'Mie Goreng Ori', 'K06', 10000),
    ('M029', 'Mie Kuah Telur', 'K06', 12000),
    ('M030', 'Mie Kuah Ori', 'K06', 10000),
    ('M031', 'Croffle Fla', 'K07', 15000),
    ('M032', 'Telur', 'K08', 5000),
    ('M033', 'Nasi', 'K08', 7000),
    ('M034', 'Sambal', 'K08', 3000);

-- Password awal: owner = owner123, karyawan = flavr123 (SEGERA ganti lewat menu Pegawai).
INSERT INTO pegawai (id_pegawai, nama_pegawai, jabatan, username, password, role) VALUES
    ('P001', 'M.', 'Kasir', 'kasir', 'flavr123', 'karyawan'),
    ('P002', 'B.', 'Barista', 'barista', 'flavr123', 'karyawan'),
    ('P003', 'K.', 'Kitchen', 'kitchen', 'flavr123', 'karyawan'),
    ('P004', 'R.', 'Runner', 'runner', 'flavr123', 'karyawan'),
    ('P005', 'Pemilik', 'Owner', 'owner', 'owner123', 'owner');

-- tanggal_operasional = tanggal 'hari buka' toko (pergantian hari jam 05.00, karena toko buka 10.00-01.00).
-- no_antrian = nomor pemesanan, mulai 1 lagi setiap hari operasional.
INSERT INTO transaksi (id_transaksi, no_struk, waktu_transaksi, tanggal_operasional, no_antrian, id_pegawai, metode_pembayaran, total, bayar, kembalian) VALUES
    ('T001', '0000126102770079', '2026-10-27 20:21:00', '2026-10-27', 3, 'P001', 'QRIS Statis', 17500, 17500, 0),
    ('T002', '0000126102770080', '2026-10-27 20:28:00', '2026-10-27', 4, 'P001', 'QRIS Statis', 12000, 12000, 0),
    ('T003', '0000126102770081', '2026-10-27 20:29:00', '2026-10-27', 5, 'P001', 'QRIS Statis', 15000, 15000, 0),
    ('T004', 'SIM-001', '2026-10-25 14:10:00', '2026-10-25', 1, 'P001', 'QRIS Statis', 40000, 40000, 0),
    ('T005', 'SIM-002', '2026-10-25 16:45:00', '2026-10-25', 2, 'P001', 'QRIS Statis', 43000, 43000, 0),
    ('T006', 'SIM-003', '2026-10-26 13:05:00', '2026-10-26', 1, 'P001', 'QRIS Statis', 49000, 49000, 0),
    ('T007', 'SIM-004', '2026-10-26 19:30:00', '2026-10-26', 2, 'P001', 'QRIS Statis', 42000, 42000, 0),
    ('T008', 'SIM-005', '2026-10-26 20:15:00', '2026-10-26', 3, 'P001', 'QRIS Statis', 30000, 30000, 0),
    ('T009', 'SIM-006', '2026-10-27 15:20:00', '2026-10-27', 1, 'P001', 'QRIS Statis', 40000, 40000, 0),
    ('T010', 'SIM-007', '2026-10-27 18:40:00', '2026-10-27', 2, 'P001', 'QRIS Statis', 31500, 31500, 0);

INSERT INTO detail_transaksi (id_detail, id_transaksi, id_menu, jumlah, harga_satuan, subtotal) VALUES
    ('D001', 'T001', 'M024', 1, 17500, 17500),
    ('D002', 'T002', 'M027', 1, 12000, 12000),
    ('D003', 'T003', 'M016', 1, 15000, 15000),
    ('D004', 'T004', 'M010', 2, 15000, 30000),
    ('D005', 'T004', 'M017', 1, 10000, 10000),
    ('D006', 'T005', 'M012', 1, 18000, 18000),
    ('D007', 'T005', 'M021', 1, 25000, 25000),
    ('D008', 'T006', 'M023', 2, 17500, 35000),
    ('D009', 'T006', 'M004', 2, 7000, 14000),
    ('D010', 'T007', 'M016', 1, 15000, 15000),
    ('D011', 'T007', 'M029', 1, 12000, 12000),
    ('D012', 'T007', 'M031', 1, 15000, 15000),
    ('D013', 'T008', 'M014', 1, 15000, 15000),
    ('D014', 'T008', 'M019', 1, 15000, 15000),
    ('D015', 'T009', 'M016', 2, 15000, 30000),
    ('D016', 'T009', 'M018', 1, 10000, 10000),
    ('D017', 'T010', 'M024', 1, 17500, 17500),
    ('D018', 'T010', 'M033', 1, 7000, 7000),
    ('D019', 'T010', 'M004', 1, 7000, 7000);

INSERT INTO absensi (id_absensi, id_pegawai, tanggal, jam_masuk, jam_pulang) VALUES
    ('A001', 'P001', '2026-10-25', '13:00:00', '21:00:00'),
    ('A002', 'P001', '2026-10-26', '13:00:00', '21:00:00'),
    ('A003', 'P001', '2026-10-27', '13:00:00', NULL),
    ('A004', 'P002', '2026-10-25', '13:00:00', '21:00:00'),
    ('A005', 'P002', '2026-10-26', '13:00:00', '21:00:00'),
    ('A006', 'P003', '2026-10-25', '13:00:00', '21:00:00'),
    ('A007', 'P003', '2026-10-26', '13:00:00', '21:00:00'),
    ('A008', 'P003', '2026-10-27', '13:00:00', '21:00:00'),
    ('A009', 'P004', '2026-10-26', '13:00:00', '21:00:00'),
    ('A010', 'P004', '2026-10-27', '13:00:00', '21:00:00'),
    ('A011', 'P002', '2026-10-27', '13:00:00', NULL);