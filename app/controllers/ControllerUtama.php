<?php
// app/controllers/ControllerUtama.php
// Berisi: ControllerMataKuliah, ControllerMateri, ControllerTugas,
//         ControllerKuis, ControllerForum, ControllerKalender,
//         ControllerUnduh, ControllerPemberitahuan

require_once __DIR__ . '/../../core/Autentikasi.php';
require_once __DIR__ . '/../../core/fungsi.php';
require_once __DIR__ . '/../models/ModelPengguna.php';
require_once __DIR__ . '/../models/ModelMataKuliah.php';
require_once __DIR__ . '/../models/ModelKonten.php';

// ════════════════════════════════════════════════════════════
class ControllerMataKuliah
{
    public static function daftar(): void
    {
        Autentikasi::wajib();
        $peran = Autentikasi::peran(); $id = Autentikasi::id();
        if ($peran === 'mahasiswa') {
            // Ambil semua matkul + tandai mana yang sudah didaftarkan
            $semua      = ModelMataKuliah::ambilSemua();
            $terdaftar  = array_column(ModelMataKuliah::ambilBerdasarkanMahasiswa($id), 'id');
            $mataKuliah = array_map(function($mk) use ($terdaftar) {
                $mk['sudah_daftar'] = in_array((int)$mk['id'], $terdaftar, true);
                return $mk;
            }, $semua);
        } else {
            $mataKuliah = match($peran) {
                'admin' => ModelMataKuliah::ambilSemua(),
                'dosen' => ModelMataKuliah::ambilBerdasarkanDosen($id),
                default => [],
            };
        }
        require __DIR__ . '/../views/shared/daftar_matkul.php';
    }

    public static function detail(): void
    {
        Autentikasi::wajib();
        $idMataKuliah = (int)($_GET['id'] ?? 0);
        $idPengguna   = Autentikasi::id();
        $peran        = Autentikasi::peran();

        $mataKuliah = ModelMataKuliah::ambilBerdasarkanId($idMataKuliah);
        if (!$mataKuliah) { pesanKilat('Mata kuliah tidak ditemukan.','bahaya'); alihkan('index.php?halaman=mata_kuliah'); }

        if ($peran==='mahasiswa' && !ModelMataKuliah::sudahTerdaftar($idMataKuliah,$idPengguna)) {
            http_response_code(403);
            die('<div style="font-family:sans-serif;padding:40px;text-align:center;background:#f4f6fb;color:#1a2236"><h2 style="color:#e63946">⛔ Akses Ditolak</h2><p>Anda tidak terdaftar di mata kuliah ini.</p><a href="index.php?halaman=mata_kuliah" style="color:#2f6fe0">← Kembali</a></div>');
        }
        if ($peran==='dosen' && (int)$mataKuliah['id_dosen']!==$idPengguna) {
            http_response_code(403);
            die('<div style="font-family:sans-serif;padding:40px;text-align:center;background:#f4f6fb;color:#1a2236"><h2 style="color:#e63946">⛔ Akses Ditolak</h2><p>Anda bukan pengajar mata kuliah ini.</p><a href="index.php?halaman=mata_kuliah" style="color:#2f6fe0">← Kembali</a></div>');
        }

        $tabAktif   = $_GET['tab'] ?? 'materi';
        $materi     = ModelMateri::ambilBerdasarkanMataKuliah($idMataKuliah);
        $tugas      = ModelTugas::ambilBerdasarkanMataKuliah($idMataKuliah);
        $kuis       = ModelKuis::ambilBerdasarkanMataKuliah($idMataKuliah);
        $utasForum  = ModelForum::ambilUtasBerdasarkanMataKuliah($idMataKuliah);
        $mahasiswa  = ModelMataKuliah::ambilDaftarMahasiswa($idMataKuliah);
        $pengumuman = ModelPengumuman::ambilBerdasarkanMataKuliah($idMataKuliah);
        $kilat      = ambilPesanKilat();
        require __DIR__ . '/../views/shared/detail_matkul.php';
    }

