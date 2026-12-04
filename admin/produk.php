<?php

require_once "auth.php";

$keyword = trim($_GET['keyword'] ?? '');

if ($keyword !== '') {
    $like = "%" . $keyword . "%";
    $stmt = mysqli_prepare($conn,
        "SELECT p.*,
            (SELECT file FROM produk_media m WHERE m.produk_id = p.id AND m.tipe = 'image' ORDER BY m.id ASC LIMIT 1) AS cover
         FROM produk p WHERE p.nama LIKE ? ORDER BY p.id DESC");
    mysqli_stmt_bind_param($stmt, "s", $like);
    mysqli_stmt_execute($stmt);
    $query = mysqli_stmt_get_result($stmt);
} else {
    $query = mysqli_query($conn, query_produk());
}

$pesan = $_GET['pesan'] ?? '';

$menu  = 'produk';
$judul = 'Kelola Produk';
require "header.php";
?>

<div class="admin-container">

    <div class="judul-tengah"><h1>Kelola Produk</h1></div>

    <?php if ($pesan === 'tambah' || $pesan === 'edit' || $pesan === 'hapus'): ?>
        <div class="alert sukses">
            <div class="ic">&#10003;</div>
            <div>
                <b>
                    <?= $pesan === 'tambah' ? 'Produk Berhasil Ditambahkan' : ($pesan === 'edit' ? 'Pembaruan Telah Berhasil' : 'Produk Berhasil Dihapus'); ?>
                </b>
                <small>Kembali ke Katalog Untuk Melihat Tampilan</small>
            </div>
        </div>
    <?php elseif ($pesan === 'gagal'): ?>
        <div class="alert gagal">
            <div class="ic">&times;</div>
            <div>
                <b>Terjadi Kesalahan Dalam Pembaruan</b>
                <small>Cek Kembali Pembaruan yang Diinput</small>
            </div>
        </div>
    <?php endif; ?>

    <form method="GET" class="box-putih cari-box">
        <label for="keyword">CARI PRODUK</label>
        <div class="cari-baris">
            <div class="input-cari">
                <input type="text" id="keyword" name="keyword" placeholder="Masukkan Nama Produk"
                       value="<?= e($keyword); ?>">
                <button type="submit" class="ikon-cari" aria-label="Cari">&#128269;</button>
            </div>
            <a href="tambah.php" class="btn-tambah">+Tambah Produk Baru</a>
        </div>
    </form>

    <table class="tabel">
        <thead>
            <tr>
                <th>No</th>
                <th>Gambar</th>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php $no = 1; while ($row = mysqli_fetch_assoc($query)): ?>
            <tr>
                <td><?= $no++; ?></td>
                <td class="gbr"><?= tampil_cover($row['cover'], $row['nama'], '../'); ?></td>
                <td><?= e($row['nama']); ?></td>
                <td><?= rupiah($row['harga']); ?></td>
                <td>
                    <?php if ($row['status'] === 'tersedia'): ?>
                        <span class="label-status tersedia">Tersedia</span>
                    <?php else: ?>
                        <span class="label-status habis">Tidak Tersedia</span>
                    <?php endif; ?>
                </td>
                <td>
                    <a href="edit.php?id=<?= $row['id']; ?>" class="btn-edit">Edit</a>
                    <a href="hapus.php?id=<?= $row['id']; ?>" class="btn-hapus"
                       onclick="return confirm('Yakin ingin menghapus produk ini beserta gambarnya?');">Hapus</a>
                </td>
            </tr>
        <?php endwhile; ?>
        <?php if ($no === 1): ?>
            <tr><td colspan="6">Belum ada produk.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>

</div>

</body>
</html>
