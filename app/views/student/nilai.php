<?php
// app/tampilan/mahasiswa/nilai.php
// $judulHalaman dan $halamanAktif sudah diset di index.php
require __DIR__ . '/../shared/layout.php';
$semuaNilai = [];
foreach ($dataNilai as $dn) foreach ($dn['daftar'] as $d) $semuaNilai[] = $d['score'];
$rataRataTotal = !empty($semuaNilai) ? round(array_sum($semuaNilai)/count($semuaNilai),1) : null;
?>
<div class="kepala-halaman">
  <div class="judul-halaman"><i class="ri-bar-chart-box-line" style="color:var(--brand)"></i> Nilai Saya</div>
  <div class="sub-halaman">Rekap nilai dari semua mata kuliah yang diikuti</div>
</div>
<?php if ($rataRataTotal !== null): ?>
<div class="kotak-statistik" style="grid-template-columns:repeat(3,1fr);margin-bottom:24px">
  <div class="kartu-statistik stat-hijau">
    <div class="ikon-statistik"><i class="ri-trophy-line"></i></div>
    <div class="nilai-statistik"><?= $rataRataTotal ?>%</div>
    <div class="label-statistik">Rata-rata Keseluruhan</div>
  </div>
  <div class="kartu-statistik stat-biru">
    <div class="ikon-statistik"><i class="ri-book-2-line"></i></div>
    <div class="nilai-statistik"><?= count($dataNilai) ?></div>
    <div class="label-statistik">Mata Kuliah Aktif</div>
  </div>
  <div class="kartu-statistik stat-kuning">
    <div class="ikon-statistik"><i class="ri-task-line"></i></div>
    <div class="nilai-statistik"><?= count($semuaNilai) ?></div>
    <div class="label-statistik">Total Penilaian</div>
  </div>
</div>
<?php endif; ?>

<?php foreach ($dataNilai as $dn): ?>
  <div class="kartu" style="margin-bottom:16px">
    <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:14px">
      <div>
        <div class="baris-flex" style="gap:8px;margin-bottom:4px">
          <span class="kode-matkul"><?= e($dn['mata_kuliah']['code']) ?></span>
          <span class="teks-sangat-tebal"><?= e($dn['mata_kuliah']['title']) ?></span>
        </div>
        <div class="teks-samar teks-xs"><i class="ri-user-star-line"></i> <?= e($dn['mata_kuliah']['nama_dosen']??'') ?></div>
      </div>
      <div style="text-align:right;flex-shrink:0">
        <?php $huruf = $dn['rata_rata'] !== null ? nilaiHuruf($dn['rata_rata']) : '—'; ?>
        <div style="font-size:40px;font-weight:900;line-height:1;
             color:<?= $huruf==='A'?'var(--aksen)':($huruf==='B'?'var(--utama)':($huruf==='C'?'var(--peringatan)':'var(--bahaya)')) ?>">
          <?= $huruf ?>
        </div>
        <div class="teks-xs teks-samar"><?= $dn['rata_rata'] !== null ? $dn['rata_rata'].'%' : 'Belum ada nilai' ?></div>
      </div>
    </div>
    <?php if (!empty($dn['daftar'])): ?>
      <?php if ($dn['rata_rata'] !== null): ?>
        <div class="bilah-kemajuan" style="height:8px;margin-bottom:14px">
          <div class="isi-kemajuan <?= $dn['rata_rata']>=75?'hijau':($dn['rata_rata']>=55?'kuning':'') ?>"
               style="width:<?= min(100,$dn['rata_rata']) ?>%"></div>
        </div>
      <?php endif; ?>
      <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:8px">
        <?php foreach ($dn['daftar'] as $d):
          $persen = ($d['maks']>0 ? round($d['score']/$d['maks']*100) : 0);
        ?>
          <div style="background:var(--permukaan2);border:1.5px solid var(--batas);border-radius:8px;padding:10px 12px">
            <div class="teks-samar teks-xs" style="margin-bottom:2px">
              <?= $d['jenis']==='kuis'?'<i class="ri-questionnaire-line"></i> Kuis':'<i class="ri-task-line"></i> Tugas' ?>
            </div>
            <div class="teks-sangat-tebal teks-kecil truncate" style="margin-bottom:4px"><?= e($d['label']) ?></div>
            <div style="display:flex;justify-content:space-between;align-items:center">
              <span class="mono teks-kecil teks-aksen"><?= $d['score'] ?><span class="teks-samar">/<?= $d['maks'] ?></span></span>
              <span class="lencana lencana-<?= $persen>=75?'hijau':($persen>=55?'kuning':'merah') ?>"><?= $persen ?>%</span>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="teks-kecil teks-redup">Belum ada nilai untuk mata kuliah ini.</div>
    <?php endif; ?>
  </div>
<?php endforeach; ?>
<?php if (empty($dataNilai)): ?>
  <div class="kosong"><div class="ikon-kosong"><i class="ri-bar-chart-box-line"></i></div><div class="teks-kosong">Belum ada data nilai</div></div>
<?php endif; ?>
<?php require __DIR__ . '/../shared/layout_end.php'; ?>
