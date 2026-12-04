<?php
$menu = $menu ?? '';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judul ?? 'Admin'); ?> - Admin Anggrek Bondowoso</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baskervville:ital,wght@0,400..700;1,400..700&family=Inria+Serif:wght@300;400;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="../assets/style.css">
</head>

<body class="admin-body">

<header class="admin-nav">

    <a href="dashboard.php" class="brand">
        <img src="../assets/img/logo-baru.svg" alt="Anggrek Bondowoso">
    </a>

    <nav class="admin-menu">
        <a href="dashboard.php" class="<?= $menu === 'dashboard' ? 'active' : ''; ?>">Dashboard</a>
        <a href="produk.php" class="<?= $menu === 'produk' ? 'active' : ''; ?>">Produk</a>
        <a href="../index.php" target="_blank">Lihat Website</a>
        <a href="logout.php" class="btn-logout" onclick="return confirm('Yakin ingin logout?');">Logout</a>
    </nav>

</header>