    public static function daftarkan(): void
    {
        Autentikasi::wajib('mahasiswa');
        if ($_SERVER['REQUEST_METHOD']!=='POST') alihkan('index.php?halaman=mata_kuliah');
        cekCsrf();
        $idMataKuliah = (int)($_POST['id_mata_kuliah'] ?? 0);
        if (!$idMataKuliah) alihkan('index.php?halaman=mata_kuliah');
        ModelMataKuliah::daftarkan($idMataKuliah, Autentikasi::id());
        alihkan('index.php?halaman=detail_matkul&id='.$idMataKuliah);
    }
}

// ════════════════════════════════════════════════════════════
class ControllerMateri
{
    public static function unggah(): void
    {
        Autentikasi::wajib('admin','dosen');
        if ($_SERVER['REQUEST_METHOD']!=='POST') alihkan('index.php?halaman=mata_kuliah');
        cekCsrf();
        $idMataKuliah = (int)($_POST['id_mata_kuliah'] ?? 0);
        $judul        = trim($_POST['judul'] ?? '');
        $galat        = [];

        if (!$judul)                      $galat[] = 'Judul materi wajib diisi.';
        elseif (mb_strlen($judul) < 3)    $galat[] = 'Judul materi minimal 3 karakter.';
        if (empty($_FILES['berkas']) || $_FILES['berkas']['error']!==UPLOAD_ERR_OK)
            $galat[] = 'Berkas wajib diunggah.';
        else {
            $ekst = strtolower(pathinfo($_FILES['berkas']['name'], PATHINFO_EXTENSION));
            if (!in_array($ekst, ['pdf','doc','docx','ppt','pptx','mp4','avi','mov','zip','rar'], true))
                $galat[] = 'Jenis berkas tidak diizinkan.';
            if ($_FILES['berkas']['size'] > 50*1024*1024)
                $galat[] = 'Ukuran berkas maksimal 50 MB.';
        }

        if (!empty($galat)) {
            pesanKilat(implode(' ', $galat),'bahaya');
            alihkan('index.php?halaman=detail_matkul&id='.$idMataKuliah.'&tab=materi');
        }

        $namaAsli   = basename($_FILES['berkas']['name']);
        $namaBerkas = time().'_'.bersihkanBerkas($namaAsli);
        move_uploaded_file($_FILES['berkas']['tmp_name'], __DIR__.'/../../public/uploads/'.$namaBerkas);

        ModelMateri::buat([
            'id_mata_kuliah'=>$idMataKuliah,'judul'=>$judul,
            'deskripsi'=>trim($_POST['deskripsi']??''),
            'jenis_berkas'=>tebakJenisBerkas($namaBerkas),'nama_berkas'=>$namaBerkas,
            'ukuran_berkas'=>formatUkuranBerkas($_FILES['berkas']['size']),'diunggah_oleh'=>Autentikasi::id(),
        ]);
        pesanKilat('Materi berhasil diunggah.');
        alihkan('index.php?halaman=detail_matkul&id='.$idMataKuliah.'&tab=materi');
    }

    public static function hapus(): void
    {
        Autentikasi::wajib('admin','dosen');
        if ($_SERVER['REQUEST_METHOD']!=='POST') alihkan('index.php?halaman=mata_kuliah');
        cekCsrf();
        $id = (int)($_POST['id'] ?? 0);
        $mat = ModelMateri::ambilBerdasarkanId($id);
        if ($mat) {
            $jalur = __DIR__.'/../../public/uploads/'.$mat['nama_berkas'];
            if (file_exists($jalur)) @unlink($jalur);
            ModelMateri::hapus($id);
        }
        alihkan('index.php?halaman=detail_matkul&id='.($mat['id_mata_kuliah']??0).'&tab=materi');
    }
}

