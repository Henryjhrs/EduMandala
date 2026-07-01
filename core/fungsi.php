<?php
// core/fungsi.php — Fungsi pembantu global

/** Bersihkan output HTML */
function e(mixed $nilai): string
{
    return htmlspecialchars((string)($nilai ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Alihkan ke URL lain */
function alihkan(string $url): never
{
    header('Location: ' . $url);
    exit;
}

/** Format tanggal ke bahasa Indonesia */
function formatTanggal(?string $tanggal): string
{
    if (!$tanggal) return '-';
    static $bulan = [
        1=>'Jan',2=>'Feb',3=>'Mar',4=>'Apr',5=>'Mei',6=>'Jun',
        7=>'Jul',8=>'Agu',9=>'Sep',10=>'Okt',11=>'Nov',12=>'Des'
    ];
    $ts = strtotime($tanggal);
    return date('d', $ts) . ' ' . $bulan[(int)date('n', $ts)] . ' ' . date('Y', $ts);
}

/** Format tanggal + jam */
function formatTanggalJam(?string $tanggal): string
{
    if (!$tanggal) return '-';
    static $bulan = [
        1=>'Jan',2=>'Feb',3=>'Mar',4=>'Apr',5=>'Mei',6=>'Jun',
        7=>'Jul',8=>'Agu',9=>'Sep',10=>'Okt',11=>'Nov',12=>'Des'
    ];
    $ts = strtotime($tanggal);
    return date('d', $ts) . ' ' . $bulan[(int)date('n', $ts)] . ' ' . date('Y H:i', $ts);
}

/** Cek apakah batas waktu sudah terlewat */
function sudahLewat(?string $batasWaktu): bool
{
    if (!$batasWaktu) return false;
    return strtotime($batasWaktu) < time();
}

/** Buat inisial dari nama lengkap */
function buatInisial(string $nama): string
{
    $kata = array_values(array_filter(explode(' ', trim($nama))));
    if (count($kata) >= 2) {
        return strtoupper(substr($kata[0], 0, 1) . substr($kata[count($kata)-1], 0, 1));
    }
    return strtoupper(substr($nama, 0, 2));
}

/** Ukuran berkas yang mudah dibaca */
function formatUkuranBerkas(int $byte): string
{
    if ($byte >= 1073741824) return round($byte / 1073741824, 2) . ' GB';
    if ($byte >= 1048576)    return round($byte / 1048576, 2)    . ' MB';
    if ($byte >= 1024)       return round($byte / 1024, 2)       . ' KB';
    return $byte . ' B';
}

/** Nilai huruf dari angka 0–100 */
function nilaiHuruf(float $nilai): string
{
    return match(true) {
        $nilai >= 85 => 'A',
        $nilai >= 75 => 'B',
        $nilai >= 65 => 'C',
        $nilai >= 55 => 'D',
        default      => 'E',
    };
}

/** Token CSRF */
function tokenCsrf(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

/** Input tersembunyi CSRF untuk form */
function inputCsrf(): string
{
    return '<input type="hidden" name="csrf" value="' . tokenCsrf() . '">';
}

/** Verifikasi token CSRF — henti jika tidak valid */
function cekCsrf(): void
{
    $token = $_POST['csrf'] ?? '';
    if (!hash_equals(tokenCsrf(), $token)) {
        http_response_code(403);
        die('Token keamanan tidak valid. Muat ulang halaman dan coba lagi.');
    }
}

/** Bersihkan nama berkas */
function bersihkanBerkas(string $nama): string
{
    return preg_replace('/[^a-zA-Z0-9._-]/', '_', $nama);
}

/** Tebak jenis berkas dari ekstensi */
function tebakJenisBerkas(string $namaBerkas): string
{
    return match (strtolower(pathinfo($namaBerkas, PATHINFO_EXTENSION))) {
        'pdf'             => 'pdf',
        'mp4','avi','mov' => 'video',
        'ppt','pptx'      => 'ppt',
        'doc','docx'      => 'doc',
        'zip','rar'       => 'zip',
        default           => 'lainnya',
    };
}

/** MIME type dari nama berkas */
function tipeMime(string $namaBerkas): string
{
    return match(strtolower(pathinfo($namaBerkas, PATHINFO_EXTENSION))) {
        'pdf'        => 'application/pdf',
        'doc','docx' => 'application/msword',
        'ppt','pptx' => 'application/vnd.ms-powerpoint',
        'zip'        => 'application/zip',
        'mp4'        => 'video/mp4',
        'jpg','jpeg' => 'image/jpeg',
        'png'        => 'image/png',
        default      => 'application/octet-stream',
    };
}

/** Simpan pesan kilat ke sesi */
function pesanKilat(string $pesan, string $jenis = 'sukses'): void
{
    $_SESSION['kilat_pesan'] = $pesan;
    $_SESSION['kilat_jenis'] = $jenis;
}

/** Ambil dan hapus pesan kilat dari sesi */
function ambilPesanKilat(): array
{
    $pesan = $_SESSION['kilat_pesan'] ?? null;
    $jenis = $_SESSION['kilat_jenis'] ?? 'sukses';
    unset($_SESSION['kilat_pesan'], $_SESSION['kilat_jenis']);
    return compact('pesan', 'jenis');
}
