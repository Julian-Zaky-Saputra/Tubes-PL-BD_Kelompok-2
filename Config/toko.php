<?php
declare(strict_types=1);

/*
 * DATA TOKO untuk struk. Ubah di sini kalau nomor, alamat, atau WiFi berganti;
 * tidak perlu mengutak-atik file lain.
 * Dibaca lewat fungsi toko() di Config/helpers.php.
 */
return [
    'nama'    => 'FlaVR COFFEE',
    'telepon' => '081349116451',   // nomor toko, tampil di bawah nama tempat
    'alamat'  => 'Jalan Sungai Wain KM 15, Kelurahan Karang Joang, Kecamatan Balikpapan Utara',

    // Toko buka 10.00 - 01.00 WITA (lewat tengah malam). Nomor pemesanan kembali ke 1
    // pada 'batas_hari'. Isi dengan jam di antara jam tutup dan jam buka (di sini 05.00),
    // sehingga transaksi pukul 00.30 masih dihitung sebagai hari sebelumnya.
    'batas_hari' => '05:00',

    // WiFi setiap lantai: tampil di bawah kembalian pada struk. 'user' = nama WiFi, 'password' = kata sandinya.
    'wifi' => [
        ['lantai' => 1, 'user' => 'Flavr day 1', 'password' => 'Flavrdaywithme'],
        ['lantai' => 2, 'user' => 'FLAVR LT 2',  'password' => 'Lt.2Flavr'],
        ['lantai' => 3, 'user' => 'FLAVRLT3',    'password' => 'Lt3Flavor'],
    ],

    'ucapan' => 'Terima kasih sudah membeli di Flavr Coffee!',
];
