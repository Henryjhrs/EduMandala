<?php
// app/tampilan/bersama/kerjakan_kuis.php — Halaman mandiri (tanpa sidebar)
$durasiDetik = (int)$quizzes['duration'] * 60;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Kuis: <?= e($quizzes['title']) ?> — EduMandala</title>
  <link rel="stylesheet" href="public/assets/css/style.css">
  <link rel="stylesheet" href="public/assets/css/remixicon.css">
</head>
<body>
<div class="bilah-timer" style="box-shadow:0 2px 8px rgba(0,0,0,.08);z-index:50">
  <div>
    <div class="teks-sangat-tebal" style="font-size:15px"><?= e($quizzes['title']) ?></div>
    <div class="teks-samar teks-xs"><?= count($soal) ?> soal · Nilai lulus: <?= $quizzes['pass_score'] ?>%</div>
  </div>
  <div style="text-align:right">
    <div class="teks-samar teks-xs" style="margin-bottom:2px">Sisa Waktu</div>
    <div class="tampilan-timer" id="penghitung">--:--</div>
  </div>
</div>

<div style="max-width:760px;margin:0 auto;padding:24px;padding-top:28px">
  <form method="POST" action="index.php?halaman=kirim_jawaban" id="formulir-quizzes">
    <input type="hidden" name="quiz_id" value="<?= $quizzes['id'] ?>">
    <input type="hidden" name="attempt_id" value="<?= $idPercobaan ?>">
    <input type="hidden" name="waktu_mulai" value="<?= time() ?>">

    <!-- Navigasi Soal -->
    <div class="kartu" style="margin-bottom:20px">
      <div class="teks-xs teks-samar" style="margin-bottom:8px;font-weight:700">NAVIGASI SOAL</div>
      <div style="display:flex;flex-wrap:wrap;gap:6px" id="tombol-nav">
        <?php foreach ($soal as $i => $s): ?>
          <button type="button" class="tombol tombol-sekunder tombol-kecil" id="nav-<?= $s['id'] ?>"
                  style="min-width:38px" onclick="gulirKeSoal('soal-<?= $s['id'] ?>')">
            <?= $i+1 ?>
          </button>
        <?php endforeach; ?>
      </div>
    </div>

    <?php foreach ($soal as $i => $s): ?>
      <div class="kartu-soal" id="soal-<?= $s['id'] ?>" style="scroll-margin-top:90px">
        <div class="nomor-soal">Soal <?= $i+1 ?> / <?= count($soal) ?></div>
        <div class="teks-soal"><?= e($s['question']) ?></div>
        <?php foreach(['a','b','c','d'] as $pil): ?>
          <label class="label-pilihan" id="lb-<?= $s['id'] ?>-<?= $pil ?>">
            <input type="radio" name="soal_<?= $s['id'] ?>" value="<?= $pil ?>"
                   onchange="tandaiDijawab(<?= $s['id'] ?>)">
            <span class="teks-sangat-tebal" style="color:var(--utama);min-width:20px"><?= strtoupper($pil) ?>.</span>
            <?= e($s['pilihan_'.$pil]) ?>
          </label>
        <?php endforeach; ?>
      </div>
    <?php endforeach; ?>

    <div class="kartu" style="margin-top:24px">
      <div style="display:flex;justify-content:space-between;align-items:center">
        <div>
          <div class="teks-sangat-tebal teks-kecil">Siap mengumpulkan?</div>
          <div class="teks-xs teks-samar" id="jumlah-dijawab">0 dari <?= count($soal) ?> soal dijawab</div>
        </div>
        <button type="button" class="tombol tombol-utama" onclick="konfirmasiKirim()"><i class="ri-checkbox-circle-line"></i> Selesai & Kumpulkan →</button>
      </div>
    </div>
  </form>
</div>

<!-- Modal Konfirmasi -->
<div class="latar-modal" id="modal-konfirmasi" style="display:none">
  <div class="kotak-modal" style="max-width:420px">
    <div class="judul-modal">Konfirmasi Pengumpulan</div>
    <p class="teks-kecil teks-redup" style="margin-bottom:16px">Pastikan semua soal sudah dijawab. Kuis tidak dapat diulang setelah dikumpulkan.</p>
    <div id="info-konfirmasi" class="pesan pesan-info" style="margin-bottom:16px"></div>
    <div style="display:flex;justify-content:flex-end;gap:8px">
      <button class="tombol tombol-sekunder" onclick="tutupModal('modal-konfirmasi')">Kembali</button>
      <button class="tombol tombol-utama" onclick="document.getElementById('formulir-quizzes').submit()">Ya, Kumpulkan →</button>
    </div>
  </div>
</div>

<script src="public/assets/js/app.js"></script>
<script>
const DURASI    = <?= $durasiDetik ?>;
const TOTAL     = <?= count($soal) ?>;
let sisaWaktu   = DURASI;
let sudahDijawab = new Set();

const elPenghitung = document.getElementById('penghitung');
const interval = setInterval(() => {
  sisaWaktu--;
  const m = String(Math.floor(sisaWaktu/60)).padStart(2,'0');
  const d = String(sisaWaktu%60).padStart(2,'0');
  elPenghitung.textContent = m+':'+d;
  elPenghitung.className = 'tampilan-timer' + (sisaWaktu<=60?' bahaya':sisaWaktu<=180?' peringatan':'');
  if (sisaWaktu <= 0) { clearInterval(interval); document.getElementById('formulir-quizzes').submit(); }
}, 1000);

function tandaiDijawab(idSoal) {
  sudahDijawab.add(idSoal);
  const tombol = document.getElementById('nav-' + idSoal);
  if (tombol) { tombol.classList.remove('tombol-sekunder'); tombol.classList.add('tombol-utama'); }
  document.getElementById('jumlah-dijawab').textContent = sudahDijawab.size + ' dari ' + TOTAL + ' soal dijawab';
}

function gulirKeSoal(id) {
  const el = document.getElementById(id);
  if (el) { const y = el.getBoundingClientRect().top + window.scrollY - 90; window.scrollTo({top:y, behavior:'smooth'}); }
}

function konfirmasiKirim() {
  document.getElementById('info-konfirmasi').innerHTML =
    '<i class="ri-checkbox-circle-line"></i> <strong>' + sudahDijawab.size + '</strong> dari <strong>' + TOTAL + '</strong> soal sudah dijawab.';
  bukaModal('modal-konfirmasi');
}
</script>
</body>
</html>
