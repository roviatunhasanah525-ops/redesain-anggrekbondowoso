<?php

require_once "config/database.php";

$tersedia = mysqli_query($conn, query_produk("WHERE p.status = 'tersedia'"));
$habis    = mysqli_query($conn, query_produk("WHERE p.status = 'tidak_tersedia'"));

$halaman = 'katalog';
$judul   = 'Katalog Produk';
require "includes/header.php";

function kartu($row, $habis = false)
{
    ?>
    <a href="detail.php?id=<?= $row['id']; ?>" class="kartu-produk <?= $habis ? 'habis' : ''; ?>">
        <div class="gambar">
            <?= tampil_cover($row['cover'], $row['nama']); ?>
            <span class="lihat">Lihat detail <b>&rsaquo;</b></span>
        </div>
        <div class="info">
            <span class="nama"><?= e($row['nama']); ?></span>
            <span class="status"><?= label_status($row['status']); ?></span>
        </div>
        <div class="harga"><?= rupiah($row['harga']); ?></div>
    </a>
    <?php
}
?>

<div class="page-bg">
<div class="container">

    <div class="page-title">
        <h1>Katalog Produk</h1>
        <span class="garis"></span>
    </div>

    <?php if (mysqli_num_rows($tersedia) > 0): ?>
        <div class="katalog-grid">
            <?php while ($row = mysqli_fetch_assoc($tersedia)) kartu($row); ?>
        </div>
    <?php else: ?>
        <p class="kosong">Belum ada produk yang tersedia.</p>
    <?php endif; ?>

    <?php if (mysqli_num_rows($habis) > 0): ?>
        <h2 class="judul-habis">Tidak Tersedia</h2>
        <div class="katalog-grid">
            <?php while ($row = mysqli_fetch_assoc($habis)) kartu($row, true); ?>
        </div>
    <?php endif; ?>

    <div style="height:60px"></div>

</div>
</div>

<?php require "includes/footer.php"; ?>
