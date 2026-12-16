<?php
require "config/koneksi.php";
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$galat = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $cari = mysqli_real_escape_string($koneksi, $username);
    $hasil = mysqli_query($koneksi, "SELECT * FROM users WHERE username = '$cari'");
    $user = mysqli_fetch_assoc($hasil);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header("Location: index.php");
        exit;
    }
    $galat = 'Username atau password salah.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login - Aplikasi Daftar Tugas dan Jadwal Belajar Mahasiswa</title>
<link rel="icon" href="assets/img/logo.png">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth">
<main class="kotak">
    <img src="assets/img/logo.png" alt="Logo">
    <h1>Aplikasi Daftar Tugas dan Jadwal Belajar Mahasiswa</h1>
    <div class="card">
        <div class="card-header">Login</div>
        <div class="card-body">
            <?php if ($galat != ''): ?><div class="alert alert-danger"><?= htmlspecialchars($galat) ?></div><?php endif; ?>
            <form method="post" action="login.php">
                <div class="campur"><label for="username">Username</label>
                    <input type="text" id="username" name="username" value="<?= htmlspecialchars($username) ?>" autocomplete="username" required></div>
                <div class="campur"><label for="password">Password</label>
                    <input type="password" id="password" name="password" autocomplete="current-password" required></div>
                <button type="submit" class="btn">Login</button>
            </form>
            <p class="tautan">Belum punya akun? <a href="register.php">Daftar</a></p>
        </div>
    </div>
</main>
</body>
</html>
