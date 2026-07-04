<?php
// app/tampilan/bersama/rincian_kuis.php
$judulHalaman = 'Rincian Kuis';
$halamanAktif = 'courses';
require __DIR__ . '/layout.php';
$selesai      = array_filter($percobaanSaya, fn($p) => $p['finished_at'] !== null);
$nilaiTerbaik = !empty($selesai) ? (float)max(array_column(array_values($selesai), 'nilai')) : null;
$sisaCoba     = (int)$quizzes['max_attempts'] - count($selesai);
$bisaDikerjakan = $sisaCoba > 0 && (!$quizzes['deadline'] || !sudahLewat($quizzes['deadline']));
?>
<div class="remah-roti">
  <a href="index.php?halaman=detail_matkul&id=<?= $mataKuliah['id'] ?>&tab=kuis"><?= e($mataKuliah['title']) ?></a>
  <span>›</span><span><?= e($quizzes['title']) ?></span>
</div>
<?php if ($kilat['pesan']): ?>
  <div class="pesan pesan-<?= e($kilat['jenis']) ?>"><?= $kilat['jenis']==='sukses'?'<i class="ri-checkbox-circle-line"></i>':'<i class="ri-close-circle-line"></i>' ?> <?= e($kilat['pesan']) ?></div>
<?php endif; ?>
<div class="kepala-halaman">
  <div class="judul-halaman"><?= e($quizzes['title']) ?></div>
  <div class="sub-halaman"><?= e($quizzes['description']??'') ?></div>
