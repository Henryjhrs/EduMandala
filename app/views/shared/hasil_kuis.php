<?php
// app/tampilan/bersama/hasil_kuis.php
$judulHalaman = 'Hasil Kuis';
$halamanAktif = 'mata_kuliah';
require __DIR__ . '/layout.php';
$nilaiHasil   = round((float)($hasilIni['nilai'] ?? 0));
$jumlahBenar  = (int)($hasilIni['jumlah_benar'] ?? 0);
$totalSoal    = (int)($hasilIni['total_soal'] ?? 0);
$lulus        = $nilaiHasil >= (int)$kuis['nilai_kelulusan'];
$mm = floor(($hasilIni['durasi_detik']??0)/60);
$dd = ($hasilIni['durasi_detik']??0)%60;
?>
<div class="remah-roti">
  <a href="index.php?halaman=detail_kuis&id=<?= $kuis['id'] ?>">← Kembali ke Kuis</a>
</div>
<div style="max-width:680px;margin:0 auto">
  <div class="kartu" style="text-align:center;padding:40px;margin-bottom:20px">
    <div style="font-size:48px;margin-bottom:12px"><?= $lulus?'<i class="ri-medal-fill" style="color:var(--aksen)"></i>':'<i class="ri-emotion-sad-line" style="color:var(--bahaya)"></i>' ?></div>
    <div class="nilai-besar <?= $lulus?'lulus':'gagal' ?>" style="margin-bottom:8px"><?= $nilaiHasil ?>%</div>
    <div class="teks-sangat-tebal" style="font-size:18px;margin-bottom:6px"><?= $lulus?'LULUS — Selamat!':'Belum Lulus' ?></div>
    <div class="teks-redup teks-kecil">Nilai lulus: <?= $kuis['nilai_kelulusan'] ?>% · <?= $jumlahBenar ?> dari <?= $totalSoal ?> soal benar</div>
    <div style="display:flex;justify-content:center;gap:28px;margin-top:24px">
      <div><div class="nilai-statistik teks-aksen" style="font-size:28px"><?= $jumlahBenar ?></div><div class="teks-samar teks-xs">Benar</div></div>
      <div><div class="nilai-statistik teks-bahaya" style="font-size:28px"><?= $totalSoal-$jumlahBenar ?></div><div class="teks-samar teks-xs">Salah</div></div>
      <div><div class="nilai-statistik mono" style="font-size:28px"><?= $mm ?>:<?= str_pad($dd,2,'0',STR_PAD_LEFT) ?></div><div class="teks-samar teks-xs">Waktu</div></div>
    </div>
    <div class="bilah-kemajuan" style="margin:20px 0;height:8px">
      <div class="isi-kemajuan <?= $lulus?'hijau':'kuning' ?>" style="width:<?= $nilaiHasil ?>%"></div>
    </div>
    <a href="index.php?halaman=detail_kuis&id=<?= $kuis['id'] ?>" class="tombol tombol-sekunder">← Kembali ke Kuis</a>
  </div>

  <div class="judul-bagian mb-14" style="margin-bottom:14px">📋 Pembahasan Jawaban</div>
  <?php foreach ($soal as $i => $s): ?>
    <div class="kartu-soal">
      <div class="nomor-soal">Soal <?= $i+1 ?></div>
      <div class="teks-soal"><?= e($s['pertanyaan']) ?></div>
      <?php foreach(['a','b','c','d'] as $pil): ?>
        <div class="label-pilihan <?= $s['kunci_jawaban']===$pil?'benar':'' ?>">
          <span class="teks-sangat-tebal" style="min-width:20px;color:<?= $s['kunci_jawaban']===$pil?'var(--aksen)':'var(--utama)' ?>">
            <?= strtoupper($pil) ?>.
          </span>
          <?= e($s['pilihan_'.$pil]) ?>
          <?php if ($s['kunci_jawaban']===$pil): ?><span style="margin-left:auto"><i class="ri-checkbox-circle-line"></i> Kunci</span><?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endforeach; ?>
</div>
<?php require __DIR__ . '/layout_end.php'; ?>
