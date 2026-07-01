<?php
// setup.php — Setup + Re-hash sandi EduMandala
// Jalankan: php setup.php
// Script ini akan:
// 1. Re-hash semua sandi dengan bcrypt (penting jika database masih PLACEHOLDER)
// 2. Isi data demo (mata kuliah, pendaftaran, acara, pengumuman)

declare(strict_types=1);
require_once __DIR__ . '/core/Konfigurasi.php';
require_once __DIR__ . '/core/BasisData.php';
require_once __DIR__ . '/core/Autentikasi.php';
require_once __DIR__ . '/core/fungsi.php';

Konfigurasi::muat(__DIR__ . '/.env');

echo "=== EduMandala — Setup ===\n\n";

// Cek koneksi
try {
    BasisData::sambungkan();
    echo "✅ Koneksi database berhasil.\n";
} catch (Exception $e) {
    die("❌ Koneksi gagal: " . $e->getMessage() . "\nPeriksa pengaturan .env\n");
}

$jmlPg = (int)(BasisData::ambilSatu('SELECT COUNT(*) AS jml FROM pengguna')['jml'] ?? 0);
if ($jmlPg === 0) die("❌ Tabel pengguna kosong. Import database.sql terlebih dahulu.\n");
echo "✅ {$jmlPg} pengguna ditemukan.\n\n";

// ── Hash ulang semua sandi ─────────────────────────────────────
echo "--- Re-hash Sandi ---\n";
$daftarSandi = [
    'admin@edumandala.id' => 'admin123',
    'budi@edumandala.id'  => 'dosen123',
    'siti@edumandala.id'  => 'dosen123',
    'andi@edumandala.id'  => 'mhs123',
    'dewi@edumandala.id'  => 'mhs123',
    'rizky@edumandala.id' => 'mhs123',
];
foreach ($daftarSandi as $surel => $sandi) {
    $hash = Autentikasi::hashSandi($sandi);
    $baris = BasisData::jalankan('UPDATE pengguna SET sandi=? WHERE surel=?', [$hash, $surel]);
    if ($baris > 0) echo "  ✅ {$surel} → di-hash\n";
    else            echo "  ⚠️  {$surel} → tidak ditemukan\n";
}

// ── Mata Kuliah ───────────────────────────────────────────────
echo "\n--- Mata Kuliah ---\n";
$jmlMk = (int)(BasisData::ambilSatu('SELECT COUNT(*) AS jml FROM mata_kuliah')['jml'] ?? 0);
if ($jmlMk === 0) {
    $idBudi = BasisData::ambilSatu("SELECT id FROM pengguna WHERE surel='budi@edumandala.id'")['id'] ?? null;
    $idSiti = BasisData::ambilSatu("SELECT id FROM pengguna WHERE surel='siti@edumandala.id'")['id'] ?? null;
    if ($idBudi && $idSiti) {
        $mk = [
            [$idBudi, 'TI301', 'Pemrograman Web',  'Mempelajari HTML, CSS, JavaScript, PHP dan framework modern.', 'Teknik Informatika', 3, 'Ganjil 2024/2025'],
            [$idBudi, 'TI201', 'Struktur Data',     'Array, linked list, stack, queue, tree, dan graph.', 'Teknik Informatika', 3, 'Ganjil 2024/2025'],
            [$idSiti, 'MA101', 'Kalkulus I',         'Limit, turunan, integral dan aplikasinya.', 'Matematika', 4, 'Ganjil 2024/2025'],
            [$idSiti, 'MA201', 'Aljabar Linear',     'Vektor, matriks, transformasi linear dan nilai eigen.', 'Matematika', 3, 'Ganjil 2024/2025'],
        ];
        foreach ($mk as $m) {
            BasisData::jalankan(
                'INSERT INTO mata_kuliah (id_dosen,kode,judul,deskripsi,kategori,sks,semester) VALUES (?,?,?,?,?,?,?)', $m
            );
        }
        echo "  ✅ " . count($mk) . " mata kuliah dibuat.\n";

        $mhsList  = BasisData::ambilSemua("SELECT id FROM pengguna WHERE peran='mahasiswa'");
        $mkList   = BasisData::ambilSemua('SELECT id FROM mata_kuliah');
        foreach ($mhsList as $mhs)
            foreach ($mkList as $m)
                BasisData::jalankan('INSERT IGNORE INTO pendaftaran (id_mata_kuliah,id_pengguna) VALUES (?,?)', [$m['id'], $mhs['id']]);
        echo "  ✅ " . (count($mhsList) * count($mkList)) . " pendaftaran mahasiswa dibuat.\n";
    }
} else echo "  ℹ️  Sudah ada {$jmlMk} mata kuliah, dilewati.\n";

