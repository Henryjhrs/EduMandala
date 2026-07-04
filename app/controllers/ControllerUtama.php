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
        if (!$mataKuliah) { pesanKilat('Mata kuliah tidak ditemukan.','bahaya'); alihkan('index.php?halaman=courses'); }

        if ($peran==='mahasiswa' && !ModelMataKuliah::sudahTerdaftar($idMataKuliah,$idPengguna)) {
            http_response_code(403);
            die('<div style="font-family:sans-serif;padding:40px;text-align:center;background:#f4f6fb;color:#1a2236"><h2 style="color:#e63946">⛔ Akses Ditolak</h2><p>Anda tidak terdaftar di mata kuliah ini.</p><a href="index.php?halaman=courses" style="color:#2f6fe0">← Kembali</a></div>');
        }
        if ($peran==='dosen' && (int)$mataKuliah['dosen_id']!==$idPengguna) {
            http_response_code(403);
            die('<div style="font-family:sans-serif;padding:40px;text-align:center;background:#f4f6fb;color:#1a2236"><h2 style="color:#e63946">⛔ Akses Ditolak</h2><p>Anda bukan pengajar mata kuliah ini.</p><a href="index.php?halaman=courses" style="color:#2f6fe0">← Kembali</a></div>');
        }

        $tabAktif   = $_GET['tab'] ?? 'materials';
        $materials     = ModelMateri::ambilBerdasarkanMataKuliah($idMataKuliah);
        $assignments      = ModelTugas::ambilBerdasarkanMataKuliah($idMataKuliah);
        $quizzes       = ModelKuis::ambilBerdasarkanMataKuliah($idMataKuliah);
        $utasForum  = ModelForum::ambilUtasBerdasarkanMataKuliah($idMataKuliah);
        $mahasiswa  = ModelMataKuliah::ambilDaftarMahasiswa($idMataKuliah);
        $announcements = ModelPengumuman::ambilBerdasarkanMataKuliah($idMataKuliah);
        $kilat      = ambilPesanKilat();
        require __DIR__ . '/../views/shared/detail_matkul.php';
    }

    public static function daftarkan(): void
    {
        Autentikasi::wajib('mahasiswa');
        if ($_SERVER['REQUEST_METHOD']!=='POST') alihkan('index.php?halaman=courses');
        cekCsrf();
        $idMataKuliah = (int)($_POST['course_id'] ?? 0);
        if (!$idMataKuliah) alihkan('index.php?halaman=courses');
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
        if ($_SERVER['REQUEST_METHOD']!=='POST') alihkan('index.php?halaman=courses');
        cekCsrf();
        $idMataKuliah = (int)($_POST['course_id'] ?? 0);
        $judul        = trim($_POST['title'] ?? '');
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
            'course_id'=>$idMataKuliah,'title'=>$judul,
            'description'=>trim($_POST['description']??''),
            'type'=>tebakJenisBerkas($namaBerkas),'filename'=>$namaBerkas,
            'file_size'=>formatUkuranBerkas($_FILES['berkas']['size']),'uploaded_by'=>Autentikasi::id(),
        ]);
        pesanKilat('Materi berhasil diunggah.');
        alihkan('index.php?halaman=detail_matkul&id='.$idMataKuliah.'&tab=materi');
    }

    public static function hapus(): void
    {
        Autentikasi::wajib('admin','dosen');
        if ($_SERVER['REQUEST_METHOD']!=='POST') alihkan('index.php?halaman=courses');
        cekCsrf();
        $id = (int)($_POST['id'] ?? 0);
        $mat = ModelMateri::ambilBerdasarkanId($id);
        if ($mat) {
            $jalur = __DIR__.'/../../public/uploads/'.$mat['filename'];
            if (file_exists($jalur)) @unlink($jalur);
            ModelMateri::hapus($id);
        }
        alihkan('index.php?halaman=detail_matkul&id='.($mat['course_id']??0).'&tab=materi');
    }
}

