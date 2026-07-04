<?php
require_once __DIR__ . '/../../core/Autentikasi.php';
require_once __DIR__ . '/../models/ModelPengguna.php';
require_once __DIR__ . '/../models/ModelMataKuliah.php';
require_once __DIR__ . '/../models/ModelKonten.php';

class ControllerBeranda
{
    public static function tampilkan(): void
    {
        Autentikasi::wajib();
        $peran      = Autentikasi::peran();
        $idPengguna = Autentikasi::id();
        $announcements = ModelPengumuman::ambilGlobal();

        if ($peran === 'admin') {
            $statistik = [
                'jumlah_dosen'     => ModelPengguna::hitungBerdasarkanPeran('dosen'),
                'jumlah_mahasiswa' => ModelPengguna::hitungBerdasarkanPeran('mahasiswa'),
                'jumlah_matkul'    => ModelMataKuliah::hitung(),
                'jumlah_materi'    => ModelMateri::hitung(),
                'jumlah_kuis'      => ModelKuis::hitung(),
            ];
            $mataKuliah  = ModelMataKuliah::ambilSemua();
            $semuaPengguna = ModelPengguna::ambilSemua();
            require __DIR__ . '/../views/admin/beranda.php';
        } elseif ($peran === 'dosen') {
            $mataKuliah = ModelMataKuliah::ambilBerdasarkanDosen($idPengguna);
            require __DIR__ . '/../views/lecturer/beranda.php';
        } else {
            $mataKuliah = ModelMataKuliah::ambilBerdasarkanMahasiswa($idPengguna);
            require __DIR__ . '/../views/student/beranda.php';
        }
    }
}
