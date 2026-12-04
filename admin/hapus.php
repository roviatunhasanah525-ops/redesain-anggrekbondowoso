<?php

require_once "auth.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Hapus file fisik semua media produk terlebih dahulu
foreach (ambil_media($conn, $id) as $m) {
    $path = UPLOAD_DIR . $m['file'];
    if (is_file($path)) {
        unlink($path);
    }
}

// Baris produk_media ikut terhapus otomatis (ON DELETE CASCADE)
$stmt = mysqli_prepare($conn, "DELETE FROM produk WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

header("Location: produk.php?pesan=hapus");
exit;
