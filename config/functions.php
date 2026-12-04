<?php

// Escape output
function e($teks)
{
    return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
}

// Format rupiah: 10000000 -> Rp. 10.000.000
function rupiah($angka)
{
    return "Rp. " . number_format((float)$angka, 0, ',', '.');
}

function label_status($status)
{
    return $status === 'tersedia' ? 'Tersedia' : 'Tidak Tersedia';
}

// Path folder upload (fisik) & URL
define('UPLOAD_DIR', dirname(__DIR__) . '/uploads/produk/');

// Ambil semua media sebuah produk
function ambil_media($conn, $produk_id)
{
    $produk_id = (int)$produk_id;
    $q = mysqli_query($conn, "SELECT * FROM produk_media WHERE produk_id = $produk_id ORDER BY id ASC");
    $hasil = [];
    while ($r = mysqli_fetch_assoc($q)) {
        $hasil[] = $r;
    }
    return $hasil;
}

// Query dasar produk + gambar sampul (gambar pertama)
function query_produk($where = "", $order = "p.id DESC", $limit = "")
{
    return "SELECT p.*,
        (SELECT file FROM produk_media m WHERE m.produk_id = p.id AND m.tipe = 'image' ORDER BY m.id ASC LIMIT 1) AS cover
        FROM produk p $where ORDER BY $order $limit";
}

// Tampilkan gambar sampul, atau kotak kosong jika belum ada gambar
function tampil_cover($cover, $alt = '', $prefix = '')
{
    if ($cover) {
        return '<img src="' . $prefix . 'uploads/produk/' . e($cover) . '" alt="' . e($alt) . '">';
    }
    return '<div class="no-image">Belum ada gambar</div>';
}

// Proses upload banyak file (gambar JPG/PNG, video MP4, maks 50MB)
// Mengembalikan jumlah file sukses & daftar error
function proses_upload($conn, $produk_id, $field = 'media')
{
    $sukses = 0;
    $error  = [];

    if (!isset($_FILES[$field]) || !is_array($_FILES[$field]['name'])) {
        return [0, []];
    }

    $diizinkan = [
        'jpg'  => 'image',
        'jpeg' => 'image',
        'png'  => 'image',
        'mp4'  => 'video',
    ];
    $maks = 50 * 1024 * 1024;

    foreach ($_FILES[$field]['name'] as $i => $nama_asli) {

        if ($_FILES[$field]['error'][$i] === UPLOAD_ERR_NO_FILE) {
            continue;
        }

        if ($_FILES[$field]['error'][$i] !== UPLOAD_ERR_OK) {
            $error[] = "$nama_asli gagal diunggah (cek batas upload_max_filesize di php.ini).";
            continue;
        }

        $ext = strtolower(pathinfo($nama_asli, PATHINFO_EXTENSION));

        if (!isset($diizinkan[$ext])) {
            $error[] = "$nama_asli ditolak: format harus JPG, PNG, atau MP4.";
            continue;
        }

        if ($_FILES[$field]['size'][$i] > $maks) {
            $error[] = "$nama_asli ditolak: ukuran melebihi 50MB.";
            continue;
        }

        $nama_baru = 'produk_' . (int)$produk_id . '_' . uniqid() . '.' . $ext;

        if (move_uploaded_file($_FILES[$field]['tmp_name'][$i], UPLOAD_DIR . $nama_baru)) {
            $tipe = $diizinkan[$ext];
            $stmt = mysqli_prepare($conn, "INSERT INTO produk_media (produk_id, file, tipe) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "iss", $produk_id, $nama_baru, $tipe);
            mysqli_stmt_execute($stmt);
            $sukses++;
        } else {
            $error[] = "$nama_asli gagal disimpan ke folder uploads.";
        }
    }

    return [$sukses, $error];
}

// Hapus satu file media (database + file fisik)
function hapus_media($conn, $media_id)
{
    $media_id = (int)$media_id;
    $q = mysqli_query($conn, "SELECT file FROM produk_media WHERE id = $media_id");
    $m = mysqli_fetch_assoc($q);
    if ($m) {
        $path = UPLOAD_DIR . $m['file'];
        if (is_file($path)) {
            unlink($path);
        }
        mysqli_query($conn, "DELETE FROM produk_media WHERE id = $media_id");
    }
}
