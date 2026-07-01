<?php
// app/models/ModelPengguna.php

require_once __DIR__ . '/../../core/BasisData.php';
require_once __DIR__ . '/../../core/Autentikasi.php';
require_once __DIR__ . '/../../core/fungsi.php';

class ModelPengguna
{
    public static function cariBerdasarkanSurel(string $surel): ?array
    {
        return BasisData::ambilSatu(
            'SELECT * FROM pengguna WHERE surel = ?', [$surel]
        );
    }

    public static function cariBerdasarkanId(int $id): ?array
    {
        return BasisData::ambilSatu(
            'SELECT id,nama,surel,peran,avatar,nomor_id,bio,dibuat_pada FROM pengguna WHERE id = ?', [$id]
        );
    }

    public static function ambilSemua(): array
    {
        return BasisData::ambilSemua(
            'SELECT id,nama,surel,peran,avatar,nomor_id,dibuat_pada FROM pengguna ORDER BY peran,nama'
        );
    }

    public static function ambilBerdasarkanPeran(string $peran): array
    {
        return BasisData::ambilSemua(
            'SELECT id,nama,surel,avatar,nomor_id FROM pengguna WHERE peran=? ORDER BY nama', [$peran]
        );
    }

    public static function hitungBerdasarkanPeran(string $peran): int
    {
        $baris = BasisData::ambilSatu('SELECT COUNT(*) AS jml FROM pengguna WHERE peran=?', [$peran]);
        return (int)($baris['jml'] ?? 0);
    }

    public static function surelAdaDiDatabase(string $surel, int $kecualiId = 0): bool
    {
        return BasisData::ambilSatu(
            'SELECT id FROM pengguna WHERE surel=? AND id!=?', [$surel, $kecualiId]
        ) !== null;
    }

    public static function buat(array $data): int
    {
        return BasisData::jalankan(
            'INSERT INTO pengguna (nama,surel,sandi,peran,avatar,nomor_id) VALUES (?,?,?,?,?,?)',
            [
                trim($data['nama']),
                strtolower(trim($data['surel'])),
                Autentikasi::hashSandi($data['sandi']),
                $data['peran'],
                buatInisial($data['nama']),
                $data['nomor_id'] ?? null,
            ]
        );
    }

    public static function perbarui(int $id, array $data): void
    {
        BasisData::jalankan(
            'UPDATE pengguna SET nama=?,surel=?,peran=?,nomor_id=? WHERE id=?',
            [trim($data['nama']), strtolower(trim($data['surel'])), $data['peran'], $data['nomor_id'] ?? null, $id]
        );
    }

    public static function perbaruiSandi(int $id, string $sandi): void
    {
        BasisData::jalankan('UPDATE pengguna SET sandi=? WHERE id=?', [Autentikasi::hashSandi($sandi), $id]);
    }

    public static function hapus(int $id): void
    {
        BasisData::jalankan('DELETE FROM pengguna WHERE id=?', [$id]);
    }

    public static function verifikasi(string $surel, string $sandi): ?array
    {
        $pg = self::cariBerdasarkanSurel($surel);
        if (!$pg) return null;
        if (!Autentikasi::cekSandi($sandi, $pg['sandi'])) return null;
        return $pg;
    }
}