</div>
<div class="kotak-2">
  <div>
    <div class="kartu" style="margin-bottom:16px">
      <div class="judul-bagian mb-14"><i class="ri-information-line" style="color:var(--brand)"></i> Informasi Kuis</div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
        <div style="background:var(--permukaan2);border:1px solid var(--batas);border-radius:var(--r-sm);padding:14px">
          <div style="font-size:12px;color:var(--teks3);font-weight:700;margin-bottom:4px"><i class="ri-questionnaire-line"></i> JUMLAH SOAL</div>
          <div style="font-size:26px;font-weight:800;font-family:var(--font)"><?= count($soal) ?></div>
        </div>
        <div style="background:var(--permukaan2);border:1px solid var(--batas);border-radius:var(--r-sm);padding:14px">
          <div style="font-size:12px;color:var(--teks3);font-weight:700;margin-bottom:4px"><i class="ri-timer-line"></i> DURASI</div>
          <div style="font-size:26px;font-weight:800;font-family:var(--font)"><?= $quizzes['duration'] ?> <span style="font-size:13px;font-weight:500;color:var(--teks2)">menit</span></div>
        </div>
        <div style="background:var(--permukaan2);border:1px solid var(--batas);border-radius:var(--r-sm);padding:14px">
          <div style="font-size:12px;color:var(--teks3);font-weight:700;margin-bottom:4px"><i class="ri-repeat-line"></i> MAKS PERCOBAAN</div>
          <div style="font-size:26px;font-weight:800;font-family:var(--font)"><?= $quizzes['max_attempts'] ?></div>
        </div>
        <div style="background:var(--brand-light);border:1px solid var(--brand-border);border-radius:var(--r-sm);padding:14px">
          <div style="font-size:12px;color:var(--brand);font-weight:700;margin-bottom:4px"><i class="ri-focus-3-line"></i> NILAI LULUS</div>
          <div style="font-size:26px;font-weight:800;font-family:var(--font);color:var(--brand)"><?= $quizzes['pass_score'] ?>%</div>
        </div>
      </div>
      <?php if ($quizzes['deadline']): ?>
        <div class="pesan pesan-info" style="margin-top:14px"><i class="ri-calendar-event-line"></i> Batas waktu: <strong><?= formatTanggalJam($quizzes['deadline']) ?></strong></div>
      <?php endif; ?>
    </div>
    <?php if ($peran === 'mahasiswa'): ?>
      <?php if ($nilaiTerbaik !== null): ?>
        <div class="kartu" style="margin-bottom:16px">
          <div class="judul-bagian mb-14"><i class="ri-bar-chart-box-line" style="color:var(--brand)"></i> Nilai Terbaik Saya</div>
          <div style="text-align:center;padding:16px">
            <div class="nilai-besar <?= $nilaiTerbaik>=$quizzes['pass_score']?'lulus':'gagal' ?>"><?= round($nilaiTerbaik) ?>%</div>
            <div class="teks-kecil teks-redup" style="margin-top:6px"><?= $nilaiTerbaik>=$quizzes['pass_score']?'<i class="ri-medal-line"></i> LULUS':'<i class="ri-close-circle-line"></i> Belum Lulus' ?></div>
          </div>
          <div class="bilah-kemajuan" style="height:8px">
            <div class="isi-kemajuan <?= $nilaiTerbaik>=$quizzes['pass_score']?'hijau':'kuning' ?>" style="width:<?= min(100,round($nilaiTerbaik)) ?>%"></div>
          </div>
          <?php foreach (array_values($selesai) as $i => $pc): ?>
            <div style="display:flex;justify-content:space-between;align-items:center;padding:8px 0;border-top:1px solid var(--batas);margin-top:8px">
              <span class="teks-kecil">Percobaan <?= $i+1 ?></span>
              <div class="baris-flex">
                <span class="teks-sangat-tebal teks-kecil <?= $pc['score']>=$quizzes['pass_score']?'teks-aksen':'teks-bahaya' ?>"><?= round((float)$pc['score']) ?>%</span>
                <a href="index.php?halaman=hasil_kuis&id=<?= $quizzes['id'] ?>&percobaan=<?= $pc['id'] ?>" class="tombol tombol-sekunder tombol-kecil">Lihat</a>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
      <?php if ($bisaDikerjakan): ?>
        <div class="kartu">
          <div class="teks-sangat-tebal teks-kecil" style="margin-bottom:6px">Sisa percobaan: <?= $sisaCoba ?></div>
          <div class="teks-samar teks-xs" style="margin-bottom:14px">Timer langsung berjalan saat quizzes dimulai. Pastikan koneksi internet stabil.</div>
          <a href="index.php?halaman=kerjakan_kuis&id=<?= $quizzes['id'] ?>" class="tombol tombol-utama tombol-penuh"><i class="ri-play-circle-line"></i> Mulai Kerjakan →</a>
        </div>
      <?php elseif ($sisaCoba <= 0): ?>
        <div class="pesan pesan-galat">Jumlah percobaan sudah habis.</div>
      <?php else: ?>
        <div class="pesan pesan-galat">Batas waktu kuis sudah berakhir.</div>
      <?php endif; ?>
    <?php endif; ?>
  </div>
  <div>
    <?php if ($peran !== 'mahasiswa'): ?>
      <div class="kartu" style="margin-bottom:16px">
        <div class="judul-bagian mb-14">📝 Daftar Soal (<?= count($soal) ?>)</div>
        <?php foreach ($soal as $i => $s): ?>
          <div style="padding:10px 0;border-bottom:1px solid var(--batas)">
            <div class="teks-sangat-tebal teks-kecil" style="margin-bottom:6px"><?= $i+1 ?>. <?= e($s['question']) ?></div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:4px">
              <?php foreach(['a','b','c','d'] as $pil): ?>
                <div class="teks-xs <?= $s['correct_ans']===$pil?'teks-aksen teks-sangat-tebal':'teks-samar' ?>"
                     style="padding:3px 6px;border-radius:4px;<?= $s['correct_ans']===$pil?'background:var(--aksen-redup)':'' ?>">
                  <?= strtoupper($pil) ?>. <?= e($s['pilihan_'.$pil]) ?><?= $s['correct_ans']===$pil?' ✓':'' ?>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      <?php if (!empty($semuaPercobaan)): ?>
        <div class="kartu">
          <div class="judul-bagian mb-14"><i class="ri-trophy-line"></i> Peringkat (<?= count($semuaPercobaan) ?> peserta)</div>
          <div class="bungkus-tabel">
            <table>
              <thead><tr><th>#</th><th>Mahasiswa</th><th>NIM</th><th>Nilai</th><th>Benar</th></tr></thead>
              <tbody>
                <?php foreach ($semuaPercobaan as $i => $pc): ?>
                  <tr>
                    <td class="teks-samar mono teks-xs"><?= $i+1 ?></td>
                    <td class="teks-sangat-tebal teks-kecil"><?= e($pc['name']) ?></td>
                    <td class="mono teks-xs teks-samar"><?= e($pc['identifier']??'—') ?></td>
                    <td><span class="teks-sangat-tebal <?= $pc['score']>=$quizzes['pass_score']?'teks-aksen':'teks-bahaya' ?>"><?= round((float)$pc['score']) ?>%</span></td>
                    <td class="teks-samar teks-xs"><?= $pc['total_correct'] ?>/<?= $pc['total_questions'] ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</div>
<?php require __DIR__ . '/layout_end.php'; ?>
