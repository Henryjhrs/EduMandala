<?php
// app/models/ModelKonten.php
// Berisi: ModelMateri, ModelTugas, ModelKuis,
//         ModelForum, ModelPengumuman, ModelKalender, ModelPemberitahuan

require_once __DIR__ . '/../../core/BasisData.php';

class ModelMateri
{
    public static function ambilBerdasarkanMataKuliah(int $idMataKuliah): array
    {
        return BasisData::ambilSemua(
            'SELECT m.*,p.nama AS nama_pengunggah FROM materi m
             JOIN pengguna p ON m.diunggah_oleh=p.id
             WHERE m.id_mata_kuliah=? ORDER BY m.urutan,m.dibuat_pada', [$idMataKuliah]
        );
    }

    public static function ambilBerdasarkanId(int $id): ?array
    {
        return BasisData::ambilSatu('SELECT * FROM materi WHERE id=?', [$id]);
    }

    public static function buat(array $data): int
    {
        return BasisData::jalankan(
            'INSERT INTO materi (id_mata_kuliah,judul,deskripsi,jenis_berkas,nama_berkas,ukuran_berkas,diunggah_oleh) VALUES (?,?,?,?,?,?,?)',
            [$data['id_mata_kuliah'], trim($data['judul']), trim($data['deskripsi']??''),
             $data['jenis_berkas'], $data['nama_berkas'], $data['ukuran_berkas'], $data['diunggah_oleh']]
        );
    }

    public static function hapus(int $id): void { BasisData::jalankan('DELETE FROM materi WHERE id=?', [$id]); }

    public static function hitung(): int
    {
        $b = BasisData::ambilSatu('SELECT COUNT(*) AS jml FROM materi');
        return (int)($b['jml'] ?? 0);
    }
}

class ModelTugas
{
    public static function ambilBerdasarkanMataKuliah(int $idMataKuliah): array
    {
        return BasisData::ambilSemua(
            'SELECT t.*,
             (SELECT COUNT(*) FROM pengumpulan WHERE id_tugas=t.id) AS jumlah_dikumpulkan,
             (SELECT COUNT(*) FROM pengumpulan WHERE id_tugas=t.id AND nilai IS NOT NULL) AS jumlah_dinilai
             FROM tugas t WHERE t.id_mata_kuliah=? ORDER BY t.batas_waktu', [$idMataKuliah]
        );
    }

    public static function ambilBerdasarkanId(int $id): ?array
    {
        return BasisData::ambilSatu('SELECT * FROM tugas WHERE id=?', [$id]);
    }

    public static function ambilSemuaPengumpulan(int $idTugas): array
    {
        return BasisData::ambilSemua(
            'SELECT pg.*,p.nama,p.nomor_id FROM pengumpulan pg JOIN pengguna p ON pg.id_pengguna=p.id
             WHERE pg.id_tugas=? ORDER BY pg.dikumpulkan_pada', [$idTugas]
        );
    }

    public static function ambilPengumpulanPengguna(int $idTugas, int $idPengguna): ?array
    {
        return BasisData::ambilSatu(
            'SELECT * FROM pengumpulan WHERE id_tugas=? AND id_pengguna=?', [$idTugas, $idPengguna]
        );
    }

    public static function ambilPengumpulanBerdasarkanId(int $id): ?array
    {
        return BasisData::ambilSatu('SELECT * FROM pengumpulan WHERE id=?', [$id]);
    }

    public static function simpanPengumpulan(array $data): void
    {
        BasisData::jalankan(
            'INSERT INTO pengumpulan (id_tugas,id_pengguna,nama_berkas,catatan) VALUES (?,?,?,?)
             ON DUPLICATE KEY UPDATE nama_berkas=VALUES(nama_berkas),catatan=VALUES(catatan),dikumpulkan_pada=NOW()',
            [$data['id_tugas'], $data['id_pengguna'], $data['nama_berkas'], $data['catatan']??null]
        );
    }

