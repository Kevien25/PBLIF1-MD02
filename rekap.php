<?php
require "config/koneksi.php";
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$uid = (int)$_SESSION['user_id'];
$format = '/^\d{4}-\d{2}-\d{2}$/';
$fmk     = (int)($_GET['mk'] ?? 0);
$fdari   = preg_match($format, $_GET['dari'] ?? '')   ? $_GET['dari']   : '';
$fsampai = preg_match($format, $_GET['sampai'] ?? '') ? $_GET['sampai'] : '';

$join = "t.id_mk = m.id";
if ($fdari != '') {
    $join .= " AND t.deadline >= '$fdari'";
}
if ($fsampai != '') {
    $join .= " AND t.deadline <= '$fsampai'";
}

$where = "m.user_id = $uid";
if ($fmk > 0) {
    $where .= " AND m.id = $fmk";
}

$hasil = mysqli_query($koneksi,
    "SELECT m.kode, m.nama, COUNT(t.id) AS total,
            COALESCE(SUM(t.status = 'Selesai'), 0)     AS selesai,
            COALESCE(SUM(t.status = 'Dikerjakan'), 0)  AS kerja,
            COALESCE(SUM(t.status = 'Belum Mulai'), 0) AS belum
     FROM mata_kuliah m LEFT JOIN tugas t ON $join
     WHERE $where
     GROUP BY m.id, m.kode, m.nama
     ORDER BY m.nama");
$baris = mysqli_fetch_all($hasil, MYSQLI_ASSOC);

$n_total = $n_selesai = $n_kerja = $n_belum = 0;
foreach ($baris as $b) {
    $n_total   += $b['total'];
    $n_selesai += $b['selesai'];
    $n_kerja   += $b['kerja'];
    $n_belum   += $b['belum'];
}

$mk_list = mysqli_fetch_all(mysqli_query($koneksi,
    "SELECT id, nama FROM mata_kuliah WHERE user_id = $uid ORDER BY nama"), MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Rekap - Aplikasi Daftar Tugas dan Jadwal Belajar Mahasiswa</title>
<link rel="icon" href="assets/img/logo.png">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="layout">
    <aside class="sidebar">
        <img src="assets/img/logo.png" alt="Logo">
        <div class="judul">Aplikasi Daftar Tugas dan Jadwal Belajar Mahasiswa</div>
        <nav>
            <a href="index.php">📊 Dashboard</a>
            <a href="matakuliah.php">📘 Mata Kuliah</a>
            <a href="tugas.php">📝 Tugas</a>
            <a href="jadwal.php">🗓️ Jadwal Belajar</a>
            <a href="rekap.php" class="aktif" aria-current="page">📈 Rekap</a>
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
        <h1>Rekap Tugas</h1>
        <p class="muted">Ringkasan jumlah tugas berdasarkan status dan mata kuliah.</p>

        <div class="card mb-lg"><div class="card-body">
            <form method="get" action="rekap.php" class="filter" data-otomatis>
                <select name="mk">
                    <option value="">Semua Mata Kuliah</option>
                    <?php foreach ($mk_list as $m): ?>
                    <option value="<?= $m['id'] ?>"<?= $fmk == $m['id'] ? ' selected' : '' ?>><?= htmlspecialchars($m['nama']) ?></option>
                    <?php endforeach; ?>
                </select>
                <div class="grup"><span>Deadline dari</span><input type="date" name="dari" value="<?= $fdari ?>"></div>
                <div class="grup"><span>sampai</span><input type="date" name="sampai" value="<?= $fsampai ?>"></div>
            </form>
            <div class="stats">
                <div class="stat"><b><?= $n_total ?></b><span>Total tugas (sesuai filter)</span></div>
                <div class="stat"><b><?= $n_selesai ?></b><span>Selesai</span></div>
                <div class="stat"><b><?= $n_kerja ?></b><span>Dikerjakan</span></div>
                <div class="stat"><b><?= $n_belum ?></b><span>Belum Mulai</span></div>
            </div>
        </div></div>

        <div class="card">
            <div class="card-header">Rekap per Mata Kuliah</div>
            <div class="card-body">
                <?php if (count($baris) > 0): ?>
                <div class="tabel-wrap"><table>
                    <thead><tr><th>Mata Kuliah</th><th>Jumlah Tugas</th><th>Selesai</th><th>Dikerjakan</th><th>Belum Mulai</th></tr></thead>
                    <tbody>
                        <?php foreach ($baris as $b): ?>
                        <tr>
                            <td><?= htmlspecialchars($b['kode']) ?> - <?= htmlspecialchars($b['nama']) ?></td>
                            <td><?= $b['total'] ?></td>
                            <td><?= $b['selesai'] ?></td>
                            <td><?= $b['kerja'] ?></td>
                            <td><?= $b['belum'] ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table></div>
                <?php else: ?>
                <div class="alert alert-info">Data tidak ditemukan.</div>
                <?php endif; ?>
            </div>
        </div>
    </main>
</div>
<script src="assets/js/script.js"></script>
</body>
</html>
