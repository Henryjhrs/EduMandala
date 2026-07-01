<?php
// core/BasisData.php
// Semua query pakai prepared statement → aman dari SQL Injection

require_once __DIR__ . '/Konfigurasi.php';

class BasisData
{
    private static ?PDO $koneksi = null;

    public static function sambungkan(): PDO
    {
        if (self::$koneksi !== null) return self::$koneksi;

        $host    = Konfigurasi::ambil('DB_HOST',     'localhost');
        $nama    = Konfigurasi::ambil('DB_NAMA',     'edumandala_db');
        $pengguna = Konfigurasi::ambil('DB_PENGGUNA', 'root');
        $sandi   = Konfigurasi::ambil('DB_SANDI',    '');
        $charset = Konfigurasi::ambil('DB_CHARSET',  'utf8mb4');

        try {
            self::$koneksi = new PDO(
                "mysql:host={$host};dbname={$nama};charset={$charset}",
                $pengguna, $sandi,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]
            );
        } catch (PDOException $e) {
            http_response_code(500);
            die('<div style="font-family:sans-serif;padding:40px;text-align:center;background:#f4f6fb;color:#1a2236"><h2 style="color:#e63946">⚠️ Koneksi Basis Data Gagal</h2><p style="color:#5b6680">' . htmlspecialchars($e->getMessage()) . '</p></div>');
        }

        return self::$koneksi;
    }

    /** Ambil semua baris */
    public static function ambilSemua(string $sql, array $param = []): array
    {
        $pernyataan = self::sambungkan()->prepare($sql);
        $pernyataan->execute($param);
        return $pernyataan->fetchAll();
    }

    /** Ambil satu baris atau null */
    public static function ambilSatu(string $sql, array $param = []): ?array
    {
        $pernyataan = self::sambungkan()->prepare($sql);
        $pernyataan->execute($param);
        $baris = $pernyataan->fetch();
        return $baris !== false ? $baris : null;
    }

    /** INSERT / UPDATE / DELETE — kembalikan lastInsertId atau rowCount */
    public static function jalankan(string $sql, array $param = []): int
    {
        $pernyataan = self::sambungkan()->prepare($sql);
        $pernyataan->execute($param);
        $idTerakhir = (int) self::sambungkan()->lastInsertId();
        return $idTerakhir > 0 ? $idTerakhir : $pernyataan->rowCount();
    }

    public static function mulaiTransaksi(): void { self::sambungkan()->beginTransaction(); }
    public static function komit(): void          { self::sambungkan()->commit(); }
    public static function batalkan(): void       { self::sambungkan()->rollBack(); }
}
