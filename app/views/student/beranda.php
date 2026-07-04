<?php
// app/tampilan/mahasiswa/beranda.php
$judulHalaman = 'Beranda';
$halamanAktif = 'beranda';
require __DIR__ . '/../shared/layout.php';
?>
<div class="kepala-halaman">
  <div class="judul-halaman">Beranda</div>
  <div class="sub-halaman">Halo, <?= e($namaPengguna) ?>! Semangat belajar hari ini</div>
</div>
<div class="kotak-statistik" style="grid-template-columns:repeat(2,1fr)">
  <div class="kartu-statistik stat-biru">
    <div class="ikon-statistik"><i class="ri-book-2-line"></i></div>
    <div class="nilai-statistik"><?= count($mataKuliah) ?></div>
    <div class="label-statistik">Mata Kuliah Diikuti</div>
  </div>
  <div class="kartu-statistik stat-hijau">
    <div class="ikon-statistik"><i class="ri-medal-line"></i></div>
    <div class="nilai-statistik"><?= array_sum(array_column($mataKuliah,'sks')) ?></div>
    <div class="label-statistik">Total SKS</div>
  </div>
</div>
<?php if (!empty($announcements)): ?>
<div class="kartu" style="margin-bottom:20px">
  <div class="judul-bagian mb-14" style="margin-bottom:10px"><i class="ri-megaphone-line" style="color:var(--brand)"></i> Pengumuman</div>
  <?php foreach (array_slice($announcements,0,2) as $pg): ?>
    <div class="pesan pesan-info" style="margin-bottom:6px">
      <div><strong><?= e($pg['title']) ?></strong><div class="teks-xs" style="margin-top:2px"><?= e($pg['content']) ?></div></div>
    </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>
<div class="kepala-bagian mb-14"><div class="judul-bagian"> Mata Kuliah Saya</div></div>
<div class="kotak-otomatis">
  <?php foreach ($mataKuliah as $mk): ?>
    <a href="index.php?halaman=detail_matkul&id=<?= $mk['id'] ?>" class="kartu-matkul">
      <div style="display:flex;justify-content:space-between;align-items:center">
        <span class="kode-matkul"><?= e($mk['code']) ?></span>
        <span class="lencana lencana-hijau"><?= $mk['credits'] ?> SKS</span>
      </div>
      <div class="judul-matkul"><?= e($mk['title']) ?></div>
      <div class="desc-matkul"><?= e($mk['description']??'') ?></div>
      <hr>
      <div style="display:flex;justify-content:space-between;font-size:13px;color:var(--teks3);font-weight:600">
        <span><i class=\"ri-user-star-line\"></i> <?= e($mk['nama_dosen']??'') ?></span>
        <span><?= e($mk['semester']??'') ?></span>
      </div>
    </a>
  <?php endforeach; ?>
  <?php if (empty($mataKuliah)): ?>
    <div class="kosong"><div class="ikon-kosong"><i class="ri-inbox-line"></i></div><div class="teks-kosong">Belum terdaftar di mata kuliah</div></div>
  <?php endif; ?>
</div>
<?php require __DIR__ . '/../shared/layout_end.php'; ?>