// ════════════════════════════════════════════════════════════
class ControllerTugas
{
    public static function buat(): void
    {
        Autentikasi::wajib('admin','dosen');
        if ($_SERVER['REQUEST_METHOD']!=='POST') alihkan('index.php?halaman=courses');
        cekCsrf();
        $idMataKuliah = (int)($_POST['course_id'] ?? 0);
        $judul        = trim($_POST['title']       ?? '');
        $deskripsi    = trim($_POST['description']   ?? '');
        $batasWaktu   = trim($_POST['deadline'] ?? '');
        $nilaiMaks    = (int)($_POST['max_score'] ?? 100);
        $galat        = [];

        if (!$judul)                        $galat[] = 'Judul assignments wajib diisi.';
        elseif (mb_strlen($judul)<5)        $galat[] = 'Judul assignments minimal 5 karakter.';
        if (!$deskripsi)                    $galat[] = 'Instruksi assignments wajib diisi.';
        elseif (mb_strlen($deskripsi)<10)   $galat[] = 'Instruksi minimal 10 karakter.';
        if (!$batasWaktu)                   $galat[] = 'Batas waktu wajib diisi.';
        elseif (strtotime($batasWaktu)<time()) $galat[] = 'Batas waktu harus di masa mendatang.';
        if ($nilaiMaks<1||$nilaiMaks>1000)  $galat[] = 'Nilai maksimal antara 1 sampai 1000.';

        if (!empty($galat)) { pesanKilat(implode(' ',$galat),'bahaya'); alihkan('index.php?halaman=detail_matkul&id='.$idMataKuliah.'&tab=tugas'); }

        ModelTugas::buat(['course_id'=>$idMataKuliah,'title'=>$judul,'description'=>$deskripsi,'deadline'=>$batasWaktu,'max_score'=>$nilaiMaks,'created_by'=>Autentikasi::id()]);
        pesanKilat('Tugas berhasil dibuat.');
        alihkan('index.php?halaman=detail_matkul&id='.$idMataKuliah.'&tab=tugas');
    }

    public static function detail(): void
    {
        Autentikasi::wajib();
        $id = (int)($_GET['id'] ?? 0);
        $assignments = ModelTugas::ambilBerdasarkanId($id);
        if (!$assignments) alihkan('index.php?halaman=courses');
        $mataKuliah       = ModelMataKuliah::ambilBerdasarkanId($assignments['course_id']);
        $semuaPengumpulan = ModelTugas::ambilSemuaPengumpulan($id);
        $pengumpulanSaya  = ModelTugas::ambilPengumpulanPengguna($id, Autentikasi::id());
        $kilat            = ambilPesanKilat();
        require __DIR__ . '/../views/shared/detail_tugas.php';
    }

    public static function kumpulkan(): void
    {
        Autentikasi::wajib('mahasiswa');
        if ($_SERVER['REQUEST_METHOD']!=='POST') alihkan('index.php?halaman=courses');
        cekCsrf();
        $idTugas = (int)($_POST['assignment_id'] ?? 0);
        $assignments   = ModelTugas::ambilBerdasarkanId($idTugas);
        $galat   = [];

        if (!$assignments) alihkan('index.php?halaman=courses');
        if (sudahLewat($assignments['deadline'])) $galat[] = 'Batas waktu pengumpulan sudah berakhir.';
        if (empty($_FILES['berkas'])||$_FILES['berkas']['error']!==UPLOAD_ERR_OK) $galat[] = 'Berkas assignments wajib diunggah.';
        elseif ($_FILES['berkas']['size']>20*1024*1024) $galat[] = 'Ukuran berkas maksimal 20 MB.';

        if (!empty($galat)) { pesanKilat(implode(' ',$galat),'bahaya'); alihkan('index.php?halaman=detail_tugas&id='.$idTugas); }

        $namaAsli   = basename($_FILES['berkas']['name']);
        $namaBerkas = time().'_'.Autentikasi::id().'_'.bersihkanBerkas($namaAsli);
        move_uploaded_file($_FILES['berkas']['tmp_name'], __DIR__.'/../../public/uploads/'.$namaBerkas);

        ModelTugas::simpanPengumpulan(['assignment_id'=>$idTugas,'user_id'=>Autentikasi::id(),'filename'=>$namaBerkas,'notes'=>trim($_POST['notes']??'')]);
        pesanKilat('Tugas berhasil dikumpulkan.');
        alihkan('index.php?halaman=detail_tugas&id='.$idTugas);
    }

