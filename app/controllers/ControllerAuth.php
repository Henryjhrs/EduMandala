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
        $email = strtolower(trim($_POST['email'] ?? ''));
        $sandi = $_POST['password'] ?? '';
        $galat = '';

        if (!$email)
            $galat = 'Surel wajib diisi.';
        elseif (!filter_var($email, FILTER_VALIDATE_EMAIL))
            $galat = 'Format surel tidak valid.';
        elseif (!$sandi)
            $galat = 'Kata sandi wajib diisi.';
        else {
            $users = ModelPengguna::verifikasi($email, $sandi);
            if (!$users)
                $galat = 'Surel atau kata sandi salah.';
            else {
                Autentikasi::masuk($users);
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