// ── Acara Kalender ────────────────────────────────────────────
echo "\n--- Acara Kalender ---\n";
$jmlAcara = (int)(BasisData::ambilSatu('SELECT COUNT(*) AS jml FROM acara_kalender')['jml'] ?? 0);
if ($jmlAcara === 0) {
    $idAdmin = BasisData::ambilSatu("SELECT id FROM pengguna WHERE peran='admin'")['id'] ?? null;
    if ($idAdmin) {
        $acara = [
            [$idAdmin, 'Ujian Tengah Semester', 'UTS Ganjil 2024/2025',                   'ujian', '2024-11-04', '2024-11-08', '#f05050'],
            [$idAdmin, 'Libur Hari Pahlawan',   'Libur nasional 10 November',              'libur', '2024-11-10', null,         '#12dda0'],
            [$idAdmin, 'Ujian Akhir Semester',  'UAS Ganjil 2024/2025',                   'ujian', '2025-01-06', '2025-01-10', '#f05050'],
            [$idAdmin, 'Wisuda 2024',            'Upacara wisuda sarjana dan pascasarjana', 'acara', '2025-02-15', null,         '#4f8ef0'],
        ];
        foreach ($acara as $a)
            BasisData::jalankan('INSERT INTO acara_kalender (dibuat_oleh,judul,deskripsi,jenis,tanggal_mulai,tanggal_selesai,warna) VALUES (?,?,?,?,?,?,?)', $a);
        echo "  ✅ " . count($acara) . " acara dibuat.\n";
    }
} else echo "  ℹ️  Sudah ada {$jmlAcara} acara, dilewati.\n";

// ── Pengumuman ────────────────────────────────────────────────
echo "\n--- Pengumuman ---\n";
$jmlPng = (int)(BasisData::ambilSatu('SELECT COUNT(*) AS jml FROM pengumuman')['jml'] ?? 0);
if ($jmlPng === 0) {
    $idAdmin = BasisData::ambilSatu("SELECT id FROM pengguna WHERE peran='admin'")['id'] ?? null;
    if ($idAdmin) {
        BasisData::jalankan('INSERT INTO pengumuman (judul,isi,global,dibuat_oleh) VALUES (?,?,1,?)',
            ['Selamat Datang di EduMandala', 'Platform e-learning siap digunakan. Silakan eksplorasi semua fitur yang tersedia.', $idAdmin]);
        BasisData::jalankan('INSERT INTO pengumuman (judul,isi,global,dibuat_oleh) VALUES (?,?,1,?)',
            ['Jadwal UTS Semester Ganjil', 'UTS dilaksanakan 4–8 November 2024. Harap persiapkan diri dengan baik.', $idAdmin]);
        echo "  ✅ 2 pengumuman global dibuat.\n";
    }
} else echo "  ℹ️  Sudah ada {$jmlPng} pengumuman, dilewati.\n";

echo "\n=== Setup Selesai! ===\n";
echo "\nAkun login:\n";
echo "  admin@edumandala.id  /  admin123  (⚙️  Admin)\n";
echo "  budi@edumandala.id   /  dosen123  (👨‍🏫 Dosen)\n";
echo "  siti@edumandala.id   /  dosen123  (👩‍🏫 Dosen)\n";
echo "  andi@edumandala.id   /  mhs123    (🎓 Mahasiswa)\n";
echo "  dewi@edumandala.id   /  mhs123    (🎓 Mahasiswa)\n";
echo "  rizky@edumandala.id  /  mhs123    (🎓 Mahasiswa)\n";
echo "\nJalankan server: php -S localhost:8000\n";
echo "Buka browser  : http://localhost:8000\n\n";
