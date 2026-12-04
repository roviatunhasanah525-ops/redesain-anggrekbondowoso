<?php

// Koneksi database (sesuaikan jika user/password MySQL kamu berbeda)
$host = "localhost";
$user = "root";
$pass = "";
$db   = "anggrek_bondowoso";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");

// Nomor WhatsApp & info kontak (ubah di sini, otomatis berubah di semua halaman)
define('WA_NUMBER', '6285233766957');
define('KONTAK_TELP', '085233766957');
define('KONTAK_EMAIL', 'anggrekbondowoso@gmail.com');
define('KONTAK_IG', '@anggrekbondowoso');
define('KONTAK_TIKTOK', '@anggrek_bondowoso');
define('KONTAK_ALAMAT', 'Jl. KH. Agus Salim Gg. I No. 03, Bondowoso, Jawa Timur');

require_once __DIR__ . "/functions.php";