// ════════════════════════════════════════════════════════════
class ControllerTugas
{
    public static function buat(): void
    {
        Autentikasi::wajib('admin','dosen');
        if ($_SERVER['REQUEST_METHOD']!=='POST') alihkan('index.php?halaman=mata_kuliah');
        cekCsrf();
        $idMataKuliah = (int)($_POST['id_mata_kuliah'] ?? 0);
        $judul        = trim($_POST['judul']       ?? '');
        $deskripsi    = trim($_POST['deskripsi']   ?? '');
        $batasWaktu   = trim($_POST['batas_waktu'] ?? '');
        $nilaiMaks    = (int)($_POST['nilai_maksimal'] ?? 100);
        $galat        = [];

        if (!$judul)                        $galat[] = 'Judul tugas wajib diisi.';
        elseif (mb_strlen($judul)<5)        $galat[] = 'Judul tugas minimal 5 karakter.';
        if (!$deskripsi)                    $galat[] = 'Instruksi tugas wajib diisi.';
        elseif (mb_strlen($deskripsi)<10)   $galat[] = 'Instruksi minimal 10 karakter.';
        if (!$batasWaktu)                   $galat[] = 'Batas waktu wajib diisi.';
        elseif (strtotime($batasWaktu)<time()) $galat[] = 'Batas waktu harus di masa mendatang.';
        if ($nilaiMaks<1||$nilaiMaks>1000)  $galat[] = 'Nilai maksimal antara 1 sampai 1000.';

        if (!empty($galat)) { pesanKilat(implode(' ',$galat),'bahaya'); alihkan('index.php?halaman=detail_matkul&id='.$idMataKuliah.'&tab=tugas'); }

        ModelTugas::buat(['id_mata_kuliah'=>$idMataKuliah,'judul'=>$judul,'deskripsi'=>$deskripsi,'batas_waktu'=>$batasWaktu,'nilai_maksimal'=>$nilaiMaks,'dibuat_oleh'=>Autentikasi::id()]);
        pesanKilat('Tugas berhasil dibuat.');
        alihkan('index.php?halaman=detail_matkul&id='.$idMataKuliah.'&tab=tugas');
    }

    public static function detail(): void
    {
        Autentikasi::wajib();
        $id = (int)($_GET['id'] ?? 0);
        $tugas = ModelTugas::ambilBerdasarkanId($id);
        if (!$tugas) alihkan('index.php?halaman=mata_kuliah');
        $mataKuliah       = ModelMataKuliah::ambilBerdasarkanId($tugas['id_mata_kuliah']);
        $semuaPengumpulan = ModelTugas::ambilSemuaPengumpulan($id);
        $pengumpulanSaya  = ModelTugas::ambilPengumpulanPengguna($id, Autentikasi::id());
        $kilat            = ambilPesanKilat();
        require __DIR__ . '/../views/shared/detail_tugas.php';
    }

    public static function kumpulkan(): void
    {
        Autentikasi::wajib('mahasiswa');
        if ($_SERVER['REQUEST_METHOD']!=='POST') alihkan('index.php?halaman=mata_kuliah');
        cekCsrf();
        $idTugas = (int)($_POST['id_tugas'] ?? 0);
        $tugas   = ModelTugas::ambilBerdasarkanId($idTugas);
        $galat   = [];

        if (!$tugas) alihkan('index.php?halaman=mata_kuliah');
        if (sudahLewat($tugas['batas_waktu'])) $galat[] = 'Batas waktu pengumpulan sudah berakhir.';
        if (empty($_FILES['berkas'])||$_FILES['berkas']['error']!==UPLOAD_ERR_OK) $galat[] = 'Berkas tugas wajib diunggah.';
        elseif ($_FILES['berkas']['size']>20*1024*1024) $galat[] = 'Ukuran berkas maksimal 20 MB.';

        if (!empty($galat)) { pesanKilat(implode(' ',$galat),'bahaya'); alihkan('index.php?halaman=detail_tugas&id='.$idTugas); }

        $namaAsli   = basename($_FILES['berkas']['name']);
        $namaBerkas = time().'_'.Autentikasi::id().'_'.bersihkanBerkas($namaAsli);
        move_uploaded_file($_FILES['berkas']['tmp_name'], __DIR__.'/../../public/uploads/'.$namaBerkas);

        ModelTugas::simpanPengumpulan(['id_tugas'=>$idTugas,'id_pengguna'=>Autentikasi::id(),'nama_berkas'=>$namaBerkas,'catatan'=>trim($_POST['catatan']??'')]);
        pesanKilat('Tugas berhasil dikumpulkan.');
        alihkan('index.php?halaman=detail_tugas&id='.$idTugas);
    }