    public static function beriNilai(): void
    {
        Autentikasi::wajib('admin','dosen');
        if ($_SERVER['REQUEST_METHOD']!=='POST') alihkan('index.php?halaman=courses');
        cekCsrf();
        $idPengumpulan = (int)($_POST['id_pengumpulan'] ?? 0);
        $idTugas       = (int)($_POST['assignment_id']       ?? 0);
        $nilai         = (int)($_POST['score']           ?? -1);
        $umpanBalik    = trim($_POST['feedback']      ?? '');
        $assignments = ModelTugas::ambilBerdasarkanId($idTugas);
        if (!$assignments) alihkan('index.php?halaman=courses');
        if ($nilai<0 || $nilai>(int)$assignments['max_score']) {
            pesanKilat("Nilai harus antara 0 sampai {$assignments['max_score']}.","bahaya");
            alihkan('index.php?halaman=detail_tugas&id='.$idTugas);
        }
        ModelTugas::beriNilai($idPengumpulan, $nilai, $umpanBalik);
        pesanKilat('Nilai berhasil disimpan.');
        alihkan('index.php?halaman=detail_tugas&id='.$idTugas);
    }

    public static function hapus(): void
    {
        Autentikasi::wajib('admin','dosen');
        if ($_SERVER['REQUEST_METHOD']!=='POST') alihkan('index.php?halaman=courses');
        cekCsrf();
        $id    = (int)($_POST['id'] ?? 0);
        $assignments = ModelTugas::ambilBerdasarkanId($id);
        ModelTugas::hapus($id);
        alihkan('index.php?halaman=detail_matkul&id='.($assignments['course_id']??0).'&tab=tugas');
    }
}

// ════════════════════════════════════════════════════════════
class ControllerKuis
{
    public static function halamanBuat(): void
    {
        Autentikasi::wajib('admin','dosen');
        $idMataKuliah = (int)($_GET['course_id'] ?? 0);
        $mataKuliah   = ModelMataKuliah::ambilBerdasarkanId($idMataKuliah);
        if (!$mataKuliah) alihkan('index.php?halaman=courses');
        require __DIR__ . '/../views/shared/buat_kuis.php';
    }

    public static function simpan(): void
    {
        Autentikasi::wajib('admin','dosen');
        if ($_SERVER['REQUEST_METHOD']!=='POST') alihkan('index.php?halaman=courses');
        cekCsrf();
        $idMataKuliah  = (int)($_POST['course_id'] ?? 0);
        $judul         = trim($_POST['title']           ?? '');
        $durasiMenit   = (int)($_POST['duration']   ?? 30);
        $maksProbaan   = (int)($_POST['max_attempts'] ?? 1);
        $nilaiKelulusan = (int)($_POST['pass_score'] ?? 60);
        $soal          = $_POST['soal']                  ?? [];
        $galat         = [];

        if (!$judul)                              $galat[] = 'Judul quizzes wajib diisi.';
        if ($durasiMenit<5||$durasiMenit>180)     $galat[] = 'Durasi harus antara 5–180 menit.';
        if ($maksProbaan<1||$maksProbaan>10)      $galat[] = 'Maks percobaan harus antara 1–10.';
        if ($nilaiKelulusan<1||$nilaiKelulusan>100) $galat[] = 'Nilai kelulusan harus antara 1–100.';
        if (empty($soal))                         $galat[] = 'Kuis harus memiliki minimal 1 soal.';

        foreach ($soal as $i => $s) {
            $no = $i+1;
            if (empty(trim($s['question']??''))) $galat[] = "Soal #{$no}: pertanyaan wajib diisi.";
            foreach(['pilihan_a','pilihan_b','pilihan_c','pilihan_d'] as $p)
                if (empty(trim($s[$p]??''))) $galat[] = "Soal #{$no}: semua pilihan wajib diisi.";
            if (!in_array($s['correct_ans']??'',['a','b','c','d'],true)) $galat[] = "Soal #{$no}: kunci jawaban wajib dipilih.";
        }

        if (!empty($galat)) { pesanKilat(implode('<br>',$galat),'bahaya'); alihkan('index.php?halaman=detail_matkul&id='.$idMataKuliah.'&tab=kuis'); }

        $idKuis = ModelKuis::buat(['course_id'=>$idMataKuliah,'title'=>$judul,'description'=>trim($_POST['description']??''),'duration'=>$durasiMenit,'deadline'=>$_POST['deadline']?:null,'max_attempts'=>$maksProbaan,'pass_score'=>$nilaiKelulusan,'created_by'=>Autentikasi::id()]);
        foreach ($soal as $i => $s) {
            ModelKuis::tambahSoal(['quiz_id'=>$idKuis,'question'=>trim($s['question']),'opt_a'=>trim($s['opt_a']),'opt_b'=>trim($s['opt_b']),'opt_c'=>trim($s['opt_c']),'opt_d'=>trim($s['opt_d']),'correct_ans'=>$s['correct_ans'],'order_num'=>$i+1]);
        }
        pesanKilat('Kuis berhasil dibuat.');
        alihkan('index.php?halaman=detail_matkul&id='.$idMataKuliah.'&tab=kuis');
    }

