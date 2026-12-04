<?php

require_once "config/database.php";

$halaman = 'kontak';
$judul   = 'Hubungi Kami';
require "includes/header.php";

$peta_query = urlencode("Jl. KH. Agus Salim Gg. I No. 03, Bondowoso, Jawa Timur");
?>

<div class="page-bg">

<div class="page-title">
    <h1>Hubungi Kami</h1>
    <span class="garis"></span>
    <p>"Terhubung langsung dengan kami melalui saluran<br>komunikasi dan media sosial di bawah ini."</p>
</div>

<div class="kontak-wrap">

    <div class="kontak-card">
        <h2>HUBUNGI KAMI</h2>

        <div class="kontak-baris">
            <div class="ikon">&#128205;</div>
            <div><b>Alamat Utama</b><span><?= e(KONTAK_ALAMAT); ?></span></div>
        </div>

        <div class="kontak-baris">
            <div class="ikon">&#9993;</div>
            <div><b>Alamat Email</b><span><?= e(KONTAK_EMAIL); ?></span></div>
        </div>

        <div class="kontak-baris">
            <div class="ikon">&#9742;</div>
            <div><b>Nomor Telepon</b><span>(+62) 852-3376-6957</span></div>
        </div>

        <div class="kontak-baris">
            <div class="ikon">&#9679;</div>
            <div><b>Instagram</b><span><?= e(KONTAK_IG); ?></span></div>
        </div>

        <div class="kontak-baris">
            <div class="ikon">&#9834;</div>
            <div><b>Tiktok</b><span><?= e(KONTAK_TIKTOK); ?></span></div>
        </div>
    </div>

    <?php if (file_exists("assets/img/bunga-kontak.png")): ?>
        <img src="assets/img/bunga-kontak.png" alt="" class="bunga-kontak">
    <?php endif; ?>

</div>

<div class="peta">
    <iframe loading="lazy" src="https://maps.google.com/maps?q=<?= $peta_query; ?>&output=embed"></iframe>
</div>

<a class="btn-maps" target="_blank" rel="noopener"
   href="https://www.google.com/maps/search/?api=1&query=<?= $peta_query; ?>">LIHAT DI GOOGLE MAPS</a>

</div>

<?php require "includes/footer.php"; ?>
