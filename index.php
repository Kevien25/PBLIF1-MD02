<?php
require "config/koneksi.php";
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$uid = (int)$_SESSION['user_id'];
$hari_ini = date("Y-m-d");
$batas = date("Y-m-d", strtotime("+3 days"));

$n_belum = mysqli_fetch_row(mysqli_query($koneksi,
    "SELECT COUNT(*) FROM tugas WHERE user_id = $uid AND status <> 'Selesai'"))[0];
$n_dekat = mysqli_fetch_row(mysqli_query($koneksi,
    "SELECT COUNT(*) FROM tugas
     WHERE user_id = $uid AND status <> 'Selesai' AND deadline <= '$batas'"))[0];
$n_hari = mysqli_fetch_row(mysqli_query($koneksi,
    "SELECT COUNT(*) FROM jadwal WHERE user_id = $uid AND tanggal = '$hari_ini'"))[0];
$n_mk = mysqli_fetch_row(mysqli_query($koneksi,
    "SELECT COUNT(*) FROM mata_kuliah WHERE user_id = $uid"))[0];

$tugas_dekat = mysqli_query($koneksi,
    "SELECT t.judul, t.deadline, t.status, m.nama
     FROM tugas t JOIN mata_kuliah m ON m.id = t.id_mk
     WHERE t.user_id = $uid AND t.status <> 'Selesai' AND t.deadline <= '$batas'
     ORDER BY t.deadline LIMIT 10");

$jadwal_hari = mysqli_query($koneksi,
    "SELECT j.mulai, j.selesai, j.topik, m.nama
     FROM jadwal j JOIN mata_kuliah m ON m.id = j.id_mk
     WHERE j.user_id = $uid AND j.tanggal = '$hari_ini'
     ORDER BY j.mulai");

$kelas_status = ["Belum Mulai" => "b-belum", "Dikerjakan" => "b-kerja", "Selesai" => "b-selesai"];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dashboard - Aplikasi Daftar Tugas dan Jadwal Belajar Mahasiswa</title>
<link rel="icon" href="assets/img/logo.png">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="layout">
    <aside class="sidebar">
        <img src="assets/img/logo.png" alt="Logo">
        <div class="judul">Aplikasi Daftar Tugas dan Jadwal Belajar Mahasiswa</div>
        <nav>
            <a href="index.php" class="aktif" aria-current="page">📊 Dashboard</a>
            <a href="matakuliah.php">📘 Mata Kuliah</a>
            <a href="tugas.php">📝 Tugas</a>
            <a href="jadwal.php">🗓️ Jadwal Belajar</a>
            <a href="rekap.php">📈 Rekap</a>
        </nav>
        <details class="profil">
            <summary>👤 Profil ▴</summary>
            <div class="menu">
                <div class="menu-nama">Masuk sebagai<br><strong><?= htmlspecialchars($_SESSION['username']) ?></strong></div>
                <form method="post" action="logout.php">
                    <button type="submit">Logout</button>
                </form>
            </div>
        </details>
    </aside>
    <main>
        <h1>Dashboard</h1>
        <p class="muted">Ringkasan tugas dan jadwal belajar kamu.</p>

        <div class="stats mb-lg">
            <div class="stat"><b><?= $n_belum ?></b><span>Tugas belum selesai</span></div>
            <div class="stat"><b><?= $n_dekat ?></b><span>Deadline &le; 3 hari</span></div>
            <div class="stat"><b><?= $n_hari ?></b><span>Jadwal belajar hari ini</span></div>
            <div class="stat"><b><?= $n_mk ?></b><span>Mata kuliah aktif</span></div>
        </div>

        <div class="card mb-lg">
            <div class="card-header">Tugas mendekati deadline</div>
            <div class="card-body">
                <?php if (mysqli_num_rows($tugas_dekat) > 0): ?>
                <div class="tabel-wrap"><table>
                    <thead><tr><th>Judul</th><th>Mata Kuliah</th><th>Deadline</th><th>Status</th></tr></thead>
                    <tbody>
                        <?php while ($t = mysqli_fetch_assoc($tugas_dekat)): ?>
                        <tr>
                            <td><?= htmlspecialchars($t['judul']) ?></td>
                            <td><?= htmlspecialchars($t['nama']) ?></td>
                            <td><?= date("d/m/Y", strtotime($t['deadline'])) ?>
                                <?php if ($t['deadline'] < $hari_ini): ?><span class="badge b-telat">Terlambat</span><?php endif; ?></td>
                            <td><span class="badge <?= $kelas_status[$t['status']] ?>"><?= $t['status'] ?></span></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table></div>
                <?php else: ?>
                <div class="alert alert-info">Tidak ada tugas mendekati deadline. 🎉</div>
                <?php endif; ?>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Jadwal belajar hari ini</div>
            <div class="card-body">
                <?php if (mysqli_num_rows($jadwal_hari) > 0): ?>
                <div class="tabel-wrap"><table>
                    <thead><tr><th>Waktu</th><th>Mata Kuliah</th><th>Topik</th></tr></thead>
                    <tbody>
                        <?php while ($j = mysqli_fetch_assoc($jadwal_hari)): ?>
                        <tr>
                            <td><?= substr($j['mulai'], 0, 5) ?> - <?= substr($j['selesai'], 0, 5) ?></td>
                            <td><?= htmlspecialchars($j['nama']) ?></td>
                            <td><?= htmlspecialchars($j['topik'] ?: '-') ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table></div>
                <?php else: ?>
                <div class="alert alert-info">Tidak ada jadwal belajar hari ini.</div>
                <?php endif; ?>
            </div>
        </div>
    </main>
</div>
<script src="assets/js/script.js"></script>
</body>
</html>
