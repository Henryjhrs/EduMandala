# 🌿 EduMandala — Sistem E-Learning

Platform e-learning berbasis **PHP MVC** dengan koneksi **PDO** (anti SQL Injection), sandi **bcrypt**, dan perlindungan **CSRF**.

---

## 📁 Struktur Direktori

```
edumandala/
├── app/
│   ├── controllers/
│   │   ├── ControllerAuth.php      ← Masuk, keluar
│   │   ├── ControllerBeranda.php   ← Beranda per peran
│   │   ├── ControllerAdmin.php     ← Kelola pengguna, matkul, pengumuman
│   │   └── ControllerUtama.php     ← Matkul, Materi, Tugas, Kuis, Forum, Kalender, dll
│   ├── models/
│   │   ├── ModelPengguna.php       ← CRUD pengguna
│   │   ├── ModelMataKuliah.php     ← CRUD mata kuliah dan pendaftaran
│   │   └── ModelKonten.php         ← Materi, Tugas, Kuis, Forum, Pengumuman, Kalender, Pemberitahuan
│   └── views/
│       ├── auth/masuk.php          ← Halaman login
│       ├── admin/                  ← Tampilan admin
│       ├── lecturer/               ← Tampilan dosen
│       ├── student/                ← Tampilan mahasiswa
│       └── shared/                 ← Tampilan bersama
├── core/
│   ├── Konfigurasi.php             ← Memuat .env
│   ├── BasisData.php               ← PDO singleton (prepared statements)
│   ├── Autentikasi.php             ← Sesi + bcrypt
│   └── fungsi.php                  ← Fungsi pembantu global
├── public/
│   ├── assets/css/style.css        ← CSS utama
│   ├── assets/js/app.js            ← JavaScript utama
│   ├── img/
│   └── uploads/                    ← Berkas unggahan
├── .env                            ← Konfigurasi (jangan di-commit ke git)
├── database.sql                    ← Skema basis data
├── index.php                       ← Pengendali depan / router
├── setup.php                       ← Script setup awal
└── README.md
```

---

## 🏗️ Konvensi Penamaan

| Komponen | Bahasa |
|----------|--------|
| Nama folder & file | Inggris boleh (controllers, models, views, core, public) |
| Nama kelas PHP | Indonesia (ModelPengguna, ControllerAuth, BasisData) |
| Nama method & variabel | Indonesia (ambilSemua, buatInisial, idPengguna) |
| Nama tabel & kolom database | Indonesia (pengguna, mata_kuliah, id_dosen, batas_waktu) |
| Teks UI / tampilan | Indonesia (Beranda, Mata Kuliah, Nilai Saya) |

---

## 🚀 Cara Menjalankan

### Kebutuhan Sistem
- PHP **8.1+** (ekstensi: PDO, pdo_mysql, mbstring)
- MySQL **5.7+** atau MariaDB **10.3+**

### Langkah 1 — Import Basis Data

**Via Terminal:**
```bash
mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS edumandala_db CHARACTER SET utf8mb4;"
mysql -u root -p edumandala_db < database.sql
```

**Via phpMyAdmin:**
1. Buat database `edumandala_db`
2. Import → pilih `database.sql` → Kirim

### Langkah 2 — Konfigurasi `.env`

```env
DB_HOST=localhost
DB_NAMA=edumandala_db
DB_PENGGUNA=root
DB_SANDI=sandi_anda
```

### Langkah 3 — Jalankan Setup

```bash
php setup.php
```

Script ini akan:
- Men-hash semua sandi dengan bcrypt (cost 12)
- Membuat data awal (mata kuliah, pendaftaran, acara, pengumuman)

### Langkah 4 — Jalankan Server

```bash
php -S localhost:8000
```

Buka browser: **http://localhost:8000**

---

## 👤 Akun Demo

| Surel | Sandi | Peran |
|-------|-------|-------|
| `admin@edumandala.id` | `admin123` | ⚙️ Administrator |
| `budi@edumandala.id` | `dosen123` | 👨‍🏫 Dosen |
| `siti@edumandala.id` | `dosen123` | 👩‍🏫 Dosen |
| `andi@edumandala.id` | `mhs123` | 🎓 Mahasiswa |
| `dewi@edumandala.id` | `mhs123` | 🎓 Mahasiswa |
| `rizky@edumandala.id` | `mhs123` | 🎓 Mahasiswa |

---

## ✨ Fitur Lengkap

### 🔐 Keamanan
- **bcrypt cost-12** untuk semua sandi
- **PDO Prepared Statements** — semua query aman dari SQL Injection
- **Token CSRF** di setiap form POST
- **`session_regenerate_id()`** saat login
- Nama berkas disanitasi sebelum disimpan

