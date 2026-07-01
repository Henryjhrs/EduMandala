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
    'mata_kuliah'      => ControllerMataKuliah::daftar(),
    'detail_matkul'    => ControllerMataKuliah::detail(),
    'buat_matkul'      => ControllerAdmin::buatMataKuliah(),
    'edit_matkul'      => ControllerAdmin::editMataKuliah(),
    'hapus_matkul'     => ControllerAdmin::hapusMataKuliah(),
    'daftarkan_matkul' => ControllerMataKuliah::daftarkan(),
    'kelola_pendaftaran' => ControllerAdmin::kelolaPendaftaran(),

    // Materi
    'unggah_materi'    => ControllerMateri::unggah(),
    'hapus_materi'     => ControllerMateri::hapus(),
    'unduh_materi'     => ControllerUnduh::materi(),

    // Tugas
    'buat_tugas'       => ControllerTugas::buat(),
    'hapus_tugas'      => ControllerTugas::hapus(),
    'detail_tugas'     => ControllerTugas::detail(),
    'kumpulkan_tugas'  => ControllerTugas::kumpulkan(),
    'beri_nilai'       => ControllerTugas::beriNilai(),
    'unduh_pengumpulan'=> ControllerUnduh::pengumpulan(),

    // Kuis
    'buat_kuis'        => ControllerKuis::halamanBuat(),
    'simpan_kuis'      => ControllerKuis::simpan(),
    'detail_kuis'      => ControllerKuis::detail(),
    'kerjakan_kuis'    => ControllerKuis::kerjakan(),
    'kirim_jawaban'    => ControllerKuis::kirimJawaban(),
    'hasil_kuis'       => ControllerKuis::hasil(),
    'hapus_kuis'       => ControllerKuis::hapus(),

    // Forum
    'utas_forum'       => ControllerForum::utas(),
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
    'pengumuman'       => ControllerAdmin::pengumuman(),
    'hapus_pengumuman' => ControllerAdmin::hapusPengumuman(),

    // Pemberitahuan
    'pemberitahuan'    => ControllerPemberitahuan::tampilkan(),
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
                if ($pg && $pg['nilai']!==null) {
                    $daftar[] = ['label'=>$t['judul'],'nilai'=>(int)$pg['nilai'],'maks'=>(int)$t['nilai_maksimal'],'jenis'=>'tugas'];
                }
            }
            foreach ($kuisList as $k) {
                $pc = array_filter(ModelKuis::ambilPercobaanPengguna($k['id'],Autentikasi::id()), fn($p)=>$p['diselesaikan_pada']!==null);
                if (!empty($pc)) {
                    $daftar[] = ['label'=>$k['judul'],'nilai'=>round((float)max(array_column(array_values($pc),'nilai'))),'maks'=>100,'jenis'=>'kuis'];
                }
            }
            $semuaNilai = array_column($daftar,'nilai');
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
                $hasil['mata_kuliah'] = BasisData::ambilSemua('SELECT id,judul AS nama,kode AS keterangan FROM mata_kuliah WHERE judul LIKE ? OR kode LIKE ? LIMIT 6',[$pola,$pola]);
                $hasil['pengguna']    = BasisData::ambilSemua('SELECT id,nama,surel AS keterangan FROM pengguna WHERE nama LIKE ? OR surel LIKE ? LIMIT 6',[$pola,$pola]);
            } elseif ($peran==='dosen') {
                $hasil['mata_kuliah'] = BasisData::ambilSemua('SELECT id,judul AS nama,kode AS keterangan FROM mata_kuliah WHERE id_dosen=? AND (judul LIKE ? OR kode LIKE ?) LIMIT 6',[$id,$pola,$pola]);
            } else {
                $hasil['mata_kuliah'] = BasisData::ambilSemua('SELECT mk.id,mk.judul AS nama,mk.kode AS keterangan FROM mata_kuliah mk JOIN pendaftaran pd ON mk.id=pd.id_mata_kuliah WHERE pd.id_pengguna=? AND (mk.judul LIKE ? OR mk.kode LIKE ?) LIMIT 6',[$id,$pola,$pola]);
            }
            $hasil['materi'] = BasisData::ambilSemua('SELECT id,judul AS nama,jenis_berkas AS keterangan,id_mata_kuliah FROM materi WHERE judul LIKE ? OR deskripsi LIKE ? LIMIT 6',[$pola,$pola]);
            $hasil['forum']  = BasisData::ambilSemua('SELECT id,judul AS nama,isi AS keterangan,id_mata_kuliah FROM utas_forum WHERE judul LIKE ? OR isi LIKE ? LIMIT 6',[$pola,$pola]);
        }
        $judulHalaman = 'Pencarian'; $halamanAktif = '';
        require __DIR__ . '/app/views/shared/cari.php';
    })(),

    default => ControllerBeranda::tampilkan(),
};
