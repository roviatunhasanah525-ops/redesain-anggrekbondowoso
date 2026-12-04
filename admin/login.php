<?php

session_start();

require_once __DIR__ . "/../config/database.php";

// Sudah login -> langsung ke dashboard
if (isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = mysqli_prepare($conn, "SELECT * FROM admin WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $admin = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if ($admin && password_verify($password, $admin['password'])) {

        session_regenerate_id(true);
        $_SESSION['admin_id']   = $admin['id'];
        $_SESSION['admin_nama'] = $admin['nama'];

        header("Location: dashboard.php");
        exit;
    }

    $error = true;
}

?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin - Anggrek Bondowoso</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baskervville:ital,wght@0,400..700;1,400..700&family=Inria+Serif:wght@300;400;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="../assets/style.css">
</head>

<body>

<div class="login-page">


    <div class="login-grid">
        <img src="../assets/img/logo-baru.svg" alt="Anggrek Bondowoso" class="login-logo">

        <div class="login-foto">
            <?php if (file_exists(__DIR__ . "/../assets/img/login.jpg")): ?>
                <img src="../assets/img/login.jpg" alt="Kebun Anggrek">
            <?php endif; ?>
            <div class="welcome">
                <h2>WELCOME</h2>
                <p>Administrator</p>
            </div>
        </div>

        <form class="login-form" method="POST" autocomplete="off">

            <h1>LOGIN</h1>

            <label for="email">Email</label>
            <div class="field">
                <input type="text" id="email" name="email" placeholder="Enter Your Email Address"
                       value="<?= e($_POST['email'] ?? ''); ?>" required>
            </div>

            <label for="password">Password</label>
            <div class="field">
                <input type="password" id="password" name="password" placeholder="Enter Your Password" required>
                <button type="button" class="toggle-pw" onclick="
                    var p = document.getElementById('password');
                    p.type = p.type === 'password' ? 'text' : 'password';
                " aria-label="Lihat password">&#128065;</button>
            </div>

            <?php if ($error): ?>
                <p class="error">Email Atau Password Salah</p>
            <?php endif; ?>

            <button type="submit" class="btn-login">Login</button>

        </form>

    </div>

</div>

</body>

</html>