### 📋 Validasi Lengkap
| Fitur | Validasi |
|-------|---------|
| Login | Format surel, field kosong, verifikasi bcrypt |
| Buat Pengguna | Nama ≥3 kar, format surel, surel unik, sandi ≥6 kar, konfirmasi cocok, peran valid |
| Edit Pengguna | Sama + sandi baru opsional |
| Hapus Pengguna | Tidak bisa hapus akun sendiri |
| Buat Mata Kuliah | Kode format [A-Z0-9]{2,10}, judul ≥3 kar, dosen dipilih, SKS 1–6 |
| Unggah Materi | Judul ≥3 kar, berkas wajib, ekstensi diizinkan, maks 50 MB |
| Buat Tugas | Judul ≥5 kar, deskripsi ≥10 kar, batas waktu masa depan, nilai 1–1000 |
| Kumpulkan Tugas | Cek batas waktu, berkas wajib, maks 20 MB |
| Beri Nilai | Range 0–nilai_maksimal |
| Buat Kuis | Judul wajib, durasi 5–180, maks percobaan 1–10, nilai kelulusan 1–100, min 1 soal, semua pilihan + kunci wajib |
| Buat Utas | Judul ≥5 kar, isi ≥10 kar |
| Balas Utas | Isi ≥3 kar |
| Tambah Acara | Judul wajib, format tanggal valid, tanggal selesai ≥ mulai, jenis valid |

### ⚙️ Fitur Per Peran

**Admin:**
- Dashboard statistik (dosen, mahasiswa, mata kuliah, materi, kuis)
- Kelola pengguna: tambah, **edit** (termasuk reset sandi), **hapus** permanen
- Tambah mata kuliah dan assign dosen
- Kelola pengumuman global
- **Kalender**: satu-satunya yang bisa tambah/hapus acara

**Dosen:**
- Dashboard mata kuliah yang diampu
- Unggah materi (PDF, Video, PPT, DOC, ZIP, RAR)
- Buat tugas dengan batas waktu dan nilai maksimal
- Nilai pengumpulan mahasiswa + beri umpan balik
- Unduh berkas pengumpulan
- Buat kuis pilihan ganda (timer, maks percobaan, nilai kelulusan)
- Lihat peringkat/leaderboard kuis
- Moderasi forum: tandai jawaban terbaik, hapus utas

**Mahasiswa:**
- Dashboard mata kuliah yang diikuti
- Unduh materi
- Kumpulkan tugas (upload berkas)
- Lihat nilai + umpan balik dosen
- Kerjakan kuis dengan **timer countdown** + auto-submit
- Lihat hasil kuis + pembahasan
- Diskusi di forum
- Rekap semua nilai dengan huruf A–E
- Lihat kalender (tidak bisa edit)

---

## 🗄️ Skema Basis Data

| Tabel | Kolom Utama |
|-------|------------|
| `pengguna` | id, nama, surel, sandi, peran, avatar, nomor_id |
| `mata_kuliah` | id, kode, judul, id_dosen, sks, semester |
| `pendaftaran` | id_mata_kuliah, id_pengguna |
| `materi` | id_mata_kuliah, judul, jenis_berkas, nama_berkas |
| `tugas` | id_mata_kuliah, judul, batas_waktu, nilai_maksimal |
| `pengumpulan` | id_tugas, id_pengguna, nama_berkas, nilai, umpan_balik |
| `kuis` | id_mata_kuliah, judul, durasi_menit, maks_percobaan, nilai_kelulusan |
| `soal_kuis` | id_kuis, pertanyaan, pilihan_a/b/c/d, kunci_jawaban |
| `percobaan_kuis` | id_kuis, id_pengguna, nilai, jumlah_benar, diselesaikan_pada |
| `jawaban_percobaan` | id_percobaan, id_soal, jawaban_dipilih, benar |
| `utas_forum` | id_mata_kuliah, judul, isi |
| `balasan_forum` | id_utas, isi, jawaban_terbaik |
| `pengumuman` | judul, isi, global |
| `acara_kalender` | judul, jenis, tanggal_mulai, tanggal_selesai |
| `pemberitahuan` | id_pengguna, judul, pesan, sudah_dibaca |

---

## ❓ Pemecahan Masalah

**Halaman putih / error 500:**
Tambahkan di `index.php` baris pertama: `ini_set('display_errors', 1);`

**Tidak bisa login:**
Pastikan sudah menjalankan `php setup.php` dan konfigurasi `.env` benar.

**Upload gagal:**
```bash
chmod -R 755 public/uploads/
```
