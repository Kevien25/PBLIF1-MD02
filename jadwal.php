<?php
require "config/koneksi.php";
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$uid = (int)$_SESSION['user_id'];
$hari_ini = date("Y-m-d");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $aksi = $_POST['aksi'];
    $id = (int)$_POST['id'];

    if ($aksi == 'hapus') {
        mysqli_query($koneksi, "DELETE FROM jadwal WHERE id = $id AND user_id = $uid");
        $_SESSION['pesan'] = ['success', 'Jadwal belajar berhasil dihapus.'];
    }

    if ($aksi == 'simpan') {
        $id_mk   = (int)$_POST['id_mk'];
        $tanggal = $_POST['tanggal'];
        $mulai   = $_POST['mulai'];
        $selesai = $_POST['selesai'];
        $topik   = mysqli_real_escape_string($koneksi, trim($_POST['topik']));

        $cek_mk = mysqli_num_rows(mysqli_query($koneksi,
            "SELECT id FROM mata_kuliah WHERE id = $id_mk AND user_id = $uid"));
        $format_jam = '/^\d{2}:\d{2}(:\d{2})?$/';

        if ($cek_mk == 0) {
            $galat = 'Pilih mata kuliah terlebih dahulu.';
        } elseif (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
            $galat = 'Tanggal wajib diisi dengan benar.';
        } elseif (!preg_match($format_jam, $mulai) || !preg_match($format_jam, $selesai)) {
            $galat = 'Jam mulai dan jam selesai wajib diisi.';
        } elseif ($selesai <= $mulai) {
            $galat = 'Jam selesai harus setelah jam mulai.';
        } else {
            $galat = '';
        }

        if ($galat != '') {
            $_SESSION['pesan'] = ['danger', $galat];
        } elseif ($id > 0) {
            mysqli_query($koneksi, "UPDATE jadwal SET id_mk = $id_mk, tanggal = '$tanggal',
                mulai = '$mulai', selesai = '$selesai', topik = '$topik'
                WHERE id = $id AND user_id = $uid");
            $_SESSION['pesan'] = ['success', 'Jadwal belajar berhasil diperbarui.'];
        } else {
            mysqli_query($koneksi, "INSERT INTO jadwal (user_id, id_mk, tanggal, mulai, selesai, topik)
                VALUES ($uid, $id_mk, '$tanggal', '$mulai', '$selesai', '$topik')");
            $_SESSION['pesan'] = ['success', 'Jadwal belajar berhasil ditambahkan.'];
        }
    }

    header("Location: jadwal.php");
    exit;
}

$q_teks = trim($_GET['q'] ?? '');
$fq     = mysqli_real_escape_string($koneksi, $q_teks);
$fmk    = (int)($_GET['mk'] ?? 0);

$where = "j.user_id = $uid";
if ($fq != '') {
    $where .= " AND (j.topik LIKE '%$fq%' OR m.nama LIKE '%$fq%')";
}
if ($fmk > 0) {
    $where .= " AND j.id_mk = $fmk";
}

$mk_list = mysqli_fetch_all(mysqli_query($koneksi,
    "SELECT id, nama FROM mata_kuliah WHERE user_id = $uid ORDER BY nama"), MYSQLI_ASSOC);

$daftar = mysqli_query($koneksi,
    "SELECT j.*, m.nama AS mk
     FROM jadwal j JOIN mata_kuliah m ON m.id = j.id_mk
     WHERE $where
     ORDER BY (j.tanggal < '$hari_ini'), j.tanggal, j.mulai");
$ada_filter = ($q_teks != '' || $fmk > 0);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Jadwal Belajar - Aplikasi Daftar Tugas dan Jadwal Belajar Mahasiswa</title>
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
            <a href="jadwal.php" class="aktif" aria-current="page">🗓️ Jadwal Belajar</a>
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
        <h1>Jadwal Belajar</h1>
        <p class="muted">Atur waktu belajar mandiri per mata kuliah.</p>
        <?php if (isset($_SESSION['pesan'])): ?>
        <div class="alert alert-<?= $_SESSION['pesan'][0] ?>"><?= htmlspecialchars($_SESSION['pesan'][1]) ?></div>
        <?php unset($_SESSION['pesan']); endif; ?>

        <div class="card"><div class="card-body">
            <form method="get" action="jadwal.php" class="toolbar mb" data-otomatis>
                <input type="search" name="q" class="cari" placeholder="Cari topik / mata kuliah..." value="<?= htmlspecialchars($q_teks) ?>">
                <select name="mk">
                    <option value="">Semua Mata Kuliah</option>
                    <?php foreach ($mk_list as $m): ?>
                    <option value="<?= $m['id'] ?>"<?= $fmk == $m['id'] ? ' selected' : '' ?>><?= htmlspecialchars($m['nama']) ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if (count($mk_list) > 0): ?>
                <button class="btn" type="button" data-buka="dlg-form" data-judul="Tambah Jadwal">+ Tambah Jadwal</button>
                <?php else: ?>
                <a class="btn" href="matakuliah.php">Tambah mata kuliah dulu</a>
                <?php endif; ?>
            </form>

            <?php if (mysqli_num_rows($daftar) > 0): ?>
            <div class="tabel-wrap"><table>
                <thead><tr><th>Tanggal</th><th>Waktu</th><th>Mata Kuliah</th><th>Topik</th><th>Aksi</th></tr></thead>
                <tbody>
                    <?php while ($j = mysqli_fetch_assoc($daftar)): ?>
                    <tr>
                        <td><?= date("d/m/Y", strtotime($j['tanggal'])) ?>
                            <?php if ($j['tanggal'] == $hari_ini): ?><span class="badge b-kerja">Hari ini</span><?php endif; ?></td>
                        <td><?= substr($j['mulai'], 0, 5) ?> - <?= substr($j['selesai'], 0, 5) ?></td>
                        <td><?= htmlspecialchars($j['mk']) ?></td>
                        <td><?= htmlspecialchars($j['topik'] ?: '-') ?></td>
                        <td class="aksi">
                            <button class="btn btn-kecil btn-garis" type="button" data-buka="dlg-form" data-judul="Edit Jadwal"
                                    data-isi="<?= htmlspecialchars(json_encode($j)) ?>">Edit</button>
                            <form method="post" action="jadwal.php" data-konfirm="Hapus jadwal belajar ini?">
                                <input type="hidden" name="aksi" value="hapus">
                                <input type="hidden" name="id" value="<?= $j['id'] ?>">
                                <button class="btn btn-kecil btn-bahaya" type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table></div>
            <?php else: ?>
            <div class="alert alert-info"><?= $ada_filter ? 'Data tidak ditemukan.' : 'Belum ada jadwal belajar. Klik "Tambah Jadwal" untuk mulai.' ?></div>
            <?php endif; ?>
        </div></div>

        <?php if (count($mk_list) > 0): ?>
        <dialog class="modal" id="dlg-form">
            <form method="post" action="jadwal.php">
                <input type="hidden" name="aksi" value="simpan">
                <input type="hidden" name="id" value="">
                <div class="modal-header"><h2 class="judul-modal">Jadwal Belajar</h2><button type="button" class="tutup" data-tutup aria-label="Tutup">&times;</button></div>
                <div class="modal-body">
                    <div class="campur"><label>Mata Kuliah <span class="req">*</span></label>
                        <select name="id_mk" required>
                            <option value="">Pilih mata kuliah</option>
                            <?php foreach ($mk_list as $m): ?>
                            <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['nama']) ?></option>
                            <?php endforeach; ?>
                        </select></div>
                    <div class="campur"><label>Tanggal <span class="req">*</span></label><input type="date" name="tanggal" required></div>
                    <div class="campur"><label>Jam Mulai <span class="req">*</span></label><input type="time" name="mulai" required></div>
                    <div class="campur"><label>Jam Selesai <span class="req">*</span></label><input type="time" name="selesai" required></div>
                    <div class="campur"><label>Topik</label><input type="text" name="topik" maxlength="150"></div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-terang" data-tutup>Batal</button><button type="submit" class="btn">Simpan</button></div>
            </form>
        </dialog>
        <?php endif; ?>
    </main>
</div>
<script src="assets/js/script.js"></script>
</body>
</html>
