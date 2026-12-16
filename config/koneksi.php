<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_belajar";

$koneksi = mysqli_connect($host, $user, $pass, $db);
if (!$koneksi) {
    die("Gagal Koneksi: " . mysqli_connect_error());
}
mysqli_set_charset($koneksi, "utf8mb4");

session_start();
date_default_timezone_set("Asia/Jakarta");
