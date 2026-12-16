# Aplikasi Daftar Tugas dan Jadwal Belajar Mahasiswa

Aplikasi web PHP + MySQL untuk mencatat mata kuliah, tugas, dan jadwal belajar.
Setiap halaman adalah file .php yang berisi HTML lengkap (kepala halaman dan sidebar ditulis langsung di file),
dengan PHP hanya untuk mengambil/menyimpan data memakai `mysqli_query`.

## Cara menjalankan (Laragon)
1. Salin folder `aplikasi-belajar` ke `C:\laragon\www\`.
2. Klik **Start All** di Laragon (Apache dan MySQL menyala).
3. Klik tombol **Database** (HeidiSQL), masuk sebagai `root` tanpa password, lalu **File > Run SQL file...** dan pilih `database/db_belajar.sql`.
4. Buka `http://localhost/aplikasi-belajar/` (atau `http://aplikasi-belajar.test`), klik **Daftar**, lalu **Login**.

Jika MySQL kamu memakai password, ubah `$pass` di `config/koneksi.php`.

## Struktur
- `index.php` dashboard
- `matakuliah.php`, `tugas.php`, `jadwal.php`, `rekap.php` halaman menu
- `login.php`, `register.php`, `logout.php`
- `config/koneksi.php` koneksi database dan sesi
- `assets/` css, js, img
- `database/db_belajar.sql` skema database

Setiap akun hanya melihat dan mengubah datanya sendiri.
