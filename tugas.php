<?php
require "config/koneksi.php";
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$uid = (int)$_SESSION['user_id'];
$hari_ini = date("Y-m-d");
$daftar_status = ['Belum Mulai', 'Dikerjakan', 'Selesai'];
$daftar_prioritas = ['Rendah', 'Sedang', 'Tinggi'];
$kelas_status = ["Belum Mulai" => "b-belum", "Dikerjakan" => "b-kerja", "Selesai" => "b-selesai"];
$kelas_prioritas = ["Rendah" => "b-rendah", "Sedang" => "b-sedang", "Tinggi" => "b-tinggi"];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $aksi = $_POST['aksi'];
    $id = (int)$_POST['id'];

    if ($aksi == 'hapus') {
        mysqli_query($koneksi, "DELETE FROM tugas WHERE id = $id AND user_id = $uid");
        $_SESSION['pesan'] = ['success', 'Tugas berhasil dihapus.'];
    }

    if ($aksi == 'simpan') {
        $id_mk     = (int)$_POST['id_mk'];
        $judul     = mysqli_real_escape_string($koneksi, trim($_POST['judul']));
        $tgl       = $_POST['tgl_diberikan'];
        $deadline  = $_POST['deadline'];
        $prioritas = $_POST['prioritas'];
        $status    = $_POST['status'];
        $catatan   = mysqli_real_escape_string($koneksi, trim($_POST['catatan']));

        $cek_mk = mysqli_num_rows(mysqli_query($koneksi,
            "SELECT id FROM mata_kuliah WHERE id = $id_mk AND user_id = $uid"));
        $format = '/^\d{4}-\d{2}-\d{2}$/';

        if ($cek_mk == 0) {
            $galat = 'Pilih mata kuliah terlebih dahulu.';
        } elseif ($judul == '') {
            $galat = 'Judul tugas wajib diisi.';
        } elseif (!preg_match($format, $deadline)) {
            $galat = 'Deadline wajib diisi dengan tanggal yang benar.';
        } elseif ($tgl != '' && !preg_match($format, $tgl)) {
            $galat = 'Tanggal diberikan tidak valid.';
        } elseif ($tgl != '' && $tgl > $deadline) {
            $galat = 'Tanggal diberikan tidak boleh setelah deadline.';
        } elseif (!in_array($prioritas, $daftar_prioritas) || !in_array($status, $daftar_status)) {
            $galat = 'Prioritas atau status tidak valid.';
        } else {
            $galat = '';
        }

        if ($galat != '') {
            $_SESSION['pesan'] = ['danger', $galat];
        } else {
            $tgl_sql = ($tgl == '') ? "NULL" : "'$tgl'";
            if ($id > 0) {
                mysqli_query($koneksi, "UPDATE tugas SET id_mk = $id_mk, judul = '$judul',
                    tgl_diberikan = $tgl_sql, deadline = '$deadline', prioritas = '$prioritas',
                    status = '$status', catatan = '$catatan' WHERE id = $id AND user_id = $uid");
                $_SESSION['pesan'] = ['success', 'Tugas berhasil diperbarui.'];
            } else {
                mysqli_query($koneksi, "INSERT INTO tugas
                    (user_id, id_mk, judul, tgl_diberikan, deadline, prioritas, status, catatan)
                    VALUES ($uid, $id_mk, '$judul', $tgl_sql, '$deadline', '$prioritas',
                            '$status', '$catatan')");
                $_SESSION['pesan'] = ['success', 'Tugas berhasil ditambahkan.'];
            }
        }
    }

    header("Location: tugas.php");
    exit;
}

$q_teks  = trim($_GET['q'] ?? '');
$fq      = mysqli_real_escape_string($koneksi, $q_teks);
$fstatus = in_array($_GET['status'] ?? '', $daftar_status) ? $_GET['status'] : '';
$fmk     = (int)($_GET['mk'] ?? 0);

$where = "t.user_id = $uid";
if ($fq != '') {
    $where .= " AND (t.judul LIKE '%$fq%' OR m.nama LIKE '%$fq%')";
}
if ($fstatus != '') {
    $where .= " AND t.status = '$fstatus'";
}
if ($fmk > 0) {
    $where .= " AND t.id_mk = $fmk";
}

$mk_list = mysqli_fetch_all(mysqli_query($koneksi,
    "SELECT id, nama FROM mata_kuliah WHERE user_id = $uid ORDER BY nama"), MYSQLI_ASSOC);

$daftar = mysqli_query($koneksi,
    "SELECT t.*, m.nama AS mk
     FROM tugas t JOIN mata_kuliah m ON m.id = t.id_mk
     WHERE $where
     ORDER BY (t.status = 'Selesai'), t.deadline, t.id");
$ada_filter = ($q_teks != '' || $fstatus != '' || $fmk > 0);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Tugas - Aplikasi Daftar Tugas dan Jadwal Belajar Mahasiswa</title>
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
            <a href="tugas.php" class="aktif" aria-current="page">📝 Tugas</a>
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
        <h1>Tugas</h1>
        <p class="muted">Kelola tugas dari setiap mata kuliah.</p>
        <?php if (isset($_SESSION['pesan'])): ?>
        <div class="alert alert-<?= $_SESSION['pesan'][0] ?>"><?= htmlspecialchars($_SESSION['pesan'][1]) ?></div>
        <?php unset($_SESSION['pesan']); endif; ?>

        <div class="card"><div class="card-body">
            <form method="get" action="tugas.php" class="toolbar mb" data-otomatis>
                <input type="search" name="q" class="cari" placeholder="Cari judul / mata kuliah..." value="<?= htmlspecialchars($q_teks) ?>">
                <select name="status">
                    <option value="">Semua Status</option>
                    <?php foreach ($daftar_status as $s): ?>
                    <option<?= $fstatus == $s ? ' selected' : '' ?>><?= $s ?></option>
                    <?php endforeach; ?>
                </select>
                <select name="mk">
                    <option value="">Semua Mata Kuliah</option>
                    <?php foreach ($mk_list as $m): ?>
                    <option value="<?= $m['id'] ?>"<?= $fmk == $m['id'] ? ' selected' : '' ?>><?= htmlspecialchars($m['nama']) ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if (count($mk_list) > 0): ?>
                <button class="btn" type="button" data-buka="dlg-form" data-judul="Tambah Tugas">+ Tambah Tugas</button>
                <?php else: ?>
                <a class="btn" href="matakuliah.php">Tambah mata kuliah dulu</a>
                <?php endif; ?>
            </form>

            <?php if (mysqli_num_rows($daftar) > 0): ?>
            <div class="tabel-wrap"><table>
                <thead><tr><th>Judul</th><th>Mata Kuliah</th><th>Deadline</th><th>Prioritas</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    <?php while ($t = mysqli_fetch_assoc($daftar)): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($t['judul']) ?></strong>
                            <?php if ($t['catatan'] != ''): ?><div class="teks-kecil"><?= htmlspecialchars($t['catatan']) ?></div><?php endif; ?></td>
                        <td><?= htmlspecialchars($t['mk']) ?></td>
                        <td><?= date("d/m/Y", strtotime($t['deadline'])) ?>
                            <?php if ($t['status'] != 'Selesai' && $t['deadline'] < $hari_ini): ?><span class="badge b-telat">Terlambat</span><?php endif; ?></td>
                        <td><span class="badge <?= $kelas_prioritas[$t['prioritas']] ?>"><?= $t['prioritas'] ?></span></td>
                        <td><span class="badge <?= $kelas_status[$t['status']] ?>"><?= $t['status'] ?></span></td>
                        <td class="aksi">
                            <button class="btn btn-kecil btn-garis" type="button" data-buka="dlg-form" data-judul="Edit Tugas"
                                    data-isi="<?= htmlspecialchars(json_encode($t)) ?>">Edit</button>
                            <form method="post" action="tugas.php" data-konfirm="Hapus tugas ini?">
                                <input type="hidden" name="aksi" value="hapus">
                                <input type="hidden" name="id" value="<?= $t['id'] ?>">
                                <button class="btn btn-kecil btn-bahaya" type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table></div>
            <?php else: ?>
            <div class="alert alert-info"><?= $ada_filter ? 'Data tidak ditemukan.' : 'Belum ada tugas. Klik "Tambah Tugas" untuk mulai.' ?></div>
            <?php endif; ?>
        </div></div>

        <?php if (count($mk_list) > 0): ?>
        <dialog class="modal" id="dlg-form">
            <form method="post" action="tugas.php">
                <input type="hidden" name="aksi" value="simpan">
                <input type="hidden" name="id" value="">
                <div class="modal-header"><h2 class="judul-modal">Tugas</h2><button type="button" class="tutup" data-tutup aria-label="Tutup">&times;</button></div>
                <div class="modal-body">
                    <div class="campur"><label>Mata Kuliah <span class="req">*</span></label>
                        <select name="id_mk" required>
                            <option value="">Pilih mata kuliah</option>
                            <?php foreach ($mk_list as $m): ?>
                            <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['nama']) ?></option>
                            <?php endforeach; ?>
                        </select></div>
                    <div class="campur"><label>Judul Tugas <span class="req">*</span></label><input type="text" name="judul" maxlength="150" required></div>
                    <div class="campur"><label>Tanggal Diberikan</label><input type="date" name="tgl_diberikan"></div>
                    <div class="campur"><label>Deadline <span class="req">*</span></label><input type="date" name="deadline" required></div>
                    <div class="campur"><label>Prioritas</label>
                        <select name="prioritas"><option>Rendah</option><option selected>Sedang</option><option>Tinggi</option></select></div>
                    <div class="campur"><label>Status</label>
                        <select name="status"><option>Belum Mulai</option><option>Dikerjakan</option><option>Selesai</option></select></div>
                    <div class="campur"><label>Catatan</label><textarea name="catatan" rows="2" maxlength="1000"></textarea></div>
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