    public static function beriNilai(int $idPengumpulan, int $nilai, string $umpanBalik): void
    {
        BasisData::jalankan(
            'UPDATE pengumpulan SET nilai=?,umpan_balik=?,dinilai_pada=NOW() WHERE id=?',
            [$nilai, $umpanBalik, $idPengumpulan]
        );
    }

    public static function buat(array $data): int
    {
        return BasisData::jalankan(
            'INSERT INTO tugas (id_mata_kuliah,judul,deskripsi,batas_waktu,nilai_maksimal,dibuat_oleh) VALUES (?,?,?,?,?,?)',
            [$data['id_mata_kuliah'], trim($data['judul']), trim($data['deskripsi']),
             $data['batas_waktu'], (int)($data['nilai_maksimal']??100), $data['dibuat_oleh']]
        );
    }

    public static function hapus(int $id): void { BasisData::jalankan('DELETE FROM tugas WHERE id=?', [$id]); }
}

class ModelKuis
{
    public static function ambilBerdasarkanMataKuliah(int $idMataKuliah): array
    {
        return BasisData::ambilSemua(
            'SELECT k.*,
             (SELECT COUNT(*) FROM soal_kuis WHERE id_kuis=k.id) AS jumlah_soal,
             (SELECT COUNT(DISTINCT id_pengguna) FROM percobaan_kuis WHERE id_kuis=k.id AND diselesaikan_pada IS NOT NULL) AS jumlah_peserta
             FROM kuis k WHERE k.id_mata_kuliah=? ORDER BY k.dibuat_pada', [$idMataKuliah]
        );
    }

    public static function ambilBerdasarkanId(int $id): ?array
    {
        return BasisData::ambilSatu('SELECT * FROM kuis WHERE id=?', [$id]);
    }

    public static function ambilSoal(int $idKuis): array
    {
        return BasisData::ambilSemua('SELECT * FROM soal_kuis WHERE id_kuis=? ORDER BY urutan', [$idKuis]);
    }

    public static function ambilPercobaanPengguna(int $idKuis, int $idPengguna): array
    {
        return BasisData::ambilSemua(
            'SELECT * FROM percobaan_kuis WHERE id_kuis=? AND id_pengguna=? ORDER BY dimulai_pada',
            [$idKuis, $idPengguna]
        );
    }

    public static function ambilSemuaPercobaan(int $idKuis): array
    {
        return BasisData::ambilSemua(
            'SELECT pk.*,p.nama,p.nomor_id FROM percobaan_kuis pk JOIN pengguna p ON pk.id_pengguna=p.id
             WHERE pk.id_kuis=? AND pk.diselesaikan_pada IS NOT NULL ORDER BY pk.nilai DESC', [$idKuis]
        );
    }

    public static function mulaiPercobaan(int $idKuis, int $idPengguna): int
    {
        return BasisData::jalankan(
            'INSERT INTO percobaan_kuis (id_kuis,id_pengguna) VALUES (?,?)', [$idKuis, $idPengguna]
        );
    }

    public static function selesaikanPercobaan(int $id, float $nilai, int $jmlBenar, int $totalSoal, int $durasiDetik): void
    {
        BasisData::jalankan(
            'UPDATE percobaan_kuis SET nilai=?,jumlah_benar=?,total_soal=?,durasi_detik=?,diselesaikan_pada=NOW() WHERE id=?',
            [$nilai, $jmlBenar, $totalSoal, $durasiDetik, $id]
        );
    }

    public static function simpanJawaban(int $idPercobaan, int $idSoal, string $jawaban, bool $benar): void
    {
        BasisData::jalankan(
            'INSERT INTO jawaban_percobaan (id_percobaan,id_soal,jawaban_dipilih,benar) VALUES (?,?,?,?)',
            [$idPercobaan, $idSoal, $jawaban, (int)$benar]
        );
    }

