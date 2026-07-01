-- ============================================================
-- EduMandala — Skema Basis Data
-- Semua nama tabel, kolom, nilai ENUM = Bahasa Indonesia
-- Sandi sudah di-hash dengan bcrypt cost-12
-- ============================================================

CREATE DATABASE IF NOT EXISTS edumandala_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE edumandala_db;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS pemberitahuan, jawaban_percobaan, percobaan_kuis,
  soal_kuis, kuis, balasan_forum, utas_forum, pengumpulan,
  tugas, materi, pendaftaran, mata_kuliah, acara_kalender,
  pengumuman, pengguna;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE pengguna (
    id          INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    nama        VARCHAR(120)  NOT NULL,
    surel       VARCHAR(120)  UNIQUE NOT NULL,
    sandi       VARCHAR(255)  NOT NULL COMMENT 'hash bcrypt',
    peran       ENUM('admin','dosen','mahasiswa') NOT NULL,
    avatar      VARCHAR(10)   NOT NULL DEFAULT '??',
    nomor_id    VARCHAR(30)   COMMENT 'NIP untuk dosen, NIM untuk mahasiswa',
    bio         TEXT,
    dibuat_pada DATETIME      DEFAULT CURRENT_TIMESTAMP,
    diubah_pada DATETIME      DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE mata_kuliah (
    id          INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    kode        VARCHAR(20)  UNIQUE NOT NULL,
    judul       VARCHAR(150) NOT NULL,
    deskripsi   TEXT,
    kategori    VARCHAR(80),
    sks         TINYINT      DEFAULT 3,
    semester    VARCHAR(50),
    id_dosen    INT UNSIGNED NOT NULL,
    dibuat_pada DATETIME     DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_dosen) REFERENCES pengguna(id) ON DELETE CASCADE
);

CREATE TABLE pendaftaran (
    id                  INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    id_mata_kuliah      INT UNSIGNED NOT NULL,
    id_pengguna         INT UNSIGNED NOT NULL,
    didaftarkan_pada    DATETIME     DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uk_pendaftaran (id_mata_kuliah, id_pengguna),
    FOREIGN KEY (id_mata_kuliah) REFERENCES mata_kuliah(id) ON DELETE CASCADE,
    FOREIGN KEY (id_pengguna)    REFERENCES pengguna(id)    ON DELETE CASCADE
);

CREATE TABLE materi (
    id              INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    id_mata_kuliah  INT UNSIGNED NOT NULL,
    judul           VARCHAR(150) NOT NULL,
    deskripsi       TEXT,
    jenis_berkas    ENUM('pdf','video','ppt','doc','zip','lainnya') DEFAULT 'lainnya',
    nama_berkas     VARCHAR(255) NOT NULL,
    ukuran_berkas   VARCHAR(20),
    urutan          SMALLINT     DEFAULT 0,
    diunggah_oleh   INT UNSIGNED NOT NULL,
    dibuat_pada     DATETIME     DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_mata_kuliah) REFERENCES mata_kuliah(id) ON DELETE CASCADE,
    FOREIGN KEY (diunggah_oleh)  REFERENCES pengguna(id)
);

CREATE TABLE tugas (
    id              INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    id_mata_kuliah  INT UNSIGNED NOT NULL,
    judul           VARCHAR(150) NOT NULL,
    deskripsi       TEXT,
    batas_waktu     DATETIME     NOT NULL,
    nilai_maksimal  SMALLINT     DEFAULT 100,
    dibuat_oleh     INT UNSIGNED NOT NULL,
    dibuat_pada     DATETIME     DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_mata_kuliah) REFERENCES mata_kuliah(id) ON DELETE CASCADE,
    FOREIGN KEY (dibuat_oleh)    REFERENCES pengguna(id)
);

