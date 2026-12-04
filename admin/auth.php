<?php

// Dipanggil di setiap halaman admin (kecuali login) untuk memastikan sudah login
session_start();

require_once __DIR__ . "/../config/database.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}