    public static function detail(): void
    {
        Autentikasi::wajib();
        $id = (int)($_GET['id'] ?? 0);
        $quizzes = ModelKuis::ambilBerdasarkanId($id);
        if (!$quizzes) alihkan('index.php?halaman=courses');
        $soal           = ModelKuis::ambilSoal($id);
        $percobaanSaya  = ModelKuis::ambilPercobaanPengguna($id, Autentikasi::id());
        $semuaPercobaan = Autentikasi::peran()!=='mahasiswa' ? ModelKuis::ambilSemuaPercobaan($id) : [];
        $mataKuliah     = ModelMataKuliah::ambilBerdasarkanId($quizzes['course_id']);
        $kilat          = ambilPesanKilat();
        require __DIR__ . '/../views/shared/detail_kuis.php';
    }

    public static function kerjakan(): void
    {
        Autentikasi::wajib('mahasiswa');
        $id    = (int)($_GET['id'] ?? 0);
        $idPg  = Autentikasi::id();
        $quizzes  = ModelKuis::ambilBerdasarkanId($id);
        if (!$quizzes) alihkan('index.php?halaman=courses');
        $soal      = ModelKuis::ambilSoal($id);
        $percobaan = ModelKuis::ambilPercobaanPengguna($id, $idPg);
        $selesai   = array_filter($percobaan, fn($p)=>$p['finished_at']!==null);
        if (count($selesai)>=(int)$quizzes['max_attempts']) { pesanKilat('Jumlah percobaan sudah habis.','bahaya'); alihkan('index.php?halaman=detail_kuis&id='.$id); }
        if ($quizzes['deadline'] && sudahLewat($quizzes['deadline'])) { pesanKilat('Batas waktu kuis sudah berakhir.','bahaya'); alihkan('index.php?halaman=detail_kuis&id='.$id); }
        if (empty($soal)) { pesanKilat('Kuis ini belum memiliki soal.','bahaya'); alihkan('index.php?halaman=detail_kuis&id='.$id); }
        $idPercobaan = ModelKuis::mulaiPercobaan($id, $idPg);
        require __DIR__ . '/../views/shared/kerjakan_kuis.php';
    }

