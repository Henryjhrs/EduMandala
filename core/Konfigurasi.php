<?php
// core/Konfigurasi.php
// Aturan penamaan: nama kelas/method/variabel = Indonesia, nama file/folder = Inggris boleh

class Konfigurasi
{
    private static array $data   = [];
    private static bool  $dimuat = false;

    public static function muat(string $jalurEnv): void
    {
        if (self::$dimuat) return;
        if (!file_exists($jalurEnv)) die('File .env tidak ditemukan.');

        foreach (file($jalurEnv, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $baris) {
            $baris = trim($baris);
            if ($baris === '' || str_starts_with($baris, '#')) continue;
            [$kunci, $nilai]       = explode('=', $baris, 2);
            self::$data[trim($kunci)] = trim($nilai);
        }
        self::$dimuat = true;
    }

    public static function ambil(string $kunci, mixed $bawaan = null): mixed
    {
        return self::$data[$kunci] ?? $bawaan;
    }
}
