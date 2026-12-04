<?php

require_once "auth.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = mysqli_prepare($conn, "SELECT * FROM produk WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$produk = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$produk) {
    header("Location: produk.php?pesan=gagal");
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama      = trim($_POST['nama'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $harga     = (float)preg_replace('/[^0-9]/', '', $_POST['harga'] ?? '0');
    $status    = ($_POST['status'] ?? '') === 'tidak_tersedia' ? 'tidak_tersedia' : 'tersedia';

    if ($nama === '') {
        $errors[] = "Nama ID wajib diisi.";
    }

    if (empty($errors)) {

        $stmt = mysqli_prepare($conn, "UPDATE produk SET nama = ?, deskripsi = ?, harga = ?, status = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "ssdsi", $nama, $deskripsi, $harga, $status, $id);
        mysqli_stmt_execute($stmt);

        // Hapus media yang dicentang
        if (!empty($_POST['hapus_media']) && is_array($_POST['hapus_media'])) {
            foreach ($_POST['hapus_media'] as $mid) {
                // pastikan media memang milik produk ini
                $mid = (int)$mid;
                $cek = mysqli_query($conn, "SELECT id FROM produk_media WHERE id = $mid AND produk_id = $id");
                if (mysqli_num_rows($cek) > 0) {
                    hapus_media($conn, $mid);
                }
            }
        }

        // Tambah media baru
        list($sukses, $err_upload) = proses_upload($conn, $id);

        if (empty($err_upload)) {
            header("Location: produk.php?pesan=edit");
            exit;
        }

        $errors = $err_upload;
    }

    // tampilkan nilai yang baru diinput bila ada error
    $produk['nama'] = $nama;
    $produk['deskripsi'] = $deskripsi;
    $produk['harga'] = $harga;
    $produk['status'] = $status;
}

$media = ambil_media($conn, $id);

$menu  = 'produk';
$judul = 'Edit Produk';
require "header.php";
?>

<div class="admin-container">

<form method="POST" enctype="multipart/form-data" class="form-card">

    <h1>Edit Produk</h1>

    <?php foreach ($errors as $err): ?>
        <div class="alert gagal">
            <div class="ic">&times;</div>
            <div><b>Terjadi Kesalahan Dalam Pembaruan</b><small><?= e($err); ?></small></div>
        </div>
    <?php endforeach; ?>

    <label for="nama">Nama ID</label>
    <input type="text" id="nama" name="nama" placeholder="Masukkan Nama ID" value="<?= e($produk['nama']); ?>" required>

    <label for="deskripsi">Deskripsi</label>
    <textarea id="deskripsi" name="deskripsi" placeholder="Tambahkan Deskripsi Produk"><?= e($produk['deskripsi']); ?></textarea>

    <div class="form-dua">
        <div>
            <label for="harga">Harga</label>
            <input type="number" id="harga" name="harga" min="0" step="1000" value="<?= (int)$produk['harga']; ?>">
        </div>
        <div>
            <label for="status">Keterangan</label>
            <select id="status" name="status">
                <option value="tersedia" <?= $produk['status'] === 'tersedia' ? 'selected' : ''; ?>>Tersedia</option>
                <option value="tidak_tersedia" <?= $produk['status'] === 'tidak_tersedia' ? 'selected' : ''; ?>>Tidak Tersedia</option>
            </select>
        </div>
    </div>

    <label for="media">Ganti Gambar/Video</label>
    <input type="file" id="media" name="media[]" accept=".jpg,.jpeg,.png,.mp4" multiple>
    <p class="format">Format: JPG, PNG, MP4 (Max 50MB) &mdash; file baru akan ditambahkan ke galeri</p>

    <p style="font-size:15px;margin-top:18px">Gambar Saat Ini:</p>
    <div class="gambar-saat-ini">
        <?php foreach ($media as $m): ?>
            <div class="item">
                <div class="kotak">
                    <?php if ($m['tipe'] === 'video'): ?>
                        <video src="../uploads/produk/<?= e($m['file']); ?>" muted></video>
                    <?php else: ?>
                        <img src="../uploads/produk/<?= e($m['file']); ?>" alt="">
                    <?php endif; ?>
                </div>
                <label class="hapus"><input type="checkbox" name="hapus_media[]" value="<?= $m['id']; ?>">Hapus</label>
            </div>
        <?php endforeach; ?>
        <?php if (empty($media)): ?>
            <p style="color:#888;font-size:15px">Belum ada gambar.</p>
        <?php endif; ?>
    </div>

    <div class="form-aksi">
        <button type="submit" class="btn-simpan">Simpan Perubahan</button>
        <a href="produk.php" class="btn-kembali">Kembali</a>
    </div>

</form>

</div>

</body>
</html>
