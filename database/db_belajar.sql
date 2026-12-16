CREATE DATABASE IF NOT EXISTS db_belajar
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_belajar;

CREATE TABLE IF NOT EXISTS users (
    id          INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    username    VARCHAR(30)  NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,
    dibuat_pada TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS mata_kuliah (
    id      INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    kode    VARCHAR(20)  NOT NULL,
    nama    VARCHAR(100) NOT NULL,
    dosen   VARCHAR(100) NULL,
    UNIQUE KEY uq_mk_user_kode (user_id, kode),
    CONSTRAINT fk_mk_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS tugas (
    id            INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    user_id       INT UNSIGNED NOT NULL,
    id_mk         INT UNSIGNED NOT NULL,
    judul         VARCHAR(150) NOT NULL,
    tgl_diberikan DATE NULL,
    deadline      DATE NOT NULL,
    prioritas     ENUM('Rendah','Sedang','Tinggi') NOT NULL DEFAULT 'Sedang',
    status        ENUM('Belum Mulai','Dikerjakan','Selesai') NOT NULL DEFAULT 'Belum Mulai',
    catatan       TEXT NULL,
    KEY idx_tugas_user_deadline (user_id, deadline),
    KEY idx_tugas_mk (id_mk),
    CONSTRAINT fk_tugas_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_tugas_mk   FOREIGN KEY (id_mk)   REFERENCES mata_kuliah(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS jadwal (
    id      INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    id_mk   INT UNSIGNED NOT NULL,
    tanggal DATE NOT NULL,
    mulai   TIME NOT NULL,
    selesai TIME NOT NULL,
    topik   VARCHAR(150) NULL,
    KEY idx_jadwal_user_tanggal (user_id, tanggal),
    KEY idx_jadwal_mk (id_mk),
    CONSTRAINT fk_jadwal_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_jadwal_mk   FOREIGN KEY (id_mk)   REFERENCES mata_kuliah(id) ON DELETE CASCADE
) ENGINE=InnoDB;
