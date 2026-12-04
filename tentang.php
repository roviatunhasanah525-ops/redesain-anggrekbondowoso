<?php

require_once "config/database.php";

$halaman = 'tentang';
$judul   = 'Tentang';
require "includes/header.php";
?>

<div class="page-bg">

<div class="page-title">
    <h1>Tentang</h1>
    <span class="garis"></span>
    <p>Mengenal lebih dekat keindahan anggrek dan cerita di balik<br>Anggrek Bondowoso.</p>
</div>

<div class="container">
<div class="tentang-card">

    <div class="foto">
        <?php if (file_exists("assets/img/toko.jpg")): ?>
            <img src="assets/img/toko.jpg" alt="Toko Anggrek Bondowoso">
        <?php else: ?>
            <div class="no-image">Taruh foto toko di assets/img/toko.jpg</div>
        <?php endif; ?>
    </div>

    <div class="isi">
        <h3>Anggrek Bondowoso</h3>
        <p>Menghadirkan keindahan anggrek dengan beragam pilihan tanaman yang memikat, serta informasi perawatan untuk membantu Anda menjaga keindahannya.</p>

        <h4>Jam Buka:</h4>
        <div class="jam">
            <span>Senin - Jumat</span><span>08.00 - 16.00</span>
            <span>Sabtu - Minggu</span><span>09.00 - 16.00</span>
        </div>
    </div>

</div>
</div>

<div class="tentang-isi">
    <div class="teks">
        <p>Anggrek Bondowoso hadir bagi siapa saja yang menyukai anggrek, baik pemula maupun penghobi, tanpa harus menjadi seorang kolektor. Kami percaya bahwa menikmati anggrek tidak selalu harus dimulai dari pengetahuan yang mendalam, tetapi dapat dimulai dari ketertarikan terhadap keindahan dan keinginan untuk merawatnya.</p>
        <p>Kami mengutamakan kualitas dan kondisi tanaman, sehingga setiap anggrek yang tersedia dipilih dan dirawat dengan memperhatikan kebutuhan pertumbuhannya. Selain menyediakan berbagai pilihan anggrek, kami juga membantu mengenalkan karakteristik dan cara perawatan tanaman agar pelanggan dapat memahami kebutuhan anggrek yang dimilikinya.</p>
    </div>
    <div class="gambar">
        <?php if (file_exists("assets/img/tentang-tanaman.png")): ?>
            <img src="assets/img/tentang-tanaman.png" alt="Anggrek">
        <?php endif; ?>
    </div>
</div>

<div class="container">
    <div class="fitur-bar">
        <div><strong>Tanaman Berkualitas</strong><span>Tanaman pilihan dan terawat</span></div>
        <div><strong>Ramah Untuk Pemula</strong><span>Cocok untuk pemula</span></div>
        <div><strong>Tumbuh Dengan Perhatian</strong><span>Perawatan dengan penuh perhatian</span></div>
    </div>
</div>

</div>

<?php require "includes/footer.php"; ?>
