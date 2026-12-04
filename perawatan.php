<?php

require_once "config/database.php";

$halaman = 'perawatan';
$judul   = 'Perawatan';
require "includes/header.php";

// Langkah-langkah perawatan (ubah teks sesuai kebutuhan)
$langkah = [
    ["Keluarkan Bunga dari Kardus paket dengan hati hati", "Buka kardus perlahan agar akar dan bunga tidak patah."],
    ["Lepaskan pengikat dan pelindung tanaman", "Gunakan gunting kecil dan jangan menarik paksa."],
    ["Letakkan di tempat teduh dan terang", "Hindari sinar matahari langsung pada hari pertama."],
    ["Siram secukupnya", "Siram saat media mulai kering, jangan sampai tergenang."],
    ["Beri pupuk secara berkala", "Gunakan pupuk anggrek sesuai dosis anjuran."],
];
?>

<div class="page-bg">
<div class="container perawatan">

    <h1>Bagaimana merawat anggrek setelah pengiriman?</h1>

    <div class="perawatan-grid">

        <div class="kartu-lengkung">
            <h2>SCAN ME</h2>
            <div class="qr">
                <?php if (file_exists("assets/img/qr.png")): ?>
                    <img src="assets/img/qr.png" alt="QR Tutorial Video">
                <?php else: ?>
                    <div class="no-image">Taruh QR di assets/img/qr.png</div>
                <?php endif; ?>
            </div>
            <p>Tutorial Dalam Bentuk Video</p>
        </div>

        <div class="kartu-lengkung">
            <?php if (file_exists("assets/img/bunga-perawatan.png")): ?>
                <img src="assets/img/bunga-perawatan.png" alt="" class="bunga-hias">
            <?php endif; ?>

            <div class="slider" id="slider">
                <button class="panah kiri" id="prev" aria-label="Sebelumnya">&lsaquo;</button>

                <?php foreach ($langkah as $i => $l): ?>
                    <div class="slide <?= $i === 0 ? 'aktif' : ''; ?>">
                        <?= e($l[0]); ?>
                        <small><?= e($l[1]); ?></small>
                    </div>
                <?php endforeach; ?>

                <button class="panah kanan" id="next" aria-label="Berikutnya">&rsaquo;</button>

                <div class="titik">
                    <?php foreach ($langkah as $i => $l): ?>
                        <span class="<?= $i === 0 ? 'aktif' : ''; ?>"></span>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

    </div>

</div>
</div>

<script>
(function () {
    var slides = document.querySelectorAll('.slide');
    var titik  = document.querySelectorAll('.titik span');
    var now = 0;
    function tampil(n) {
        now = (n + slides.length) % slides.length;
        slides.forEach(function (s, i) { s.classList.toggle('aktif', i === now); });
        titik.forEach(function (t, i) { t.classList.toggle('aktif', i === now); });
    }
    document.getElementById('prev').onclick = function () { tampil(now - 1); };
    document.getElementById('next').onclick = function () { tampil(now + 1); };
})();
</script>

<?php require "includes/footer.php"; ?>
