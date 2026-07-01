<?php
// core/Autentikasi.php

class Autentikasi
{
    public static function masuk(array $pengguna): void
    {
        session_regenerate_id(true);
        $_SESSION['id']    = $pengguna['id'];
        $_SESSION['nama']  = $pengguna['nama'];
        $_SESSION['peran'] = $pengguna['peran'];
        $_SESSION['avatar']= $pengguna['avatar'] ?? '??';
    }

    public static function keluar(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 3600,
                $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
    }

    public static function sudahMasuk(): bool
    {
        return !empty($_SESSION['id']);
    }

    public static function id(): int
    {
        return (int)($_SESSION['id'] ?? 0);
    }

    public static function peran(): string
    {
        return $_SESSION['peran'] ?? '';
    }

    public static function adalah(string ...$peran): bool
    {
        return in_array(self::peran(), $peran, true);
    }

    /** Paksa login, hentikan jika peran tidak sesuai */
    public static function wajib(string ...$peran): void
    {
        if (!self::sudahMasuk()) {
            header('Location: index.php?halaman=masuk');
            exit;
        }
        if (!empty($peran) && !self::adalah(...$peran)) {
            http_response_code(403);
            die('<div style="font-family:sans-serif;padding:40px;text-align:center;background:#f4f6fb;color:#1a2236">
                 <h2 style="color:#e63946">⛔ Akses Ditolak</h2>
                 <p>Halaman ini tidak tersedia untuk peran Anda.</p>
                 <a href="index.php?halaman=beranda" style="color:#2f6fe0">← Kembali ke Beranda</a>
                 </div>');
        }
    }

    public static function hashSandi(string $sandi): string
    {
        return password_hash($sandi, PASSWORD_BCRYPT, ['cost' => 12]);
    }

    public static function cekSandi(string $sandi, string $hash): bool
    {
        return password_verify($sandi, $hash);
    }
}
