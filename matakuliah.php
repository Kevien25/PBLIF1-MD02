<?php
require "config/koneksi.php";
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$uid = (int)$_SESSION['user_id'];
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $aksi = $_POST['aksi'];
    $id = (int)$_POST['id'];

    if ($aksi == 'hapus') {
        mysqli_query($koneksi, "DELETE FROM mata_kuliah WHERE id = $id AND user_id = $uid");
        $_SESSION['pesan'] = ['success', 'Mata kuliah berhasil dihapus.'];
    }

    if ($aksi == 'simpan') {
        $kode  = mysqli_real_escape_string($koneksi, trim($_POST['kode']));
        $nama  = mysqli_real_escape_string($koneksi, trim($_POST['nama']));
        $dosen = mysqli_real_escape_string($koneksi, trim($_POST['dosen']));

        $cek = mysqli_query($koneksi, "SELECT id FROM mata_kuliah
                                       WHERE user_id = $uid AND kode = '$kode' AND id <> $id");

        if ($kode == '' || $nama == '') {
            $_SESSION['pesan'] = ['danger', 'Kode dan nama mata kuliah wajib diisi.'];
        } elseif (mysqli_num_rows($cek) > 0) {
            $_SESSION['pesan'] = ['danger', "Kode $kode sudah dipakai mata kuliah lain."];
        } elseif ($id > 0) {
            mysqli_query($koneksi, "UPDATE mata_kuliah SET kode = '$kode', nama = '$nama',
                                    dosen = '$dosen' WHERE id = $id AND user_id = $uid");
            $_SESSION['pesan'] = ['success', 'Mata kuliah berhasil diperbarui.'];
        } else {
            mysqli_query($koneksi, "INSERT INTO mata_kuliah (user_id, kode, nama, dosen)
                                    VALUES ($uid, '$kode', '$nama', '$dosen')");
            $_SESSION['pesan'] = ['success', 'Mata kuliah berhasil ditambahkan.'];
        }
    }

    header("Location: matakuliah.php");
    exit;
}

$daftar = mysqli_query($koneksi, "SELECT * FROM mata_kuliah WHERE user_id = $uid ORDER BY kode");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Mata Kuliah - Aplikasi Daftar Tugas dan Jadwal Belajar Mahasiswa</title>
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
            <a href="matakuliah.php" class="aktif" aria-current="page">📘 Mata Kuliah</a>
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
        <h1>Mata Kuliah</h1>
        <p class="muted">Data master mata kuliah.</p>
        <?php if (isset($_SESSION['pesan'])): ?>
        <div class="alert alert-<?= $_SESSION['pesan'][0] ?>"><?= htmlspecialchars($_SESSION['pesan'][1]) ?></div>
        <?php unset($_SESSION['pesan']); endif; ?>

        <div class="card"><div class="card-body">
            <button class="btn mb" type="button" data-buka="dlg-form" data-judul="Tambah Mata Kuliah">+ Tambah Mata Kuliah</button>
            <?php if (mysqli_num_rows($daftar) > 0): ?>
            <div class="tabel-wrap"><table>
                <thead><tr><th>Kode</th><th>Nama Mata Kuliah</th><th>Dosen</th><th>Aksi</th></tr></thead>
                <tbody>
                    <?php while ($m = mysqli_fetch_assoc($daftar)): ?>
                    <tr>
                        <td><?= htmlspecialchars($m['kode']) ?></td>
                        <td><?= htmlspecialchars($m['nama']) ?></td>
                        <td><?= htmlspecialchars($m['dosen'] ?: '-') ?></td>
                        <td class="aksi">
                            <button class="btn btn-kecil btn-garis" type="button" data-buka="dlg-form" data-judul="Edit Mata Kuliah"
                                    data-isi="<?= htmlspecialchars(json_encode($m)) ?>">Edit</button>
                            <form method="post" action="matakuliah.php" data-konfirm="Hapus mata kuliah ini? Semua tugas dan jadwal belajarnya ikut terhapus.">
                                <input type="hidden" name="aksi" value="hapus">
                                <input type="hidden" name="id" value="<?= $m['id'] ?>">
                                <button class="btn btn-kecil btn-bahaya" type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table></div>
            <?php else: ?>
            <div class="alert alert-info">Data tidak ditemukan. Klik "Tambah Mata Kuliah" untuk mulai.</div>
            <?php endif; ?>
        </div></div>

        <dialog class="modal" id="dlg-form">
            <form method="post" action="matakuliah.php">
                <input type="hidden" name="aksi" value="simpan">
                <input type="hidden" name="id" value="">
                <div class="modal-header"><h2 class="judul-modal">Mata Kuliah</h2><button type="button" class="tutup" data-tutup aria-label="Tutup">&times;</button></div>
                <div class="modal-body">
                    <div class="campur"><label>Kode Mata Kuliah <span class="req">*</span></label><input type="text" name="kode" maxlength="20" required></div>
                    <div class="campur"><label>Nama Mata Kuliah <span class="req">*</span></label><input type="text" name="nama" maxlength="100" required></div>
                    <div class="campur"><label>Dosen</label><input type="text" name="dosen" maxlength="100"></div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-terang" data-tutup>Batal</button><button type="submit" class="btn">Simpan</button></div>
            </form>
        </dialog>
    </main>
</div>
<script src="assets/js/script.js"></script>
</body>
</html>
