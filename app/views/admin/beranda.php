<?php
$judulHalaman = 'Beranda Admin';
$halamanAktif = 'beranda';
require __DIR__ . '/../shared/layout.php';
?>

<div class="kepala-halaman">
  <div class="judul-halaman">Beranda Administrator</div>
  <div class="sub-halaman">Selamat datang, <?= e($namaPengguna) ?> — Kelola seluruh sistem EduMandala</div>
</div>

<div class="kotak-statistik">
  <div class="kartu-statistik stat-biru">
    <div class="ikon-statistik"><i class="ri-user-star-line"></i></div>
    <div class="nilai-statistik"><?= $statistik['jumlah_dosen'] ?></div>
    <div class="label-statistik">Dosen Aktif</div>
  </div>
  <div class="kartu-statistik stat-hijau">
    <div class="ikon-statistik"><i class="ri-graduation-cap-line"></i></div>
    <div class="nilai-statistik"><?= $statistik['jumlah_mahasiswa'] ?></div>
    <div class="label-statistik">Mahasiswa</div>
  </div>
  <div class="kartu-statistik stat-kuning">
    <div class="ikon-statistik"><i class="ri-book-2-line"></i></div>
    <div class="nilai-statistik"><?= $statistik['jumlah_matkul'] ?></div>
    <div class="label-statistik">Mata Kuliah</div>
  </div>
  <div class="kartu-statistik stat-merah">
    <div class="ikon-statistik"><i class="ri-questionnaire-line"></i></div>
    <div class="nilai-statistik"><?= $statistik['jumlah_kuis'] ?></div>
    <div class="label-statistik">Total Kuis</div>
  </div>
  <div class="kartu-statistik stat-biru">
    <div class="ikon-statistik"><i class="ri-file-list-3-line"></i></div>
    <div class="nilai-statistik"><?= $statistik['jumlah_materi'] ?></div>
    <div class="label-statistik">Total Materi</div>
  </div>
</div>

<div class="kotak-2">
  <div class="kartu">
    <div class="kepala-bagian">
      <div class="judul-bagian"><i class="ri-book-2-line" style="color:var(--brand)"></i> Mata Kuliah</div>
      <a href="index.php?halaman=buat_matkul" class="tombol tombol-utama tombol-kecil"><i class="ri-add-line"></i> Tambah</a>
    </div>
    <?php if (empty($mataKuliah)): ?>
      <div class="kosong"><div class="ikon-kosong"><i class="ri-inbox-line"></i></div><div class="teks-kosong">Belum ada kelas</div></div>
    <?php else: ?>
      <?php foreach (array_slice($mataKuliah, 0, 6) as $mk): ?>
        <a href="index.php?halaman=detail_matkul&id=<?= $mk['id'] ?>"
           style="display:flex;justify-content:space-between;align-items:center;padding:10px 0;border-bottom:1px solid var(--batas)">
          <div>
            <div class="teks-sangat-tebal teks-kecil"><?= e($mk['title']) ?></div>
            <div class="teks-samar teks-xs"><?= e($mk['nama_dosen']) ?> · <?= $mk['jumlah_mahasiswa'] ?> mhs</div>
          </div>
          <span class="lencana lencana-biru mono" style="font-size:10px"><?= e($mk['code']) ?></span>
        </a>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>

  <div class="kartu">
    <div class="kepala-bagian">
      <div class="judul-bagian"><i class="ri-group-line" style="color:var(--brand)"></i> Pengguna</div>
      <a href="index.php?halaman=daftar_pengguna" class="tombol tombol-sekunder tombol-kecil">Lihat Semua</a>
    </div>
    <?php foreach (array_slice($semuaPengguna, 0, 7) as $pg): ?>
      <div class="baris-flex" style="padding:8px 0;border-bottom:1px solid var(--batas)">
        <div class="avatar"><?= e($pg['avatar']) ?></div>
        <div style="flex:1;overflow:hidden">
          <div class="teks-sangat-tebal teks-kecil truncate"><?= e($pg['name']) ?></div>
          <div class="teks-samar teks-xs"><?= e($pg['email']) ?></div>
        </div>
        <span class="lencana lencana-<?= $pg['role']==='admin'?'merah':($pg['role']==='dosen'?'biru':'hijau') ?>">
          <?= $pg['role'] ?>
        </span>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<?php if (!empty($announcements)): ?>
  <div class="kartu" style="margin-top:18px">
    <div class="judul-bagian mb-14" style="margin-bottom:10px"><i class="ri-megaphone-line" style="color:var(--brand)"></i> Pengumuman Global</div>
    <?php foreach ($announcements as $pg): ?>
      <div class="pesan pesan-info" style="margin-bottom:8px">
        <div>
          <strong><?= e($pg['title']) ?></strong>
          <div class="teks-xs" style="margin-top:3px"><?= e($pg['content']) ?></div>
          <div class="teks-xs teks-samar" style="margin-top:4px"><?= e($pg['nama_pembuat']) ?> · <?= formatTanggal($pg['created_at']) ?></div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<?php require __DIR__ . '/../shared/layout_end.php'; ?>