    public static function beriNilai(): void
    {
        Autentikasi::wajib('admin','dosen');
        if ($_SERVER['REQUEST_METHOD']!=='POST') alihkan('index.php?halaman=mata_kuliah');
        cekCsrf();
        $idPengumpulan = (int)($_POST['id_pengumpulan'] ?? 0);
        $idTugas       = (int)($_POST['id_tugas']       ?? 0);
        $nilai         = (int)($_POST['nilai']           ?? -1);
        $umpanBalik    = trim($_POST['umpan_balik']      ?? '');
        $tugas = ModelTugas::ambilBerdasarkanId($idTugas);
        if (!$tugas) alihkan('index.php?halaman=mata_kuliah');
        if ($nilai<0 || $nilai>(int)$tugas['nilai_maksimal']) {
            pesanKilat("Nilai harus antara 0 sampai {$tugas['nilai_maksimal']}.","bahaya");
            alihkan('index.php?halaman=detail_tugas&id='.$idTugas);
        }
        ModelTugas::beriNilai($idPengumpulan, $nilai, $umpanBalik);
        pesanKilat('Nilai berhasil disimpan.');
        alihkan('index.php?halaman=detail_tugas&id='.$idTugas);
    }

    public static function hapus(): void
    {
        Autentikasi::wajib('admin','dosen');
        if ($_SERVER['REQUEST_METHOD']!=='POST') alihkan('index.php?halaman=mata_kuliah');
        cekCsrf();
        $id    = (int)($_POST['id'] ?? 0);
        $tugas = ModelTugas::ambilBerdasarkanId($id);
        ModelTugas::hapus($id);
        alihkan('index.php?halaman=detail_matkul&id='.($tugas['id_mata_kuliah']??0).'&tab=tugas');
    }
}

// ════════════════════════════════════════════════════════════
class ControllerKuis
{
    public static function halamanBuat(): void
    {
        Autentikasi::wajib('admin','dosen');
        $idMataKuliah = (int)($_GET['id_mata_kuliah'] ?? 0);
        $mataKuliah   = ModelMataKuliah::ambilBerdasarkanId($idMataKuliah);
        if (!$mataKuliah) alihkan('index.php?halaman=mata_kuliah');
        require __DIR__ . '/../views/shared/buat_kuis.php';
    }

    public static function simpan(): void
    {
        Autentikasi::wajib('admin','dosen');
        if ($_SERVER['REQUEST_METHOD']!=='POST') alihkan('index.php?halaman=mata_kuliah');
        cekCsrf();
        $idMataKuliah  = (int)($_POST['id_mata_kuliah'] ?? 0);
        $judul         = trim($_POST['judul']           ?? '');
        $durasiMenit   = (int)($_POST['durasi_menit']   ?? 30);
        $maksProbaan   = (int)($_POST['maks_percobaan'] ?? 1);
        $nilaiKelulusan = (int)($_POST['nilai_kelulusan'] ?? 60);
        $soal          = $_POST['soal']                  ?? [];
        $galat         = [];

        if (!$judul)                              $galat[] = 'Judul kuis wajib diisi.';
        if ($durasiMenit<5||$durasiMenit>180)     $galat[] = 'Durasi harus antara 5–180 menit.';
        if ($maksProbaan<1||$maksProbaan>10)      $galat[] = 'Maks percobaan harus antara 1–10.';
        if ($nilaiKelulusan<1||$nilaiKelulusan>100) $galat[] = 'Nilai kelulusan harus antara 1–100.';
        if (empty($soal))                         $galat[] = 'Kuis harus memiliki minimal 1 soal.';

        foreach ($soal as $i => $s) {
            $no = $i+1;
            if (empty(trim($s['pertanyaan']??''))) $galat[] = "Soal #{$no}: pertanyaan wajib diisi.";
            foreach(['pilihan_a','pilihan_b','pilihan_c','pilihan_d'] as $p)
                if (empty(trim($s[$p]??''))) $galat[] = "Soal #{$no}: semua pilihan wajib diisi.";
            if (!in_array($s['kunci_jawaban']??'',['a','b','c','d'],true)) $galat[] = "Soal #{$no}: kunci jawaban wajib dipilih.";
        }

        if (!empty($galat)) { pesanKilat(implode('<br>',$galat),'bahaya'); alihkan('index.php?halaman=detail_matkul&id='.$idMataKuliah.'&tab=kuis'); }

        $idKuis = ModelKuis::buat(['id_mata_kuliah'=>$idMataKuliah,'judul'=>$judul,'deskripsi'=>trim($_POST['deskripsi']??''),'durasi_menit'=>$durasiMenit,'batas_waktu'=>$_POST['batas_waktu']?:null,'maks_percobaan'=>$maksProbaan,'nilai_kelulusan'=>$nilaiKelulusan,'dibuat_oleh'=>Autentikasi::id()]);
        foreach ($soal as $i => $s) {
            ModelKuis::tambahSoal(['id_kuis'=>$idKuis,'pertanyaan'=>trim($s['pertanyaan']),'pilihan_a'=>trim($s['pilihan_a']),'pilihan_b'=>trim($s['pilihan_b']),'pilihan_c'=>trim($s['pilihan_c']),'pilihan_d'=>trim($s['pilihan_d']),'kunci_jawaban'=>$s['kunci_jawaban'],'urutan'=>$i+1]);
        }
        pesanKilat('Kuis berhasil dibuat.');
        alihkan('index.php?halaman=detail_matkul&id='.$idMataKuliah.'&tab=kuis');
    }