    public static function buat(array $data): int
    {
        return BasisData::jalankan(
            'INSERT INTO kuis (id_mata_kuliah,judul,deskripsi,durasi_menit,batas_waktu,maks_percobaan,nilai_kelulusan,dibuat_oleh) VALUES (?,?,?,?,?,?,?,?)',
            [$data['id_mata_kuliah'], trim($data['judul']), trim($data['deskripsi']??''),
             (int)($data['durasi_menit']??30), $data['batas_waktu']?:null,
             (int)($data['maks_percobaan']??1), (int)($data['nilai_kelulusan']??60), $data['dibuat_oleh']]
        );
    }

    public static function tambahSoal(array $data): void
    {
        BasisData::jalankan(
            'INSERT INTO soal_kuis (id_kuis,pertanyaan,pilihan_a,pilihan_b,pilihan_c,pilihan_d,kunci_jawaban,urutan) VALUES (?,?,?,?,?,?,?,?)',
            [$data['id_kuis'], trim($data['pertanyaan']), trim($data['pilihan_a']),
             trim($data['pilihan_b']), trim($data['pilihan_c']), trim($data['pilihan_d']),
             $data['kunci_jawaban'], $data['urutan']??0]
        );
    }

    public static function hapus(int $id): void { BasisData::jalankan('DELETE FROM kuis WHERE id=?', [$id]); }

    public static function hitung(): int
    {
        $b = BasisData::ambilSatu('SELECT COUNT(*) AS jml FROM kuis');
        return (int)($b['jml'] ?? 0);
    }
}

class ModelForum
{
    public static function ambilUtasBerdasarkanMataKuliah(int $idMataKuliah): array
    {
        return BasisData::ambilSemua(
            'SELECT uf.*,p.nama AS nama_penulis,p.avatar,p.peran AS peran_penulis,
             (SELECT COUNT(*) FROM balasan_forum WHERE id_utas=uf.id) AS jumlah_balasan
             FROM utas_forum uf JOIN pengguna p ON uf.id_pengguna=p.id
             WHERE uf.id_mata_kuliah=? ORDER BY uf.disematkan DESC,uf.diperbarui_pada DESC', [$idMataKuliah]
        );
    }

    public static function ambilUtasBerdasarkanId(int $id): ?array
    {
        return BasisData::ambilSatu(
            'SELECT uf.*,p.nama AS nama_penulis,p.avatar,p.peran AS peran_penulis
             FROM utas_forum uf JOIN pengguna p ON uf.id_pengguna=p.id WHERE uf.id=?', [$id]
        );
    }

    public static function ambilBalasan(int $idUtas): array
    {
        return BasisData::ambilSemua(
            'SELECT bf.*,p.nama AS nama_penulis,p.avatar,p.peran AS peran_penulis
             FROM balasan_forum bf JOIN pengguna p ON bf.id_pengguna=p.id
             WHERE bf.id_utas=? ORDER BY bf.dibuat_pada', [$idUtas]
        );
    }

    public static function buatUtas(array $data): int
    {
        return BasisData::jalankan(
            'INSERT INTO utas_forum (id_mata_kuliah,id_pengguna,judul,isi) VALUES (?,?,?,?)',
            [$data['id_mata_kuliah'], $data['id_pengguna'], trim($data['judul']), trim($data['isi'])]
        );
    }

    public static function tambahBalasan(array $data): void
    {
        BasisData::jalankan(
            'INSERT INTO balasan_forum (id_utas,id_pengguna,isi) VALUES (?,?,?)',
            [$data['id_utas'], $data['id_pengguna'], trim($data['isi'])]
        );
        BasisData::jalankan('UPDATE utas_forum SET diperbarui_pada=NOW() WHERE id=?', [$data['id_utas']]);
    }

    public static function tandaiTerbaik(int $idBalasan, int $idUtas): void
    {
        BasisData::jalankan('UPDATE balasan_forum SET jawaban_terbaik=0 WHERE id_utas=?', [$idUtas]);
        BasisData::jalankan('UPDATE balasan_forum SET jawaban_terbaik=1 WHERE id=?', [$idBalasan]);
    }

    public static function tambahJumlahDilihat(int $id): void
    {
        BasisData::jalankan('UPDATE utas_forum SET jumlah_dilihat=jumlah_dilihat+1 WHERE id=?', [$id]);
    }

