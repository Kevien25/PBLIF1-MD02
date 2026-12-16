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
    $ada = mysqli_query($koneksi, "SELECT id FROM users WHERE username = '$cari'");

    if (!preg_match('/^[A-Za-z0-9_.]{3,30}$/', $username)) {
        $galat = 'Username 3-30 karakter, hanya huruf, angka, titik, dan garis bawah.';
    } elseif (strlen($password) < 6) {
        $galat = 'Password minimal 6 karakter.';
    } elseif (mysqli_num_rows($ada) > 0) {
        $galat = 'Username sudah dipakai. Coba username lain.';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        mysqli_query($koneksi, "INSERT INTO users (username, password) VALUES ('$cari', '$hash')");
        header("Location: login.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Daftar - Aplikasi Daftar Tugas dan Jadwal Belajar Mahasiswa</title>
<link rel="icon" href="assets/img/logo.png">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth">
<main class="kotak">
    <img src="assets/img/logo.png" alt="Logo">
    <h1>Aplikasi Daftar Tugas dan Jadwal Belajar Mahasiswa</h1>
    <div class="card">
        <div class="card-header">Daftar</div>
        <div class="card-body">
            <?php if ($galat != ''): ?><div class="alert alert-danger"><?= htmlspecialchars($galat) ?></div><?php endif; ?>
            <form method="post" action="register.php">
                <div class="campur"><label for="username">Username</label>
                    <input type="text" id="username" name="username" value="<?= htmlspecialchars($username) ?>" autocomplete="username" required></div>
                <div class="campur"><label for="password">Password</label>
                    <input type="password" id="password" name="password" autocomplete="new-password" required></div>
                <button type="submit" class="btn btn-sukses">Daftar</button>
            </form>
            <p class="tautan">Sudah punya akun? <a href="login.php">Login</a></p>
        </div>
    </div>
</main>
</body>
</html>