    public static function kirimJawaban(): void
    {
        Autentikasi::wajib('mahasiswa');
        if ($_SERVER['REQUEST_METHOD']!=='POST') alihkan('index.php?halaman=courses');
        $idKuis      = (int)($_POST['quiz_id']      ?? 0);
        $idPercobaan = (int)($_POST['attempt_id'] ?? 0);
        $waktuMulai  = (int)($_POST['waktu_mulai']  ?? time());
        $soal        = ModelKuis::ambilSoal($idKuis);
        $jmlBenar    = 0; $totalSoal = count($soal);
        foreach ($soal as $s) {
            $dipilih = $_POST['soal_'.$s['id']] ?? null;
            $benar   = ($dipilih===$s['correct_ans']);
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
        $quizzes        = ModelKuis::ambilBerdasarkanId($idKuis);
        $soal        = ModelKuis::ambilSoal($idKuis);
        $percobaan   = ModelKuis::ambilPercobaanPengguna($idKuis, Autentikasi::id());
        $hasilIni    = current(array_filter($percobaan, fn($p)=>(int)$p['id']===$idPercobaan));
        if (!$hasilIni) alihkan('index.php?halaman=courses');
        require __DIR__ . '/../views/shared/hasil_kuis.php';
    }

    public static function hapus(): void
    {
        Autentikasi::wajib('admin','dosen');
        if ($_SERVER['REQUEST_METHOD']!=='POST') alihkan('index.php?halaman=courses');
        cekCsrf();
        $id   = (int)($_POST['id'] ?? 0);
        $quizzes = ModelKuis::ambilBerdasarkanId($id);
        ModelKuis::hapus($id);
        alihkan('index.php?halaman=detail_matkul&id='.($quizzes['course_id']??0).'&tab=kuis');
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
            alihkan('index.php?halaman=courses');
        }

        ModelForum::tambahJumlahDilihat($id);
        $balasan    = ModelForum::ambilBalasan($id);
        $mataKuliah = ModelMataKuliah::ambilBerdasarkanId($utas['course_id']);

        // BUG-FIX: null-check mataKuliah agar view tidak crash
        if (!$mataKuliah) {
            pesanKilat('Mata kuliah tidak ditemukan.', 'bahaya');
            alihkan('index.php?halaman=courses');
        }

        $kilat = ambilPesanKilat();
        require __DIR__ . '/../views/shared/utas_forum.php';
    }

    public static function buatUtas(): void
    {
        Autentikasi::wajib();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') alihkan('index.php?halaman=courses');
        cekCsrf();

        $idMataKuliah = (int)($_POST['course_id'] ?? 0);
        $judul        = trim($_POST['title'] ?? '');
        $isi          = trim($_POST['content']   ?? '');

        $galat = [];
        if (!$idMataKuliah)             $galat[] = 'ID mata kuliah tidak valid.';
        if (!$judul || mb_strlen($judul) < 5)  $galat[] = 'Judul diskusi minimal 5 karakter.';
        if (!$isi   || mb_strlen($isi)  < 10)  $galat[] = 'Isi pertanyaan minimal 10 karakter.';

        if (!empty($galat)) {
            pesanKilat(implode(' ', $galat), 'bahaya');
            alihkan('index.php?halaman=detail_matkul&id=' . $idMataKuliah . '&tab=forum');
        }

        ModelForum::buatUtas([
            'course_id' => $idMataKuliah,
            'user_id'   => Autentikasi::id(),
            'title'     => $judul,
            'content'   => $isi,
        ]);

        // BUG-FIX: redirect ke daftar forum (bukan halaman utas) + pesan sukses
        // sehingga thread baru langsung terlihat di list forum
        pesanKilat('Diskusi berhasil dibuat!', 'sukses');
        alihkan('index.php?halaman=detail_matkul&id=' . $idMataKuliah . '&tab=forum');
    }

    public static function tambahBalasan(): void
    {
        Autentikasi::wajib();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') alihkan('index.php?halaman=courses');
        cekCsrf();

        $idUtas = (int)($_POST['thread_id'] ?? 0);
        $isi    = trim($_POST['content'] ?? '');

        if (!$isi || mb_strlen($isi) < 3) {
            pesanKilat('Balasan minimal 3 karakter.', 'bahaya');
            alihkan('index.php?halaman=forum_threads&id=' . $idUtas);
        }

        ModelForum::tambahBalasan(['thread_id' => $idUtas, 'user_id' => Autentikasi::id(), 'content' => $isi]);

        // BUG-FIX: tambah pesan sukses
        pesanKilat('Balasan berhasil ditambahkan.', 'sukses');
        alihkan('index.php?halaman=forum_threads&id=' . $idUtas);
    }