CREATE TABLE pengumpulan (
    id                  INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    id_tugas            INT UNSIGNED NOT NULL,
    id_pengguna         INT UNSIGNED NOT NULL,
    nama_berkas         VARCHAR(255),
    catatan             TEXT,
    nilai               SMALLINT,
    umpan_balik         TEXT,
    dikumpulkan_pada    DATETIME     DEFAULT CURRENT_TIMESTAMP,
    dinilai_pada        DATETIME,
    UNIQUE KEY uk_pengumpulan (id_tugas, id_pengguna),
    FOREIGN KEY (id_tugas)    REFERENCES tugas(id)    ON DELETE CASCADE,
    FOREIGN KEY (id_pengguna) REFERENCES pengguna(id) ON DELETE CASCADE
);

CREATE TABLE kuis (
    id              INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    id_mata_kuliah  INT UNSIGNED NOT NULL,
    judul           VARCHAR(150) NOT NULL,
    deskripsi       TEXT,
    durasi_menit    SMALLINT     DEFAULT 30,
    batas_waktu     DATETIME,
    maks_percobaan  TINYINT      DEFAULT 1,
    nilai_kelulusan TINYINT      DEFAULT 60,
    dibuat_oleh     INT UNSIGNED NOT NULL,
    dibuat_pada     DATETIME     DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_mata_kuliah) REFERENCES mata_kuliah(id) ON DELETE CASCADE,
    FOREIGN KEY (dibuat_oleh)    REFERENCES pengguna(id)
);

CREATE TABLE soal_kuis (
    id              INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    id_kuis         INT UNSIGNED NOT NULL,
    pertanyaan      TEXT         NOT NULL,
    pilihan_a       VARCHAR(500) NOT NULL,
    pilihan_b       VARCHAR(500) NOT NULL,
    pilihan_c       VARCHAR(500) NOT NULL,
    pilihan_d       VARCHAR(500) NOT NULL,
    kunci_jawaban   ENUM('a','b','c','d') NOT NULL,
    urutan          SMALLINT     DEFAULT 0,
    FOREIGN KEY (id_kuis) REFERENCES kuis(id) ON DELETE CASCADE
);

CREATE TABLE percobaan_kuis (
    id                  INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    id_kuis             INT UNSIGNED NOT NULL,
    id_pengguna         INT UNSIGNED NOT NULL,
    nilai               DECIMAL(5,2),
    jumlah_benar        TINYINT      DEFAULT 0,
    total_soal          TINYINT      DEFAULT 0,
    durasi_detik        SMALLINT,
    dimulai_pada        DATETIME     DEFAULT CURRENT_TIMESTAMP,
    diselesaikan_pada   DATETIME,
    FOREIGN KEY (id_kuis)     REFERENCES kuis(id)     ON DELETE CASCADE,
    FOREIGN KEY (id_pengguna) REFERENCES pengguna(id) ON DELETE CASCADE
);

CREATE TABLE jawaban_percobaan (
    id                  INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    id_percobaan        INT UNSIGNED NOT NULL,
    id_soal             INT UNSIGNED NOT NULL,
    jawaban_dipilih     ENUM('a','b','c','d'),
    benar               TINYINT(1)   DEFAULT 0,
    FOREIGN KEY (id_percobaan) REFERENCES percobaan_kuis(id) ON DELETE CASCADE,
    FOREIGN KEY (id_soal)      REFERENCES soal_kuis(id)      ON DELETE CASCADE
);

CREATE TABLE utas_forum (
    id              INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    id_mata_kuliah  INT UNSIGNED NOT NULL,
    id_pengguna     INT UNSIGNED NOT NULL,
    judul           VARCHAR(200) NOT NULL,
    isi             TEXT         NOT NULL,
    disematkan      TINYINT(1)   DEFAULT 0,
    jumlah_dilihat  INT          DEFAULT 0,
    dibuat_pada     DATETIME     DEFAULT CURRENT_TIMESTAMP,
    diperbarui_pada DATETIME     DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_mata_kuliah) REFERENCES mata_kuliah(id) ON DELETE CASCADE,
    FOREIGN KEY (id_pengguna)    REFERENCES pengguna(id)    ON DELETE CASCADE
);

