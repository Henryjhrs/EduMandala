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
            'SELECT * FROM users WHERE email = ?', [$surel]
        );
    }

    public static function cariBerdasarkanId(int $id): ?array
    {
        return BasisData::ambilSatu(
            'SELECT id,name,email,role,avatar,identifier,bio,created_at FROM users WHERE id = ?', [$id]
        );
    }

    public static function ambilSemua(): array
    {
        return BasisData::ambilSemua(
            'SELECT id,name,email,role,avatar,identifier,created_at FROM users ORDER BY role,name'
        );
    }

    public static function ambilBerdasarkanPeran(string $peran): array
    {
        return BasisData::ambilSemua(
            'SELECT id,name,email,avatar,identifier FROM users WHERE role=? ORDER BY name', [$peran]
        );
    }

    public static function hitungBerdasarkanPeran(string $peran): int
    {
        $baris = BasisData::ambilSatu('SELECT COUNT(*) AS jml FROM users WHERE role=?', [$peran]);
        return (int)($baris['jml'] ?? 0);
    }

    public static function surelAdaDiDatabase(string $surel, int $kecualiId = 0): bool
    {
        return BasisData::ambilSatu(
            'SELECT id FROM users WHERE email=? AND id!=?', [$surel, $kecualiId]
        ) !== null;
    }

    public static function buat(array $data): int
    {
        return BasisData::jalankan(
            'INSERT INTO users (name,email,password,role,avatar,identifier) VALUES (?,?,?,?,?,?)',
            [
                trim($data['name']),
                strtolower(trim($data['email'])),
                Autentikasi::hashSandi($data['password']),
                $data['role'],
                buatInisial($data['name']),
                $data['identifier'] ?? null,
            ]
        );
    }

    public static function perbarui(int $id, array $data): void
    {
        BasisData::jalankan(
            'UPDATE users SET name=?,email=?,role=?,identifier=? WHERE id=?',
            [trim($data['name']), strtolower(trim($data['email'])), $data['role'], $data['identifier'] ?? null, $id]
        );
    }

    public static function perbaruiSandi(int $id, string $sandi): void
    {
        BasisData::jalankan('UPDATE users SET password=? WHERE id=?', [Autentikasi::hashSandi($sandi), $id]);
    }

    public static function hapus(int $id): void
    {
        BasisData::jalankan('DELETE FROM users WHERE id=?', [$id]);
    }

    public static function verifikasi(string $surel, string $sandi): ?array
    {
        $pg = self::cariBerdasarkanSurel($surel);
        if (!$pg) return null;
        if (!Autentikasi::cekSandi($sandi, $pg['password'])) return null;
        return $pg;
    }
}