    public static function tandaiTerbaik(): void
    {
        Autentikasi::wajib('admin', 'dosen');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') alihkan('index.php?halaman=courses');
        cekCsrf();

        $idUtas    = (int)($_POST['thread_id']    ?? 0);
        $idBalasan = (int)($_POST['reply_id'] ?? 0);

        ModelForum::tandaiTerbaik($idBalasan, $idUtas);

        // BUG-FIX: tambah pesan sukses
        pesanKilat('Jawaban terbaik berhasil ditandai.', 'sukses');
        alihkan('index.php?halaman=forum_threads&id=' . $idUtas);
    }

    public static function hapusUtas(): void
    {
        Autentikasi::wajib('admin', 'dosen');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') alihkan('index.php?halaman=courses');
        cekCsrf();

        $id   = (int)($_POST['id'] ?? 0);
        $utas = ModelForum::ambilUtasBerdasarkanId($id);
        $idMataKuliah = $utas['course_id'] ?? 0;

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
        $judul        = trim($_POST['title']          ?? '');
        $tanggalMulai = trim($_POST['start_date']  ?? '');
        $tanggalAkhir = trim($_POST['end_date'] ?? '');
        $jenis        = $_POST['event_type']         ?? 'event';
        $galat        = [];

        if (!$judul)         $galat[] = 'Judul acara wajib diisi.';
        if (!$tanggalMulai)  $galat[] = 'Tanggal mulai wajib diisi.';
        elseif (!preg_match('/^\d{4}-\d{2}-\d{2}$/',$tanggalMulai)) $galat[] = 'Format tanggal tidak valid.';
        if ($tanggalAkhir && strtotime($tanggalAkhir)<strtotime($tanggalMulai))
            $galat[] = 'Tanggal selesai tidak boleh sebelum tanggal mulai.';
        if (!in_array($jenis,['exam','holiday','event','other'],true)) $galat[] = 'Jenis acara tidak valid.';

        if (!empty($galat)) { pesanKilat(implode(' ',$galat),'bahaya'); alihkan('index.php?halaman=kalender'); }

        ModelKalender::buat(['title'=>$judul,'description'=>trim($_POST['description']??''),'event_type'=>$jenis,'start_date'=>$tanggalMulai,'end_date'=>$tanggalAkhir?:null,'color'=>$_POST['color']??'#4f8ef0','created_by'=>Autentikasi::id()]);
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
    public static function materials(): void
    {
        Autentikasi::wajib();
        $id  = (int)($_GET['id'] ?? 0);
        $mat = ModelMateri::ambilBerdasarkanId($id);
        if (!$mat) { http_response_code(404); die('<div style="font-family:sans-serif;padding:40px;text-align:center;background:#f4f6fb;color:#1a2236"><h2>📄 Berkas Tidak Ditemukan</h2><a href="javascript:history.back()" style="color:#2f6fe0">← Kembali</a></div>'); }
        if (Autentikasi::adalah('mahasiswa') && !ModelMataKuliah::sudahTerdaftar($mat['course_id'],Autentikasi::id()))
            { http_response_code(403); die('<div style="font-family:sans-serif;padding:40px;text-align:center;background:#f4f6fb;color:#1a2236"><h2 style="color:#e63946">⛔ Akses Ditolak</h2><a href="index.php?halaman=courses" style="color:#2f6fe0">← Kembali</a></div>'); }
        self::kirimBerkas(__DIR__.'/../../public/uploads/'.$mat['filename'], $mat['filename']);
    }

    public static function submissions(): void
    {
        Autentikasi::wajib('admin','dosen');
        $id  = (int)($_GET['id'] ?? 0);
        $pg  = ModelTugas::ambilPengumpulanBerdasarkanId($id);
        if (!$pg) { http_response_code(404); die('Berkas tidak ditemukan.'); }
        self::kirimBerkas(__DIR__.'/../../public/uploads/'.$pg['filename'], $pg['filename']);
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
        $notifications = ModelPemberitahuan::ambilBerdasarkanPengguna($idPengguna);
        require __DIR__ . '/../views/shared/pemberitahuan.php';
    }

    public static function hapus(): void
    {
        Autentikasi::wajib();
        if ($_SERVER['REQUEST_METHOD']!=='POST') alihkan('index.php?halaman=notifications');
        cekCsrf();
        ModelPemberitahuan::hapus((int)($_POST['id']??0));
        alihkan('index.php?halaman=notifications');
    }
}