CREATE TABLE balasan_forum (
    id              INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    id_utas         INT UNSIGNED NOT NULL,
    id_pengguna     INT UNSIGNED NOT NULL,
    isi             TEXT         NOT NULL,
    jawaban_terbaik TINYINT(1)   DEFAULT 0,
    dibuat_pada     DATETIME     DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_utas)     REFERENCES utas_forum(id) ON DELETE CASCADE,
    FOREIGN KEY (id_pengguna) REFERENCES pengguna(id)   ON DELETE CASCADE
);

CREATE TABLE pengumuman (
    id              INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    judul           VARCHAR(200) NOT NULL,
    isi             TEXT         NOT NULL,
    id_mata_kuliah  INT UNSIGNED,
    dibuat_oleh     INT UNSIGNED NOT NULL,
    global          TINYINT(1)   DEFAULT 0,
    dibuat_pada     DATETIME     DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_mata_kuliah) REFERENCES mata_kuliah(id) ON DELETE SET NULL,
    FOREIGN KEY (dibuat_oleh)    REFERENCES pengguna(id)
);

CREATE TABLE acara_kalender (
    id              INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    judul           VARCHAR(200) NOT NULL,
    deskripsi       TEXT,
    jenis           ENUM('ujian','libur','acara','lainnya') DEFAULT 'acara',
    tanggal_mulai   DATE         NOT NULL,
    tanggal_selesai DATE,
    warna           VARCHAR(20)  DEFAULT '#4f8ef0',
    dibuat_oleh     INT UNSIGNED NOT NULL,
    dibuat_pada     DATETIME     DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (dibuat_oleh) REFERENCES pengguna(id)
);

CREATE TABLE pemberitahuan (
    id              INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    id_pengguna     INT UNSIGNED NOT NULL,
    judul           VARCHAR(200) NOT NULL,
    pesan           TEXT         NOT NULL,
    jenis           ENUM('info','sukses','peringatan','bahaya') DEFAULT 'info',
    tautan          VARCHAR(500),
    sudah_dibaca    TINYINT(1)   DEFAULT 0,
    dibuat_pada     DATETIME     DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_pengguna) REFERENCES pengguna(id) ON DELETE CASCADE
);

-- ============================================================
-- DATA AWAL
-- Sandi sudah di-hash bcrypt — langsung bisa login tanpa setup.php
-- admin123 | dosen123 | mhs123
-- ============================================================

INSERT INTO pengguna (nama, surel, sandi, peran, avatar, nomor_id, bio) VALUES
('Admin EduMandala', 'admin@edumandala.id', '$2y$12$cinY3aQ9rvCHJRIRde9gzuqbKECvWqLyKssTWGFBmH3DHX0/FU/om', 'admin', 'AE', 'ADM001', 'Administrator sistem EduMandala.'),
('Dr. Budi Santoso', 'budi@edumandala.id', '$2y$12$auFeoguf6U4NleAD6rM8bO2i6agTMMGY6ZdnsG8Zq71ix3C.IsWEi', 'dosen', 'BS', 'NIP001', 'Dosen Teknik Informatika.'),
('Dr. Siti Rahayu', 'siti@edumandala.id', '$2y$12$Hg9n3bxOuL6Qwilqq.C1P.kQxMgWqEa8gDtXCx1J3vLtm.vwbLQy2', 'dosen', 'SR', 'NIP002', 'Dosen Matematika.'),
('Andi Pratama', 'andi@edumandala.id', '$2y$12$sijYPL0PkmvQGmYWx8vLFeKNRqVudVnRnPEluQQtg0TrEEHoalDIW', 'mahasiswa', 'AP', '2021001', NULL),
('Dewi Lestari', 'dewi@edumandala.id', '$2y$12$BJIszsiFyAZ33igpeJ9ijOI.uUDxsmGEai6rI4crcHR1vmBUVKXtm', 'mahasiswa', 'DL', '2021002', NULL),
('Rizky Fadilah', 'rizky@edumandala.id', '$2y$12$2HrcspNaWMuK0s9GHs3Un.6K7hO7KjNXnx6yE.ZORrvrZZliMddC6', 'mahasiswa', 'RF', '2021003', NULL);

