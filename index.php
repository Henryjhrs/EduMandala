<?php
// index.php — Pengendali Depan EduMandala
// Nama folder/file: Inggris boleh | Nama kelas/fungsi/variabel: Indonesia

declare(strict_types=1);

session_start();

require_once __DIR__ . '/core/Konfigurasi.php';
require_once __DIR__ . '/core/BasisData.php';
require_once __DIR__ . '/core/Autentikasi.php';
require_once __DIR__ . '/core/fungsi.php';

Konfigurasi::muat(__DIR__ . '/.env');

require_once __DIR__ . '/app/models/ModelPengguna.php';
require_once __DIR__ . '/app/models/ModelMataKuliah.php';
require_once __DIR__ . '/app/models/ModelKonten.php';

require_once __DIR__ . '/app/controllers/ControllerAuth.php';
require_once __DIR__ . '/app/controllers/ControllerBeranda.php';
require_once __DIR__ . '/app/controllers/ControllerAdmin.php';
require_once __DIR__ . '/app/controllers/ControllerUtama.php';

// ── Variabel bersama (dipakai semua tampilan) ─────────────────
if (Autentikasi::sudahMasuk()) {
    $peran         = Autentikasi::peran();
    $idPengguna    = Autentikasi::id();
    $namaPengguna  = $_SESSION['nama']   ?? '';
    $avatar        = $_SESSION['avatar'] ?? '??';
    $halamanAktif  = $_GET['halaman']    ?? 'beranda';
    $labelPeran    = match($peran) {
        'admin'     => '⚙️ Administrator',
        'dosen'     => '👨‍🏫 Dosen',
        'mahasiswa' => '🎓 Mahasiswa',
        default     => $peran,
    };
    try {
        $jmlBelumDibaca = ModelPemberitahuan::hitungBelumDibaca($idPengguna);
    } catch (Exception) {
        $jmlBelumDibaca = 0;
    }
}

// ── Pengarahan ────────────────────────────────────────────────
$halaman = $_GET['halaman'] ?? 'masuk';

// Halaman publik
if (in_array($halaman, ['masuk','keluar'], true)) {
    match($halaman) {
        'masuk'  => ($_SERVER['REQUEST_METHOD']==='POST'
                       ? ControllerAuth::prosesLogin()
                       : ControllerAuth::halamanMasuk()),
        'keluar' => ControllerAuth::keluar(),
    };
    exit;
}

// Semua halaman lain wajib login
if (!Autentikasi::sudahMasuk()) {
    alihkan('index.php?halaman=masuk');
}