    public static function detail(): void
    {
        Autentikasi::wajib();
        $id = (int)($_GET['id'] ?? 0);
        $kuis = ModelKuis::ambilBerdasarkanId($id);
        if (!$kuis) alihkan('index.php?halaman=mata_kuliah');
        $soal           = ModelKuis::ambilSoal($id);
        $percobaanSaya  = ModelKuis::ambilPercobaanPengguna($id, Autentikasi::id());
        $semuaPercobaan = Autentikasi::peran()!=='mahasiswa' ? ModelKuis::ambilSemuaPercobaan($id) : [];
        $mataKuliah     = ModelMataKuliah::ambilBerdasarkanId($kuis['id_mata_kuliah']);
        $kilat          = ambilPesanKilat();
        require __DIR__ . '/../views/shared/detail_kuis.php';
    }

    public static function kerjakan(): void
    {
        Autentikasi::wajib('mahasiswa');
        $id    = (int)($_GET['id'] ?? 0);
        $idPg  = Autentikasi::id();
        $kuis  = ModelKuis::ambilBerdasarkanId($id);
        if (!$kuis) alihkan('index.php?halaman=mata_kuliah');
        $soal      = ModelKuis::ambilSoal($id);
        $percobaan = ModelKuis::ambilPercobaanPengguna($id, $idPg);
        $selesai   = array_filter($percobaan, fn($p)=>$p['diselesaikan_pada']!==null);
        if (count($selesai)>=(int)$kuis['maks_percobaan']) { pesanKilat('Jumlah percobaan sudah habis.','bahaya'); alihkan('index.php?halaman=detail_kuis&id='.$id); }
        if ($kuis['batas_waktu'] && sudahLewat($kuis['batas_waktu'])) { pesanKilat('Batas waktu kuis sudah berakhir.','bahaya'); alihkan('index.php?halaman=detail_kuis&id='.$id); }
        if (empty($soal)) { pesanKilat('Kuis ini belum memiliki soal.','bahaya'); alihkan('index.php?halaman=detail_kuis&id='.$id); }
        $idPercobaan = ModelKuis::mulaiPercobaan($id, $idPg);
        require __DIR__ . '/../views/shared/kerjakan_kuis.php';
    }

