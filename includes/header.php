<?php
// Variabel: $halaman (beranda|katalog|perawatan|tentang|kontak), $judul
$halaman = $halaman ?? '';
$judul   = $judul ?? 'Anggrek Bondowoso';

function nav_aktif($nama, $halaman)
{
    return $nama === $halaman ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judul); ?> - Anggrek Bondowoso</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baskervville:ital,wght@0,400..700;1,400..700&family=Inria+Serif:wght@300;400;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="assets/style.css">
</head>

<body>

<header class="navbar">

    <a href="index.php" class="brand">
        <img src="assets/img/logo-baru.svg" alt="Anggrek Bondowoso">
    </a>

    <button class="nav-toggle" aria-label="Menu" onclick="document.querySelector('.nav-menu').classList.toggle('open')">&#9776;</button>

    <nav class="nav-menu">
        <a href="index.php" class="<?= nav_aktif('beranda', $halaman); ?>">Beranda</a>
        <a href="katalog.php" class="<?= nav_aktif('katalog', $halaman); ?>">Katalog</a>
        <a href="perawatan.php" class="<?= nav_aktif('perawatan', $halaman); ?>">Perawatan</a>
        <a href="tentang.php" class="<?= nav_aktif('tentang', $halaman); ?>">Tentang</a>
        <a href="kontak.php" class="btn-pill">Hubungi Kami</a>
    </nav>

</header>