match($halaman) {
    // Beranda
    'beranda'          => ControllerBeranda::tampilkan(),

    // Mata Kuliah
    'courses'      => ControllerMataKuliah::daftar(),
    'detail_matkul'    => ControllerMataKuliah::detail(),
    'buat_matkul'      => ControllerAdmin::buatMataKuliah(),
    'edit_matkul'      => ControllerAdmin::editMataKuliah(),
    'hapus_matkul'     => ControllerAdmin::hapusMataKuliah(),
    'daftarkan_matkul' => ControllerMataKuliah::daftarkan(),
    'kelola_pendaftaran' => ControllerAdmin::kelolaPendaftaran(),

    // Materi
    'unggah_materi'    => ControllerMateri::unggah(),
    'hapus_materi'     => ControllerMateri::hapus(),
    'unduh_materi'     => ControllerUnduh::materials(),

    // Tugas
    'buat_tugas'       => ControllerTugas::buat(),
    'hapus_tugas'      => ControllerTugas::hapus(),
    'detail_tugas'     => ControllerTugas::detail(),
    'kumpulkan_tugas'  => ControllerTugas::kumpulkan(),
    'beri_nilai'       => ControllerTugas::beriNilai(),
    'unduh_pengumpulan'=> ControllerUnduh::submissions(),

    // Kuis
    'buat_kuis'        => ControllerKuis::halamanBuat(),
    'simpan_kuis'      => ControllerKuis::simpan(),
    'detail_kuis'      => ControllerKuis::detail(),
    'kerjakan_kuis'    => ControllerKuis::kerjakan(),
    'kirim_jawaban'    => ControllerKuis::kirimJawaban(),
    'hasil_kuis'       => ControllerKuis::hasil(),
    'hapus_kuis'       => ControllerKuis::hapus(),

    // Forum
    'forum_threads'       => ControllerForum::utas(),
    'buat_utas'        => ControllerForum::buatUtas(),
    'balas_utas'       => ControllerForum::tambahBalasan(),
    'tandai_terbaik'   => ControllerForum::tandaiTerbaik(),
    'hapus_utas'       => ControllerForum::hapusUtas(),

    // Kalender
    'kalender'         => ControllerKalender::tampilkan(),
    'tambah_acara'     => ControllerKalender::tambah(),
    'hapus_acara'      => ControllerKalender::hapus(),

    // Admin — Pengguna
    'daftar_pengguna'  => ControllerAdmin::daftarPengguna(),
    'buat_pengguna'    => ControllerAdmin::buatPengguna(),
    'edit_pengguna'    => ControllerAdmin::editPengguna(),
    'hapus_pengguna'   => ControllerAdmin::hapusPengguna(),

    // Admin — Pengumuman
    'announcements'       => ControllerAdmin::announcements(),
    'hapus_pengumuman' => ControllerAdmin::hapusPengumuman(),

    // Pemberitahuan
    'notifications'    => ControllerPemberitahuan::tampilkan(),
    'hapus_pemberitahuan'=> ControllerPemberitahuan::hapus(),

    // Nilai Mahasiswa
    'nilai_saya'       => (function(): void {
        Autentikasi::wajib('mahasiswa');
        $mataKuliahList = ModelMataKuliah::ambilBerdasarkanMahasiswa(Autentikasi::id());
        $dataNilai      = [];
        foreach ($mataKuliahList as $mk) {
            $tugasList = ModelTugas::ambilBerdasarkanMataKuliah($mk['id']);
            $kuisList  = ModelKuis::ambilBerdasarkanMataKuliah($mk['id']);
            $daftar    = [];
            foreach ($tugasList as $t) {
                $pg = ModelTugas::ambilPengumpulanPengguna($t['id'], Autentikasi::id());
                if ($pg && $pg['score']!==null) {
                    $daftar[] = ['label'=>$t['title'],'score'=>(int)$pg['score'],'maks'=>(int)$t['max_score'],'jenis'=>'tugas'];
                }
            }
            foreach ($kuisList as $k) {
                $pc = array_filter(ModelKuis::ambilPercobaanPengguna($k['id'],Autentikasi::id()), fn($p)=>$p['finished_at']!==null);
                if (!empty($pc)) {
                    $daftar[] = ['label'=>$k['title'],'score'=>round((float)max(array_column(array_values($pc),'score'))),'maks'=>100,'jenis'=>'kuis'];
                }
            }
            $semuaNilai = array_column($daftar,'score');
            $dataNilai[] = ['mata_kuliah'=>$mk,'daftar'=>$daftar,'rata_rata'=>!empty($semuaNilai)?round(array_sum($semuaNilai)/count($semuaNilai),1):null];
        }
        $judulHalaman = 'Nilai Saya'; $halamanAktif = 'nilai_saya';
        require __DIR__ . '/app/views/student/nilai.php';
    })(),

    // Pencarian
    'cari'             => (function(): void {
        $kataCari = trim($_GET['q'] ?? '');
        $hasil    = [];
        if (mb_strlen($kataCari) >= 2) {
            $pola = '%'.$kataCari.'%';
            $peran = Autentikasi::peran(); $id = Autentikasi::id();
            if ($peran==='admin') {
                $hasil['courses'] = BasisData::ambilSemua('SELECT id,title AS nama,code AS keterangan FROM courses WHERE title LIKE ? OR code LIKE ? LIMIT 6',[$pola,$pola]);
                $hasil['users']    = BasisData::ambilSemua('SELECT id,name AS nama,email AS keterangan FROM users WHERE name LIKE ? OR email LIKE ? LIMIT 6',[$pola,$pola]);
            } elseif ($peran==='dosen') {
                $hasil['courses'] = BasisData::ambilSemua('SELECT id,title AS nama,code AS keterangan FROM courses WHERE dosen_id=? AND (title LIKE ? OR code LIKE ?) LIMIT 6',[$id,$pola,$pola]);
            } else {
                $hasil['courses'] = BasisData::ambilSemua('SELECT mk.id,mk.title AS nama,mk.code AS keterangan FROM courses mk JOIN enrollments pd ON mk.id=pd.course_id WHERE pd.user_id=? AND (mk.title LIKE ? OR mk.code LIKE ?) LIMIT 6',[$id,$pola,$pola]);
            }
            $hasil['materials'] = BasisData::ambilSemua('SELECT id,title AS nama,type AS keterangan,course_id FROM materials WHERE title LIKE ? OR description LIKE ? LIMIT 6',[$pola,$pola]);
            $hasil['forum']  = BasisData::ambilSemua('SELECT id,title AS nama,content AS keterangan,course_id FROM forum_threads WHERE title LIKE ? OR content LIKE ? LIMIT 6',[$pola,$pola]);
        }
        $judulHalaman = 'Pencarian'; $halamanAktif = '';
        require __DIR__ . '/app/views/shared/cari.php';
    })(),

    default => ControllerBeranda::tampilkan(),
};