    public static function kirimJawaban(): void
    {
        Autentikasi::wajib('mahasiswa');
        if ($_SERVER['REQUEST_METHOD']!=='POST') alihkan('index.php?halaman=mata_kuliah');
        $idKuis      = (int)($_POST['id_kuis']      ?? 0);
        $idPercobaan = (int)($_POST['id_percobaan'] ?? 0);
        $waktuMulai  = (int)($_POST['waktu_mulai']  ?? time());
        $soal        = ModelKuis::ambilSoal($idKuis);
        $jmlBenar    = 0; $totalSoal = count($soal);
        foreach ($soal as $s) {
            $dipilih = $_POST['soal_'.$s['id']] ?? null;
            $benar   = ($dipilih===$s['kunci_jawaban']);
            if ($benar) $jmlBenar++;
            if ($dipilih) ModelKuis::simpanJawaban($idPercobaan, $s['id'], $dipilih, $benar);
        }
        $nilai = $totalSoal>0 ? round(($jmlBenar/$totalSoal)*100, 2) : 0;
        ModelKuis::selesaikanPercobaan($idPercobaan, $nilai, $jmlBenar, $totalSoal, time()-$waktuMulai);
        alihkan('index.php?halaman=hasil_kuis&id='.$idKuis.'&percobaan='.$idPercobaan);
    }

    public static function hasil(): void
    {
        Autentikasi::wajib();
        $idKuis      = (int)($_GET['id']        ?? 0);
        $idPercobaan = (int)($_GET['percobaan'] ?? 0);
        $kuis        = ModelKuis::ambilBerdasarkanId($idKuis);
        $soal        = ModelKuis::ambilSoal($idKuis);
        $percobaan   = ModelKuis::ambilPercobaanPengguna($idKuis, Autentikasi::id());
        $hasilIni    = current(array_filter($percobaan, fn($p)=>(int)$p['id']===$idPercobaan));
        if (!$hasilIni) alihkan('index.php?halaman=mata_kuliah');
        require __DIR__ . '/../views/shared/hasil_kuis.php';
    }

    public static function hapus(): void
    {
        Autentikasi::wajib('admin','dosen');
        if ($_SERVER['REQUEST_METHOD']!=='POST') alihkan('index.php?halaman=mata_kuliah');
        cekCsrf();
        $id   = (int)($_POST['id'] ?? 0);
        $kuis = ModelKuis::ambilBerdasarkanId($id);
        ModelKuis::hapus($id);
        alihkan('index.php?halaman=detail_matkul&id='.($kuis['id_mata_kuliah']??0).'&tab=kuis');
    }
}

// ════════════════════════════════════════════════════════════
class ControllerForum
{
    public static function utas(): void
    {
        Autentikasi::wajib();
        $id   = (int)($_GET['id'] ?? 0);
        $utas = ModelForum::ambilUtasBerdasarkanId($id);

        // BUG-FIX: thread tidak ditemukan → pesan jelas, kembali ke daftar matkul
        if (!$utas) {
            pesanKilat('Diskusi tidak ditemukan.', 'bahaya');
            alihkan('index.php?halaman=mata_kuliah');
        }

        ModelForum::tambahJumlahDilihat($id);
        $balasan    = ModelForum::ambilBalasan($id);
        $mataKuliah = ModelMataKuliah::ambilBerdasarkanId($utas['id_mata_kuliah']);

        // BUG-FIX: null-check mataKuliah agar view tidak crash
        if (!$mataKuliah) {
            pesanKilat('Mata kuliah tidak ditemukan.', 'bahaya');
            alihkan('index.php?halaman=mata_kuliah');
        }

        $kilat = ambilPesanKilat();
        require __DIR__ . '/../views/shared/utas_forum.php';
    }

    public static function buatUtas(): void
    {
        Autentikasi::wajib();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') alihkan('index.php?halaman=mata_kuliah');
        cekCsrf();

        $idMataKuliah = (int)($_POST['id_mata_kuliah'] ?? 0);
        $judul        = trim($_POST['judul'] ?? '');
        $isi          = trim($_POST['isi']   ?? '');

        $galat = [];
        if (!$idMataKuliah)             $galat[] = 'ID mata kuliah tidak valid.';
        if (!$judul || mb_strlen($judul) < 5)  $galat[] = 'Judul diskusi minimal 5 karakter.';
        if (!$isi   || mb_strlen($isi)  < 10)  $galat[] = 'Isi pertanyaan minimal 10 karakter.';

        if (!empty($galat)) {
            pesanKilat(implode(' ', $galat), 'bahaya');
            alihkan('index.php?halaman=detail_matkul&id=' . $idMataKuliah . '&tab=forum');
        }

        ModelForum::buatUtas([
            'id_mata_kuliah' => $idMataKuliah,
            'id_pengguna'    => Autentikasi::id(),
            'judul'          => $judul,
            'isi'            => $isi,
        ]);

        // BUG-FIX: redirect ke daftar forum (bukan halaman utas) + pesan sukses
        // sehingga thread baru langsung terlihat di list forum
        pesanKilat('Diskusi berhasil dibuat!', 'sukses');
        alihkan('index.php?halaman=detail_matkul&id=' . $idMataKuliah . '&tab=forum');
    }

