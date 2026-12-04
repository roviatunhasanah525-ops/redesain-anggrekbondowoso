<?php

require_once "config/database.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = mysqli_prepare($conn, "SELECT * FROM produk WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$produk = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$produk) {
    die("Produk tidak ditemukan.");
}

$media = ambil_media($conn, $id);

// Susun galeri: item tengah dibuat besar
$jumlah = count($media);
$tengah = $jumlah > 1 ? 1 : 0;

// Rekomendasi: produk lain
$rek = mysqli_query($conn, query_produk("WHERE p.id != $id", "RAND()", "LIMIT 4"));

$halaman = 'katalog';
$judul   = $produk['nama'];
require "includes/header.php";
?>

<div class="page-bg">

<div class="page-title">
    <h1><?= e($produk['nama']); ?></h1>
    <span class="garis"></span>
</div>

<div class="galeri">
    <?php if ($jumlah === 0): ?>
        <div class="g-item utama"><div class="no-image">Belum ada gambar</div></div>
    <?php endif; ?>

    <?php foreach ($media as $i => $m): ?>
        <div class="g-item <?= $i === $tengah ? 'utama' : ''; ?>">
            <?php if ($m['tipe'] === 'video'): ?>
                <video src="uploads/produk/<?= e($m['file']); ?>" controls></video>
            <?php else: ?>
                <img src="uploads/produk/<?= e($m['file']); ?>" alt="<?= e($produk['nama']); ?>">
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>

<div class="harga-baris">
    <span class="harga"><?= rupiah($produk['harga']); ?></span>
    <span class="pill-status" style="background: <?= $produk['status'] === 'tersedia' ? '#9a9a9a' : '#B52525'; ?>">
        <?= label_status($produk['status']); ?>
    </span>
</div>

<div class="detail-deskripsi">

    <h2>Deskripsi</h2>
    <p><?= nl2br(e($produk['deskripsi'])); ?></p>

    <h3>Temukan Bunga Favoritmu</h3>

    <div class="mini-grid">
        <?php while ($r = mysqli_fetch_assoc($rek)): ?>
            <a href="detail.php?id=<?= $r['id']; ?>" class="kartu-produk">
                <div class="gambar">
                    <?= tampil_cover($r['cover'], $r['nama']); ?>
                    <span class="lihat">Lihat detail <b>&rsaquo;</b></span>
                </div>
                <div class="info">
                    <span class="nama"><?= e($r['nama']); ?></span>
                    <span class="status"><?= label_status($r['status']); ?></span>
                </div>
                <div class="harga"><?= rupiah($r['harga']); ?></div>
            </a>
        <?php endwhile; ?>
    </div>

    <a href="katalog.php" class="kembali"><b>&lsaquo;</b> Kembali ke halaman katalog</a>

</div>

</div>

<?php require "includes/footer.php"; ?>
