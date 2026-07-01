<?php
require_once __DIR__ . '/../../core/Autentikasi.php';
require_once __DIR__ . '/../../core/fungsi.php';
require_once __DIR__ . '/../models/ModelPengguna.php';

class ControllerAuth
{
    public static function halamanMasuk(): void
    {
        if (Autentikasi::sudahMasuk()) alihkan('index.php?halaman=beranda');
        $galat = '';
        require __DIR__ . '/../views/auth/masuk.php';
    }

    public static function prosesLogin(): void
    {
        if (Autentikasi::sudahMasuk()) alihkan('index.php?halaman=beranda');
        cekCsrf();
        $surel = strtolower(trim($_POST['surel'] ?? ''));
        $sandi = $_POST['sandi'] ?? '';
        $galat = '';

        if (!$surel)
            $galat = 'Surel wajib diisi.';
        elseif (!filter_var($surel, FILTER_VALIDATE_EMAIL))
            $galat = 'Format surel tidak valid.';
        elseif (!$sandi)
            $galat = 'Kata sandi wajib diisi.';
        else {
            $pengguna = ModelPengguna::verifikasi($surel, $sandi);
            if (!$pengguna)
                $galat = 'Surel atau kata sandi salah.';
            else {
                Autentikasi::masuk($pengguna);
                alihkan('index.php?halaman=beranda');
            }
        }
        require __DIR__ . '/../views/auth/masuk.php';
    }

    public static function keluar(): void
    {
        Autentikasi::keluar();
        alihkan('index.php?halaman=masuk');
    }
}