    public static function tambahBalasan(): void
    {
        Autentikasi::wajib();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') alihkan('index.php?halaman=mata_kuliah');
        cekCsrf();

        $idUtas = (int)($_POST['id_utas'] ?? 0);
        $isi    = trim($_POST['isi'] ?? '');

        if (!$isi || mb_strlen($isi) < 3) {
            pesanKilat('Balasan minimal 3 karakter.', 'bahaya');
            alihkan('index.php?halaman=utas_forum&id=' . $idUtas);
        }

        ModelForum::tambahBalasan(['id_utas' => $idUtas, 'id_pengguna' => Autentikasi::id(), 'isi' => $isi]);

        // BUG-FIX: tambah pesan sukses
        pesanKilat('Balasan berhasil ditambahkan.', 'sukses');
        alihkan('index.php?halaman=utas_forum&id=' . $idUtas);
    }

    public static function tandaiTerbaik(): void
    {
        Autentikasi::wajib('admin', 'dosen');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') alihkan('index.php?halaman=mata_kuliah');
        cekCsrf();

        $idUtas    = (int)($_POST['id_utas']    ?? 0);
        $idBalasan = (int)($_POST['id_balasan'] ?? 0);

        ModelForum::tandaiTerbaik($idBalasan, $idUtas);

        // BUG-FIX: tambah pesan sukses
        pesanKilat('Jawaban terbaik berhasil ditandai.', 'sukses');
        alihkan('index.php?halaman=utas_forum&id=' . $idUtas);
    }

    public static function hapusUtas(): void
    {
        Autentikasi::wajib('admin', 'dosen');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') alihkan('index.php?halaman=mata_kuliah');
        cekCsrf();

        $id   = (int)($_POST['id'] ?? 0);
        $utas = ModelForum::ambilUtasBerdasarkanId($id);
        $idMataKuliah = $utas['id_mata_kuliah'] ?? 0;

        ModelForum::hapusUtas($id);

        // BUG-FIX: tambah pesan sukses
        pesanKilat('Diskusi berhasil dihapus.', 'sukses');
        alihkan('index.php?halaman=detail_matkul&id=' . $idMataKuliah . '&tab=forum');
    }
}

// ════════════════════════════════════════════════════════════
class ControllerKalender
{
    public static function tampilkan(): void
    {
        Autentikasi::wajib();
        $acara = ModelKalender::ambilSemua();
        $kilat = ambilPesanKilat();
        require __DIR__ . '/../views/shared/kalender.php';
    }

    public static function tambah(): void
    {
        Autentikasi::wajib('admin');
        if ($_SERVER['REQUEST_METHOD']!=='POST') alihkan('index.php?halaman=kalender');
        cekCsrf();
        $judul        = trim($_POST['judul']          ?? '');
        $tanggalMulai = trim($_POST['tanggal_mulai']  ?? '');
        $tanggalAkhir = trim($_POST['tanggal_selesai'] ?? '');
        $jenis        = $_POST['jenis']               ?? 'acara';
        $galat        = [];

        if (!$judul)         $galat[] = 'Judul acara wajib diisi.';
        if (!$tanggalMulai)  $galat[] = 'Tanggal mulai wajib diisi.';
        elseif (!preg_match('/^\d{4}-\d{2}-\d{2}$/',$tanggalMulai)) $galat[] = 'Format tanggal tidak valid.';
        if ($tanggalAkhir && strtotime($tanggalAkhir)<strtotime($tanggalMulai))
            $galat[] = 'Tanggal selesai tidak boleh sebelum tanggal mulai.';
        if (!in_array($jenis,['ujian','libur','acara','lainnya'],true)) $galat[] = 'Jenis acara tidak valid.';

        if (!empty($galat)) { pesanKilat(implode(' ',$galat),'bahaya'); alihkan('index.php?halaman=kalender'); }

        ModelKalender::buat(['judul'=>$judul,'deskripsi'=>trim($_POST['deskripsi']??''),'jenis'=>$jenis,'tanggal_mulai'=>$tanggalMulai,'tanggal_selesai'=>$tanggalAkhir?:null,'warna'=>$_POST['warna']??'#4f8ef0','dibuat_oleh'=>Autentikasi::id()]);
        pesanKilat('Acara berhasil ditambahkan.');
        alihkan('index.php?halaman=kalender');
    }

