<?php
// app/tampilan/bersama/rincian_tugas.php
$judulHalaman = $assignments['title'];
$halamanAktif = 'courses';
require __DIR__ . '/layout.php';
$sudahLewat_ = sudahLewat($assignments['deadline']);
?>
<div class="remah-roti">
  <a href="index.php?halaman=courses">Mata Kuliah</a><span>›</span>
  <a href="index.php?halaman=detail_matkul&id=<?= $mataKuliah['id'] ?>&tab=tugas"><?= e($mataKuliah['title']) ?></a>
  <span>›</span><span>Tugas</span>
</div>
<div class="kepala-halaman">
  <div class="baris-flex" style="gap:10px;margin-bottom:6px">
    <div class="judul-halaman"><?= e($assignments['title']) ?></div>
    <span class="lencana lencana-<?= $sudahLewat_?'merah':'hijau' ?>"><?= $sudahLewat_?'Ditutup':'Aktif' ?></span>
  </div>
  <div class="sub-halaman">Batas waktu: <strong><?= formatTanggalJam($assignments['deadline']) ?></strong> · Nilai maks: <?= $assignments['max_score'] ?></div>
</div>
<?php if ($kilat['pesan']): ?>
  <div class="pesan pesan-<?= e($kilat['jenis']) ?>"><?= $kilat['jenis']==='sukses'?'<i class="ri-checkbox-circle-line"></i>':'<i class="ri-close-circle-line"></i>' ?> <?= e($kilat['pesan']) ?></div>