    public static function hapusUtas(int $id): void { BasisData::jalankan('DELETE FROM utas_forum WHERE id=?', [$id]); }
}

class ModelPengumuman
{
    public static function ambilGlobal(): array
    {
        return BasisData::ambilSemua(
            'SELECT pg.*,p.nama AS nama_pembuat FROM pengumuman pg JOIN pengguna p ON pg.dibuat_oleh=p.id
             WHERE pg.global=1 ORDER BY pg.dibuat_pada DESC LIMIT 10'
        );
    }

    public static function ambilBerdasarkanMataKuliah(int $idMataKuliah): array
    {
        return BasisData::ambilSemua(
            'SELECT pg.*,p.nama AS nama_pembuat FROM pengumuman pg JOIN pengguna p ON pg.dibuat_oleh=p.id
             WHERE pg.id_mata_kuliah=? ORDER BY pg.dibuat_pada DESC', [$idMataKuliah]
        );
    }

    public static function buat(array $data): void
    {
        BasisData::jalankan(
            'INSERT INTO pengumuman (judul,isi,id_mata_kuliah,global,dibuat_oleh) VALUES (?,?,?,?,?)',
            [trim($data['judul']), trim($data['isi']), $data['id_mata_kuliah']??null, $data['global']??0, $data['dibuat_oleh']]
        );
    }

    public static function hapus(int $id): void { BasisData::jalankan('DELETE FROM pengumuman WHERE id=?', [$id]); }
}

class ModelKalender
{
    public static function ambilSemua(): array
    {
        return BasisData::ambilSemua(
            'SELECT ak.*,p.nama AS nama_pembuat FROM acara_kalender ak
             JOIN pengguna p ON ak.dibuat_oleh=p.id ORDER BY ak.tanggal_mulai'
        );
    }

    public static function buat(array $data): void
    {
        BasisData::jalankan(
            'INSERT INTO acara_kalender (judul,deskripsi,jenis,tanggal_mulai,tanggal_selesai,warna,dibuat_oleh) VALUES (?,?,?,?,?,?,?)',
            [trim($data['judul']), trim($data['deskripsi']??''), $data['jenis']??'acara',
             $data['tanggal_mulai'], $data['tanggal_selesai']?:null, $data['warna']??'#4f8ef0', $data['dibuat_oleh']]
        );
    }

    public static function hapus(int $id): void { BasisData::jalankan('DELETE FROM acara_kalender WHERE id=?', [$id]); }
}

class ModelPemberitahuan
{
    public static function ambilBerdasarkanPengguna(int $idPengguna, int $batas = 30): array
    {
        return BasisData::ambilSemua(
            'SELECT * FROM pemberitahuan WHERE id_pengguna=? ORDER BY dibuat_pada DESC LIMIT ?',
            [$idPengguna, $batas]
        );
    }

    public static function hitungBelumDibaca(int $idPengguna): int
    {
        $b = BasisData::ambilSatu(
            'SELECT COUNT(*) AS jml FROM pemberitahuan WHERE id_pengguna=? AND sudah_dibaca=0', [$idPengguna]
        );
        return (int)($b['jml'] ?? 0);
    }

    public static function tandaiSudahDibaca(int $idPengguna): void
    {
        BasisData::jalankan('UPDATE pemberitahuan SET sudah_dibaca=1 WHERE id_pengguna=?', [$idPengguna]);
    }

    public static function hapus(int $id): void { BasisData::jalankan('DELETE FROM pemberitahuan WHERE id=?', [$id]); }

    public static function buat(int $idPengguna, string $judul, string $pesan, string $jenis = 'info', string $tautan = ''): void
    {
        BasisData::jalankan(
            'INSERT INTO pemberitahuan (id_pengguna,judul,pesan,jenis,tautan) VALUES (?,?,?,?,?)',
            [$idPengguna, $judul, $pesan, $jenis, $tautan]
        );
    }
}
