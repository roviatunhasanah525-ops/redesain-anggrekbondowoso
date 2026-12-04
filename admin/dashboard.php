<?php

require_once "auth.php";

$total    = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM produk"))[0];
$tersedia = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM produk WHERE status = 'tersedia'"))[0];
$habis    = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM produk WHERE status = 'tidak_tersedia'"))[0];

$menu  = 'dashboard';
$judul = 'Dashboard';
require "header.php";

$ikon_kotak = '<svg viewBox="0 0 48 48" fill="#fff"><path d="M24 4 6 12v24l18 8 18-8V12L24 4zm0 4.400 12.500 5.600L24 19.600 11.500 14 24 8.400zM10 17l13 5.800V40L10 34.200V17zm28 0v17.200L25 40V22.800L38 17z"/></svg>';
?>

<div class="admin-container">

    <h1>Dashboard Admin</h1>
    <p class="sapaan">Selamat Datang Kembali, <b><?= e($_SESSION['admin_nama']); ?>!</b></p>

    <div class="stat-grid">

        <div class="stat-card">
            <div class="stat-ikon"><?= $ikon_kotak; ?></div>
            <div class="stat-angka"><div class="n"><?= $total; ?></div><div class="l">Total Produk</div></div>
        </div>

        <div class="stat-card">
            <div class="stat-ikon"><?= $ikon_kotak; ?></div>
            <div class="stat-angka"><div class="n"><?= $tersedia; ?></div><div class="l">Produk<br>Tersedia</div></div>
        </div>

        <div class="stat-card">
            <div class="stat-ikon"><?= $ikon_kotak; ?></div>
            <div class="stat-angka"><div class="n"><?= $habis; ?></div><div class="l">Produk Tidak<br>Tersedia</div></div>
        </div>

    </div>

    <div class="box-putih manajemen">
        <h2>Manajemen Produk</h2>
        <p>Kelola Katalog Produk, Tambah Item Baru, Serta Perbarui Harga Dan Stok Produk</p>
        <a href="produk.php" class="btn-lebar">Kelola Produk</a>
    </div>

</div>

</body>
</html>
