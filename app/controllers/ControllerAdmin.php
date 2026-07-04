<?php
// app/controllers/ControllerAdmin.php

require_once __DIR__ . '/../../core/Autentikasi.php';
require_once __DIR__ . '/../../core/fungsi.php';
require_once __DIR__ . '/../models/ModelPengguna.php';
require_once __DIR__ . '/../models/ModelMataKuliah.php';
require_once __DIR__ . '/../models/ModelKonten.php';

class ControllerAdmin
{
    // ── Kelola Pengguna ───────────────────────────────────────
    public static function daftarPengguna(): void
    {
        Autentikasi::wajib('admin');
        $users = ModelPengguna::ambilSemua();
        $kilat    = ambilPesanKilat();
        require __DIR__ . '/../views/admin/daftar_pengguna.php';
    }

    public static function buatPengguna(): void
    {
        Autentikasi::wajib('admin');
        $galat = [];
        $lama  = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            cekCsrf();
            $lama = $_POST;
            $nama      = trim($_POST['name']     ?? '');
            $surel     = strtolower(trim($_POST['email']  ?? ''));
            $sandi     = $_POST['password']          ?? '';
            $konfirmasi = $_POST['konfirmasi_sandi']    ?? '';
            $peran     = $_POST['role']          ?? '';
            $nomorId   = trim($_POST['identifier']  ?? '');

            if (!$nama)                                        $galat[] = 'Nama lengkap wajib diisi.';
            elseif (mb_strlen($nama) < 3)                      $galat[] = 'Nama minimal 3 karakter.';
            if (!$surel)                                       $galat[] = 'Surel wajib diisi.';
            elseif (!filter_var($surel, FILTER_VALIDATE_EMAIL)) $galat[] = 'Format surel tidak valid.';
            elseif (ModelPengguna::surelAdaDiDatabase($surel)) $galat[] = 'Surel sudah digunakan.';
            if (!$sandi)                                       $galat[] = 'Kata sandi wajib diisi.';
            elseif (mb_strlen($sandi) < 6)                     $galat[] = 'Kata sandi minimal 6 karakter.';
            elseif ($sandi !== $konfirmasi)                    $galat[] = 'Konfirmasi kata sandi tidak cocok.';
            if (!in_array($peran, ['admin','dosen','mahasiswa'], true)) $galat[] = 'Peran wajib dipilih.';

            if (empty($galat)) {
                ModelPengguna::buat(['name'=>$nama,'email'=>$surel,'password'=>$sandi,'role'=>$peran,'identifier'=>$nomorId?:null]);
                pesanKilat('Pengguna berhasil ditambahkan.');
                alihkan('index.php?halaman=daftar_pengguna');
            }
        }
        require __DIR__ . '/../views/admin/buat_pengguna.php';
    }

    public static function editPengguna(): void
    {
        Autentikasi::wajib('admin');
        $id       = (int)($_GET['id'] ?? 0);
        $users = ModelPengguna::cariBerdasarkanId($id);
        if (!$users) { pesanKilat('Pengguna tidak ditemukan.','bahaya'); alihkan('index.php?halaman=daftar_pengguna'); }

        $galat = [];
        $lama  = $users;

        // Siapkan data matkul untuk mahasiswa
        $semuaMatkul  = ModelMataKuliah::ambilSemua();
        $terdaftarIds = ($users['role'] === 'mahasiswa')
            ? ModelMataKuliah::ambilIdMataKuliahMahasiswa($id)
            : [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            cekCsrf();
            $lama = $_POST;
            $nama      = trim($_POST['name']     ?? '');
            $surel     = strtolower(trim($_POST['email']  ?? ''));
            $peran     = $_POST['role']          ?? '';
            $nomorId   = trim($_POST['identifier']  ?? '');
            $sandiBar  = $_POST['sandi_baru']     ?? '';
            $konfirmasi = $_POST['konfirmasi_sandi']    ?? '';

            if (!$nama)                                             $galat[] = 'Nama lengkap wajib diisi.';
            elseif (mb_strlen($nama) < 3)                           $galat[] = 'Nama minimal 3 karakter.';
            if (!$surel)                                            $galat[] = 'Surel wajib diisi.';
            elseif (!filter_var($surel, FILTER_VALIDATE_EMAIL))     $galat[] = 'Format surel tidak valid.';
            elseif (ModelPengguna::surelAdaDiDatabase($surel, $id)) $galat[] = 'Surel sudah digunakan.';
            if (!in_array($peran, ['admin','dosen','mahasiswa'], true)) $galat[] = 'Peran wajib dipilih.';
            if ($sandiBar !== '') {
                if (mb_strlen($sandiBar) < 6) $galat[] = 'Kata sandi baru minimal 6 karakter.';
                elseif ($sandiBar !== $konfirmasi) $galat[] = 'Konfirmasi kata sandi tidak cocok.';
            }

            if (empty($galat)) {
                ModelPengguna::perbarui($id, ['name'=>$nama,'email'=>$surel,'role'=>$peran,'identifier'=>$nomorId?:null]);
                if ($sandiBar !== '') ModelPengguna::perbaruiSandi($id, $sandiBar);

                // Simpan enrollments matkul jika mahasiswa
                if ($peran === 'mahasiswa') {
                    $dipilih = array_map('intval', $_POST['matkul'] ?? []);
                    foreach ($semuaMatkul as $mk) {
                        $idMk = (int)$mk['id'];
                        if (in_array($idMk, $dipilih, true)) {
                            ModelMataKuliah::daftarkan($idMk, $id);
                        } else {
                            ModelMataKuliah::batalDaftar($idMk, $id);
                        }
                    }
                }

                pesanKilat('Data users berhasil diperbarui.');
                alihkan('index.php?halaman=daftar_pengguna');
            }

            // Jika ada galat, refresh terdaftarIds dari POST agar ceklis tetap sesuai pilihan
            $terdaftarIds = array_map('intval', $_POST['matkul'] ?? []);
        }

        require __DIR__ . '/../views/admin/edit_pengguna.php';
    }

    public static function hapusPengguna(): void
    {
        Autentikasi::wajib('admin');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') alihkan('index.php?halaman=daftar_pengguna');
        cekCsrf();
        $id = (int)($_POST['id'] ?? 0);
        if ($id === Autentikasi::id()) { pesanKilat('Tidak bisa hapus akun sendiri.','bahaya'); alihkan('index.php?halaman=daftar_pengguna'); }
        $pg = ModelPengguna::cariBerdasarkanId($id);
        if (!$pg) { pesanKilat('Pengguna tidak ditemukan.','bahaya'); alihkan('index.php?halaman=daftar_pengguna'); }
        ModelPengguna::hapus($id);
        pesanKilat("Pengguna \"{$pg['name']}\" berhasil dihapus.");
        alihkan('index.php?halaman=daftar_pengguna');
    }

    // ── Kelola Mata Kuliah ────────────────────────────────────
    public static function buatMataKuliah(): void
    {
        Autentikasi::wajib('admin');
        $galat  = [];
        $lama   = [];
        $dosens = ModelPengguna::ambilBerdasarkanPeran('dosen');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            cekCsrf();
            $lama    = $_POST;
            $kode    = strtoupper(trim($_POST['code']    ?? ''));
            $judul   = trim($_POST['title']   ?? '');
            $idDosen = (int)($_POST['dosen_id'] ?? 0);
            $sks     = (int)($_POST['credits']     ?? 0);

            if (!$kode)                                              $galat[] = 'Kode mata kuliah wajib diisi.';
            elseif (!preg_match('/^[A-Z0-9\-\.]{2,10}$/', $kode))   $galat[] = 'Kode hanya huruf kapital, angka, strip, atau titik (2–10 karakter).';
            if (!$judul)                                             $galat[] = 'Nama mata kuliah wajib diisi.';
            elseif (mb_strlen($judul) < 3)                           $galat[] = 'Nama mata kuliah minimal 3 karakter.';
            if (!$idDosen)                                           $galat[] = 'Dosen pengampu wajib dipilih.';
            if ($sks < 1 || $sks > 6)                               $galat[] = 'SKS harus antara 1 sampai 6.';

            // Cek duplikat kode sebelum INSERT untuk error yang ramah users
            if (empty($galat) && BasisData::ambilSatu('SELECT id FROM courses WHERE kode=?', [$kode])) {
                $galat[] = 'Kode mata kuliah "' . $kode . '" sudah digunakan. Gunakan kode lain.';
            }

            if (empty($galat)) {
                ModelMataKuliah::buat([
                    'code'=>$kode,'title'=>$judul,'description'=>trim($_POST['description']??''),
                    'category'=>trim($_POST['category']??''),'credits'=>$sks,
                    'semester'=>trim($_POST['semester']??''),'dosen_id'=>$idDosen,
                ]);
                pesanKilat('Mata kuliah berhasil ditambahkan.');
                alihkan('index.php?halaman=courses');
            }
        }
        require __DIR__ . '/../views/admin/buat_mata_kuliah.php';
    }

    public static function editMataKuliah(): void
    {
        Autentikasi::wajib('admin');
        $id  = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
        $mk  = ModelMataKuliah::ambilBerdasarkanId($id);
        if (!$mk) { pesanKilat('Mata kuliah tidak ditemukan.','bahaya'); alihkan('index.php?halaman=courses'); }

        $galat  = [];
        $lama   = [];
        $dosens = ModelPengguna::ambilBerdasarkanPeran('dosen');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            cekCsrf();
            $lama    = $_POST;
            $kode    = strtoupper(trim($_POST['code']    ?? ''));
            $judul   = trim($_POST['title']   ?? '');
            $idDosen = (int)($_POST['dosen_id'] ?? 0);
            $sks     = (int)($_POST['credits']     ?? 0);

            if (!$kode)                                              $galat[] = 'Kode mata kuliah wajib diisi.';
            elseif (!preg_match('/^[A-Z0-9\-\.]{2,10}$/', $kode))   $galat[] = 'Kode hanya huruf kapital, angka, strip, atau titik (2–10 karakter).';
            if (!$judul)                                             $galat[] = 'Nama mata kuliah wajib diisi.';
            elseif (mb_strlen($judul) < 3)                           $galat[] = 'Nama mata kuliah minimal 3 karakter.';
            if (!$idDosen)                                           $galat[] = 'Dosen pengampu wajib dipilih.';
            if ($sks < 1 || $sks > 6)                               $galat[] = 'SKS harus antara 1 sampai 6.';

            // Cek duplikat kode (selain mata kuliah ini sendiri)
            if (empty($galat)) {
                $dup = BasisData::ambilSatu('SELECT id FROM courses WHERE kode=? AND id<>?', [$kode, $id]);
                if ($dup) $galat[] = 'Kode mata kuliah "' . $kode . '" sudah digunakan. Gunakan kode lain.';
            }

            if (empty($galat)) {
                ModelMataKuliah::perbarui($id, [
                    'code'=>$kode,'title'=>$judul,'description'=>trim($_POST['description']??''),
                    'category'=>trim($_POST['category']??''),'credits'=>$sks,
                    'semester'=>trim($_POST['semester']??''),'dosen_id'=>$idDosen,
                ]);
                pesanKilat('Mata kuliah berhasil diperbarui.');
                alihkan('index.php?halaman=courses');
            }
        }
        if (empty($lama)) $lama = $mk;
        require __DIR__ . '/../views/admin/edit_mata_kuliah.php';
    }

    public static function hapusMataKuliah(): void
    {
        Autentikasi::wajib('admin');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') alihkan('index.php?halaman=courses');
        cekCsrf();
        $id = (int)($_POST['id'] ?? 0);
        $mk = ModelMataKuliah::ambilBerdasarkanId($id);
        if (!$mk) { pesanKilat('Mata kuliah tidak ditemukan.','bahaya'); alihkan('index.php?halaman=courses'); }
        ModelMataKuliah::hapus($id);
        pesanKilat("Mata kuliah \"{$mk['title']}\" berhasil dihapus.");
        alihkan('index.php?halaman=courses');
    }

    // ── Pengumuman ────────────────────────────────────────────
    public static function announcements(): void
    {
        Autentikasi::wajib('admin');
        $galat = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            cekCsrf();
            $judul = trim($_POST['title'] ?? '');
            $isi   = trim($_POST['content']   ?? '');
            if (!$judul) $galat[] = 'Judul wajib diisi.';
            if (!$isi)   $galat[] = 'Isi pengumuman wajib diisi.';

            if (empty($galat)) {
                ModelPengumuman::buat(['title'=>$judul,'content'=>$isi,'is_global'=>1,'created_by'=>Autentikasi::id()]);
                alihkan('index.php?halaman=announcements');
            }
        }
        $announcements = ModelPengumuman::ambilGlobal();
        require __DIR__ . '/../views/admin/pengumuman.php';
    }

    public static function hapusPengumuman(): void
    {
        Autentikasi::wajib('admin');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') alihkan('index.php?halaman=announcements');
        cekCsrf();
        ModelPengumuman::hapus((int)($_POST['id'] ?? 0));
        alihkan('index.php?halaman=announcements');
    }

    public static function kelolaPendaftaran(): void
    {
        Autentikasi::hanya('admin');
        $idPengguna = (int)($_GET['id'] ?? 0);
        $users   = ModelPengguna::ambilBerdasarkanId($idPengguna);
        if (!$users || $users['role'] !== 'mahasiswa') {
            pesanKilat('Pengguna tidak ditemukan atau bukan mahasiswa.', 'bahaya');
            alihkan('index.php?halaman=daftar_pengguna');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            cekCsrf();
            $semuaMatkul = ModelMataKuliah::ambilSemua();
            $dipilih     = array_map('intval', $_POST['matkul'] ?? []);
            $semuaId     = array_column($semuaMatkul, 'id');
            foreach ($semuaId as $idMk) {
                if (in_array($idMk, $dipilih, true)) {
                    ModelMataKuliah::daftarkan((int)$idMk, $idPengguna);
                } else {
                    ModelMataKuliah::batalDaftar((int)$idMk, $idPengguna);
                }
            }
            pesanKilat('Pendaftaran mata kuliah berhasil diperbarui.');
            alihkan('index.php?halaman=kelola_pendaftaran&id=' . $idPengguna);
        }

        $semuaMatkul  = ModelMataKuliah::ambilSemua();
        $terdaftarIds = ModelMataKuliah::ambilIdMataKuliahMahasiswa($idPengguna);
        require __DIR__ . '/../views/admin/kelola_pendaftaran.php';
    }
}