<?php endif; ?>
<div class="kotak-2">
  <!-- Kiri -->
  <div>
    <div class="kartu" style="margin-bottom:16px">
      <div class="judul-bagian mb-14" style="margin-bottom:12px"><i class="ri-file-list-3-line" style="color:var(--brand)"></i> Instruksi Tugas</div>
      <p class="teks-kecil teks-redup" style="line-height:1.8"><?= nl2br(e($assignments['description'])) ?></p>
    </div>
    <?php if ($peran === 'mahasiswa'): ?>
      <?php if ($pengumpulanSaya): ?>
        <div class="kartu">
          <div class="judul-bagian mb-14" style="margin-bottom:12px"><i class="ri-upload-2-line" style="color:var(--brand)"></i> Pengumpulan Saya</div>
          <div class="baris-flex" style="margin-bottom:8px">
            <span class="teks-kecil"><i class="ri-paperclip-line"></i> <?= e($pengumpulanSaya['filename']) ?></span>
            <a href="index.php?halaman=unduh_pengumpulan&id=<?= $pengumpulanSaya['id'] ?>" class="tombol tombol-sekunder tombol-kecil"><i class="ri-download-2-line"></i> Unduh</a>
            <span class="lencana lencana-hijau">Terkumpul</span>
          </div>
          <div class="teks-xs teks-samar">Dikumpulkan: <?= formatTanggalJam($pengumpulanSaya['submitted_at']) ?></div>
          <?php if ($pengumpulanSaya['score'] !== null): ?>
            <hr>
            <div style="display:flex;justify-content:space-between;align-items:center;margin-top:12px">
              <div>
                <div class="teks-xs teks-samar">Nilai Anda</div>
                <div class="nilai-statistik teks-aksen" style="font-size:28px"><?= $pengumpulanSaya['score'] ?><span class="teks-redup teks-kecil">/<?= $assignments['max_score'] ?></span></div>
              </div>
              <?php $persen = round($pengumpulanSaya['score']/$assignments['max_score']*100); ?>
              <div style="text-align:right">
                <div class="teks-xs teks-samar"><?= $persen ?>%</div>
                <div class="bilah-kemajuan" style="width:120px;margin-top:4px">
                  <div class="isi-kemajuan <?= $persen>=70?'hijau':'' ?>" style="width:<?= $persen ?>%"></div>
                </div>
              </div>
            </div>
            <?php if ($pengumpulanSaya['feedback']): ?>
              <div class="pesan pesan-info" style="margin-top:12px">
                <div><strong>Umpan Balik Dosen:</strong><div class="teks-kecil"><?= e($pengumpulanSaya['feedback']) ?></div></div>
              </div>
            <?php endif; ?>
          <?php else: ?>
            <div class="pesan pesan-info" style="margin-top:12px">⏳ Menunggu penilaian dari dosen</div>
          <?php endif; ?>
        </div>
      <?php elseif (!$sudahLewat_): ?>
        <div class="kartu">
          <div class="judul-bagian mb-14" style="margin-bottom:12px"><i class="ri-upload-2-line"></i> Kumpulkan Tugas</div>
          <form method="POST" action="index.php?halaman=kumpulkan_tugas" enctype="multipart/form-data">
            <?= inputCsrf() ?>
            <input type="hidden" name="assignment_id" value="<?= $assignments['id'] ?>">
            <div class="grup-form">
              <label class="label-form">Berkas Tugas</label>
              <input type="file" name="berkas" class="masukan-form" required>
              <div class="bantuan-form">Format: PDF, ZIP, DOCX, dll. Maks 20 MB.</div>
            </div>
            <div class="grup-form">
              <label class="label-form">Catatan (opsional)</label>
              <textarea name="notes" class="area-form" rows="2" placeholder="Catatan untuk dosen..."></textarea>
            </div>
            <button type="submit" class="tombol tombol-utama tombol-penuh"><i class="ri-upload-2-line"></i> Kumpulkan Sekarang</button>
          </form>
        </div>
      <?php else: ?>
        <div class="pesan pesan-galat"><i class="ri-error-warning-line"></i> Batas waktu pengumpulan sudah berakhir.</div>
      <?php endif; ?>
    <?php endif; ?>
  </div>
  <!-- Kanan: daftar submissions untuk dosen/admin -->
  <?php if ($peran !== 'mahasiswa'): ?>
  <div>
    <div class="kartu">
      <div class="judul-bagian mb-14" style="margin-bottom:12px">📩 Pengumpulan (<?= count($semuaPengumpulan) ?>)</div>
      <?php if (empty($semuaPengumpulan)): ?>
        <div class="kosong" style="padding:24px"><div class="ikon-kosong"><i class="ri-inbox-line"></i></div><div class="teks-kosong">Belum ada yang mengumpulkan</div></div>
      <?php else: ?>
        <?php foreach ($semuaPengumpulan as $pg): ?>
          <div class="kartu kartu-kecil" style="margin-bottom:10px;background:var(--permukaan2)">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:8px">
              <div>
                <div class="teks-sangat-tebal teks-kecil"><?= e($pg['name']) ?></div>
                <div class="teks-samar teks-xs"><?= e($pg['identifier']??'') ?> · <?= formatTanggalJam($pg['submitted_at']) ?></div>
                <div class="baris-flex" style="margin-top:4px;gap:8px">
                  <span class="teks-utama teks-xs"><i class="ri-paperclip-line"></i> <?= e($pg['filename']) ?></span>
                  <a href="index.php?halaman=unduh_pengumpulan&id=<?= $pg['id'] ?>"
                     class="tombol tombol-sekunder tombol-kecil" style="padding:3px 9px;font-size:11px"><i class="ri-download-2-line"></i> Unduh</a>
                </div>
              </div>
              <span class="lencana lencana-<?= $pg['score']!==null?'hijau':'kuning' ?>">
                <?= $pg['score']!==null ? '<i class="ri-checkbox-circle-line"></i> '.$pg['score'] : 'Belum dinilai' ?>
              </span>
            </div>
            <form method="POST" action="index.php?halaman=beri_nilai"
                  style="border-top:1px solid var(--batas);padding-top:10px">
              <?= inputCsrf() ?>
              <input type="hidden" name="id_pengumpulan" value="<?= $pg['id'] ?>">
              <input type="hidden" name="assignment_id" value="<?= $assignments['id'] ?>">
              <div style="display:flex;gap:8px;align-items:flex-start">
                <div style="flex:1">
                  <input type="number" name="score" class="masukan-form" required
                         placeholder="Nilai (0–<?= $assignments['max_score'] ?>)"
                         value="<?= $pg['score']??'' ?>" min="0" max="<?= $assignments['max_score'] ?>"
                         style="padding:7px 10px;margin-bottom:6px">
                  <textarea name="feedback" class="area-form" rows="2"
                            placeholder="Umpan balik untuk mahasiswa..."
                            style="min-height:56px"><?= e($pg['feedback']??'') ?></textarea>
                </div>
                <button type="submit" class="tombol tombol-sukses tombol-kecil" style="margin-top:2px;flex-shrink:0"><i class="ri-checkbox-circle-line"></i> Nilai</button>
              </div>
            </form>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
  <?php endif; ?>
</div>
<?php require __DIR__ . '/layout_end.php'; ?>
