<?php

require_once "auth.php";

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama      = trim($_POST['nama'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $harga     = (float)preg_replace('/[^0-9]/', '', $_POST['harga'] ?? '0');
    $status    = 'tersedia';

    if ($nama === '') {
        $errors[] = "Nama ID wajib diisi.";
    }

    if (empty($errors)) {

        $stmt = mysqli_prepare($conn, "INSERT INTO produk (nama, deskripsi, harga, status) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssds", $nama, $deskripsi, $harga, $status);
        mysqli_stmt_execute($stmt);
        $produk_id = mysqli_insert_id($conn);

        list($sukses, $err_upload) = proses_upload($conn, $produk_id);

        if (empty($err_upload)) {
            header("Location: produk.php?pesan=tambah");
            exit;
        }

        // Produk sudah tersimpan, tapi sebagian file gagal -> lanjut ke edit
        $errors = $err_upload;
    }
}

$menu  = 'produk';
$judul = 'Tambah Produk';
require "header.php";
?>

<div class="admin-container">

<form method="POST" enctype="multipart/form-data" class="form-card">

    <h1>Tambah Produk</h1>

    <?php foreach ($errors as $err): ?>
        <div class="alert gagal">
            <div class="ic">&times;</div>
            <div><b><?= e($err); ?></b></div>
        </div>
    <?php endforeach; ?>

    <label for="nama">Nama ID</label>
    <input type="text" id="nama" name="nama" placeholder="Masukkan Nama ID" value="<?= e($_POST['nama'] ?? ''); ?>" required>

    <label for="deskripsi">Deskripsi</label>
    <textarea id="deskripsi" name="deskripsi" placeholder="Tambahkan Deskripsi Produk"><?= e($_POST['deskripsi'] ?? "ID Anggrek: \nTinggi Plant: \nJenis: Anggrek\nDiameter Pot: \nJumlah Plant: \nSpike: "); ?></textarea>

    <label for="harga">Harga</label>
    <input type="number" id="harga" name="harga" min="0" step="1000" placeholder="Contoh: 10000000" value="<?= e($_POST['harga'] ?? ''); ?>">

    <label for="media">Masukkan Gambar/Video</label>
    <input type="file" id="media" name="media[]" accept=".jpg,.jpeg,.png,.mp4" multiple>
    <p class="format">Format: JPG, PNG, MP4 (Max 50MB) &mdash; boleh pilih lebih dari satu file</p>

    <div class="form-aksi">
        <button type="submit" class="btn-simpan">Simpan</button>
        <a href="produk.php" class="btn-kembali">Kembali</a>
    </div>

</form>

</div>

</body>
</html>