    public static function hapus(): void
    {
        Autentikasi::wajib('admin');
        if ($_SERVER['REQUEST_METHOD']!=='POST') alihkan('index.php?halaman=kalender');
        cekCsrf();
        ModelKalender::hapus((int)($_POST['id']??0));
        alihkan('index.php?halaman=kalender');
    }
}

// ════════════════════════════════════════════════════════════
class ControllerUnduh
{
    public static function materi(): void
    {
        Autentikasi::wajib();
        $id  = (int)($_GET['id'] ?? 0);
        $mat = ModelMateri::ambilBerdasarkanId($id);
        if (!$mat) { http_response_code(404); die('<div style="font-family:sans-serif;padding:40px;text-align:center;background:#f4f6fb;color:#1a2236"><h2>📄 Berkas Tidak Ditemukan</h2><a href="javascript:history.back()" style="color:#2f6fe0">← Kembali</a></div>'); }
        if (Autentikasi::adalah('mahasiswa') && !ModelMataKuliah::sudahTerdaftar($mat['id_mata_kuliah'],Autentikasi::id()))
            { http_response_code(403); die('<div style="font-family:sans-serif;padding:40px;text-align:center;background:#f4f6fb;color:#1a2236"><h2 style="color:#e63946">⛔ Akses Ditolak</h2><a href="index.php?halaman=mata_kuliah" style="color:#2f6fe0">← Kembali</a></div>'); }
        self::kirimBerkas(__DIR__.'/../../public/uploads/'.$mat['nama_berkas'], $mat['nama_berkas']);
    }

    public static function pengumpulan(): void
    {
        Autentikasi::wajib('admin','dosen');
        $id  = (int)($_GET['id'] ?? 0);
        $pg  = ModelTugas::ambilPengumpulanBerdasarkanId($id);
        if (!$pg) { http_response_code(404); die('Berkas tidak ditemukan.'); }
        self::kirimBerkas(__DIR__.'/../../public/uploads/'.$pg['nama_berkas'], $pg['nama_berkas']);
    }

    private static function kirimBerkas(string $jalur, string $nama): void
    {
        if (!file_exists($jalur)) {
            $isi = "=== EduMandala — Berkas Demo ===\nNama: {$nama}\nWaktu: ".date('d M Y H:i:s')."\n\nBerkas ini adalah placeholder demo.\n";
            header('Content-Type: text/plain; charset=utf-8');
            header('Content-Disposition: attachment; filename="'.basename($nama).'"');
            echo $isi; exit;
        }
        header('Content-Type: '.tipeMime($nama));
        header('Content-Disposition: attachment; filename="'.basename($nama).'"');
        header('Content-Length: '.filesize($jalur));
        readfile($jalur); exit;
    }
}

// ════════════════════════════════════════════════════════════
class ControllerPemberitahuan
{
    public static function tampilkan(): void
    {
        Autentikasi::wajib();
        $idPengguna    = Autentikasi::id();
        ModelPemberitahuan::tandaiSudahDibaca($idPengguna);
        $pemberitahuan = ModelPemberitahuan::ambilBerdasarkanPengguna($idPengguna);
        require __DIR__ . '/../views/shared/pemberitahuan.php';
    }

    public static function hapus(): void
    {
        Autentikasi::wajib();
        if ($_SERVER['REQUEST_METHOD']!=='POST') alihkan('index.php?halaman=pemberitahuan');
        cekCsrf();
        ModelPemberitahuan::hapus((int)($_POST['id']??0));
        alihkan('index.php?halaman=pemberitahuan');
    }
}
