<?php
// app/models/ModelMataKuliah.php

require_once __DIR__ . '/../../core/BasisData.php';

class ModelMataKuliah
{
    public static function ambilSemua(): array
    {
        return BasisData::ambilSemua(
            'SELECT c.*, u.name AS nama_dosen,
             (SELECT COUNT(*) FROM enrollments WHERE course_id=c.id) AS jumlah_mahasiswa
             FROM courses c JOIN users u ON c.dosen_id=u.id ORDER BY c.title'
        );
    }

    public static function ambilBerdasarkanId(int $id): ?array
    {
        return BasisData::ambilSatu(
            'SELECT c.*, u.name AS nama_dosen, u.avatar AS avatar_dosen
             FROM courses c JOIN users u ON c.dosen_id=u.id WHERE c.id=?', [$id]
        );
    }

    public static function ambilBerdasarkanDosen(int $idDosen): array
    {
        return BasisData::ambilSemua(
            'SELECT c.*,
             (SELECT COUNT(*) FROM enrollments WHERE course_id=c.id) AS jumlah_mahasiswa
             FROM courses c WHERE c.dosen_id=? ORDER BY c.title', [$idDosen]
        );
    }

    public static function ambilBerdasarkanMahasiswa(int $idPengguna): array
    {
        return BasisData::ambilSemua(
            'SELECT c.*, u.name AS nama_dosen
             FROM courses c
             JOIN enrollments e ON c.id=e.course_id
             JOIN users u ON c.dosen_id=u.id
             WHERE e.user_id=? ORDER BY c.title', [$idPengguna]
        );
    }

    public static function sudahTerdaftar(int $idMataKuliah, int $idPengguna): bool
    {
        return BasisData::ambilSatu(
            'SELECT id FROM enrollments WHERE course_id=? AND user_id=?',
            [$idMataKuliah, $idPengguna]
        ) !== null;
    }

    public static function ambilDaftarMahasiswa(int $idMataKuliah): array
    {
        return BasisData::ambilSemua(
            'SELECT u.id,u.name,u.email,u.avatar,u.identifier,e.enrolled_at
             FROM users u JOIN enrollments e ON u.id=e.user_id
             WHERE e.course_id=? ORDER BY u.name', [$idMataKuliah]
        );
    }

    public static function buat(array $data): int
    {
        return BasisData::jalankan(
            'INSERT INTO courses (code,title,description,category,credits,semester,dosen_id) VALUES (?,?,?,?,?,?,?)',
            [strtoupper(trim($data['code'])), trim($data['title']), trim($data['description']??''),
             trim($data['category']??''), (int)$data['credits'], trim($data['semester']??''), (int)$data['dosen_id']]
        );
    }

    public static function perbarui(int $id, array $data): void
    {
        BasisData::jalankan(
            'UPDATE courses SET code=?,title=?,description=?,category=?,credits=?,semester=?,dosen_id=? WHERE id=?',
            [strtoupper(trim($data['code'])), trim($data['title']), trim($data['description']??''),
             trim($data['category']??''), (int)$data['credits'], trim($data['semester']??''), (int)$data['dosen_id'], $id]
        );
    }

    public static function hapus(int $id): void
    {
        BasisData::jalankan('DELETE FROM courses WHERE id=?', [$id]);
    }

    public static function daftarkan(int $idMataKuliah, int $idPengguna): void
    {
        BasisData::jalankan(
            'INSERT IGNORE INTO enrollments (course_id,user_id) VALUES (?,?)',
            [$idMataKuliah, $idPengguna]
        );
    }

    public static function batalDaftar(int $idMataKuliah, int $idPengguna): void
    {
        BasisData::jalankan(
            'DELETE FROM enrollments WHERE course_id=? AND user_id=?',
            [$idMataKuliah, $idPengguna]
        );
    }

    public static function ambilIdMataKuliahMahasiswa(int $idPengguna): array
    {
        $rows = BasisData::ambilSemua(
            'SELECT course_id FROM enrollments WHERE user_id=?', [$idPengguna]
        );
        return array_column($rows, 'course_id');
    }

    public static function hitung(): int
    {
        $baris = BasisData::ambilSatu('SELECT COUNT(*) AS jml FROM courses');
        return (int)($baris['jml'] ?? 0);
    }
}
