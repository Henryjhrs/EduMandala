<?php
// app/models/ModelMataKuliah.php

require_once __DIR__ . '/../../core/BasisData.php';

class ModelMataKuliah
{
    public static function ambilSemua(): array
    {
        return BasisData::ambilSemua(
            'SELECT mk.*, p.nama AS nama_dosen,
             (SELECT COUNT(*) FROM pendaftaran WHERE id_mata_kuliah=mk.id) AS jumlah_mahasiswa
             FROM mata_kuliah mk JOIN pengguna p ON mk.id_dosen=p.id ORDER BY mk.judul'
        );
    }

    public static function ambilBerdasarkanId(int $id): ?array
    {
        return BasisData::ambilSatu(
            'SELECT mk.*, p.nama AS nama_dosen, p.avatar AS avatar_dosen
             FROM mata_kuliah mk JOIN pengguna p ON mk.id_dosen=p.id WHERE mk.id=?', [$id]
        );
    }

    public static function ambilBerdasarkanDosen(int $idDosen): array
    {
        return BasisData::ambilSemua(
            'SELECT mk.*,
             (SELECT COUNT(*) FROM pendaftaran WHERE id_mata_kuliah=mk.id) AS jumlah_mahasiswa
             FROM mata_kuliah mk WHERE mk.id_dosen=? ORDER BY mk.judul', [$idDosen]
        );
    }

    public static function ambilBerdasarkanMahasiswa(int $idPengguna): array
    {
        return BasisData::ambilSemua(
            'SELECT mk.*, p.nama AS nama_dosen
             FROM mata_kuliah mk
             JOIN pendaftaran pd ON mk.id=pd.id_mata_kuliah
             JOIN pengguna p ON mk.id_dosen=p.id
             WHERE pd.id_pengguna=? ORDER BY mk.judul', [$idPengguna]
        );
    }

    public static function sudahTerdaftar(int $idMataKuliah, int $idPengguna): bool
    {
        return BasisData::ambilSatu(
            'SELECT id FROM pendaftaran WHERE id_mata_kuliah=? AND id_pengguna=?',
            [$idMataKuliah, $idPengguna]
        ) !== null;
    }

    public static function ambilDaftarMahasiswa(int $idMataKuliah): array
    {
        return BasisData::ambilSemua(
            'SELECT p.id,p.nama,p.surel,p.avatar,p.nomor_id,pd.didaftarkan_pada
             FROM pengguna p JOIN pendaftaran pd ON p.id=pd.id_pengguna
             WHERE pd.id_mata_kuliah=? ORDER BY p.nama', [$idMataKuliah]
        );
    }

    public static function buat(array $data): int
    {
        return BasisData::jalankan(
            'INSERT INTO mata_kuliah (kode,judul,deskripsi,kategori,sks,semester,id_dosen) VALUES (?,?,?,?,?,?,?)',
            [strtoupper(trim($data['kode'])), trim($data['judul']), trim($data['deskripsi']??''),
             trim($data['kategori']??''), (int)$data['sks'], trim($data['semester']??''), (int)$data['id_dosen']]
        );
    }

    public static function perbarui(int $id, array $data): void
    {
        BasisData::jalankan(
            'UPDATE mata_kuliah SET kode=?,judul=?,deskripsi=?,kategori=?,sks=?,semester=?,id_dosen=? WHERE id=?',
            [strtoupper(trim($data['kode'])), trim($data['judul']), trim($data['deskripsi']??''),
             trim($data['kategori']??''), (int)$data['sks'], trim($data['semester']??''), (int)$data['id_dosen'], $id]
        );
    }

    public static function hapus(int $id): void
    {
        BasisData::jalankan('DELETE FROM mata_kuliah WHERE id=?', [$id]);
    }

    public static function daftarkan(int $idMataKuliah, int $idPengguna): void
    {
        BasisData::jalankan(
            'INSERT IGNORE INTO pendaftaran (id_mata_kuliah,id_pengguna) VALUES (?,?)',
            [$idMataKuliah, $idPengguna]
        );
    }

    public static function batalDaftar(int $idMataKuliah, int $idPengguna): void
    {
        BasisData::jalankan(
            'DELETE FROM pendaftaran WHERE id_mata_kuliah=? AND id_pengguna=?',
            [$idMataKuliah, $idPengguna]
        );
    }

    public static function ambilIdMataKuliahMahasiswa(int $idPengguna): array
    {
        $rows = BasisData::ambilSemua(
            'SELECT id_mata_kuliah FROM pendaftaran WHERE id_pengguna=?', [$idPengguna]
        );
        return array_column($rows, 'id_mata_kuliah');
    }

    public static function hitung(): int
    {
        $baris = BasisData::ambilSatu('SELECT COUNT(*) AS jml FROM mata_kuliah');
        return (int)($baris['jml'] ?? 0);
    }
}
