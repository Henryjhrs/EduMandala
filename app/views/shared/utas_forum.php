<?php
// app/tampilan/bersama/utas_forum.php
$judulHalaman = 'Forum Diskusi';
$halamanAktif = 'mata_kuliah';
require __DIR__ . '/layout.php';

// BUG-FIX: null-safe – mataKuliah sudah dijamin ada oleh controller
$idMatkul    = (int)($mataKuliah['id'] ?? 0);
$judulMatkul = $mataKuliah['judul'] ?? 'Mata Kuliah';
?>
<div class="remah-roti">
  <a href="index.php?halaman=detail_matkul&id=<?= $idMatkul ?>&tab=forum"><?= e($judulMatkul) ?></a>
  <span>›</span><span>Forum</span>
</div>
<?php if ($kilat['pesan']): ?>
  <div class="pesan pesan-<?= e($kilat['jenis']) ?>"><i class="ri-checkbox-circle-line"></i> <?= e($kilat['pesan']) ?></div>
<?php endif; ?>
<div style="max-width:800px">
  <div class="kartu" style="margin-bottom:16px">
    <div style="display:flex;align-items:flex-start;gap:14px;margin-bottom:14px">
      <div class="avatar avatar-sedang"><?= e($utas['avatar']??'?') ?></div>
      <div style="flex:1">
        <h2 style="font-size:18px;font-weight:900;margin-bottom:4px"><?= e($utas['judul']) ?></h2>
        <div class="baris-flex" style="font-size:12px;color:var(--teks3);font-weight:600;gap:12px;flex-wrap:wrap">
          <span><?= e($utas['nama_penulis']) ?></span>
          <span class="lencana lencana-<?= $utas['peran_penulis']==='dosen'?'biru':'abu' ?>" style="font-size:10px"><?= $utas['peran_penulis'] ?></span>
          <span><i class="ri-calendar-2-line"></i> <?= formatTanggalJam($utas['dibuat_pada']) ?></span>
          <span><i class="ri-eye-line"></i> <?= $utas['jumlah_dilihat'] ?></span>
        </div>
      </div>
    </div>
    <div class="teks-kecil teks-redup" style="line-height:1.8;padding-left:58px"><?= nl2br(e($utas['isi'])) ?></div>
  </div>

  <div class="judul-bagian mb-14" style="margin-bottom:12px"><i class="ri-discuss-line" style="color:var(--brand)"></i> <?= count($balasan) ?> Balasan</div>

  <?php if (empty($balasan)): ?>
    <div class="kosong" style="padding:32px"><div class="ikon-kosong"><i class="ri-discuss-line"></i></div><div class="teks-kosong">Belum ada balasan</div><div class="sub-kosong">Jadilah yang pertama menjawab!</div></div>
  <?php else: ?>
    <div class="kartu" style="margin-bottom:16px">
      <?php foreach ($balasan as $b): ?>
        <div class="item-balasan <?= $b['jawaban_terbaik']?'jawaban-terbaik':'' ?>">
          <div class="avatar" style="flex-shrink:0"><?= e($b['avatar']??'?') ?></div>
          <div style="flex:1">
            <div class="baris-flex" style="gap:8px;margin-bottom:3px">
              <span class="nama-penulis"><?= e($b['nama_penulis']) ?></span>
              <span class="lencana lencana-<?= $b['peran_penulis']==='dosen'?'biru':'abu' ?>" style="font-size:10px"><?= $b['peran_penulis'] ?></span>
              <?php if ($b['jawaban_terbaik']): ?><span class="lencana lencana-hijau" style="font-size:10px"><i class="ri-checkbox-circle-line"></i> Jawaban Terbaik</span><?php endif; ?>
            </div>
            <div class="waktu-balasan"><?= formatTanggalJam($b['dibuat_pada']) ?></div>
            <div class="isi-balasan"><?= nl2br(e($b['isi'])) ?></div>
            <?php if (!$b['jawaban_terbaik'] && ($peran==='dosen'||$peran==='admin'||Autentikasi::id()===(int)$utas['id_pengguna'])): ?>
              <form method="POST" action="index.php?halaman=tandai_terbaik" style="margin-top:8px">
                <?= inputCsrf() ?>
                <input type="hidden" name="id_balasan" value="<?= $b['id'] ?>">
                <input type="hidden" name="id_utas" value="<?= $utas['id'] ?>">
                <button type="submit" class="tombol tombol-hantu tombol-kecil"><i class="ri-star-line"></i> Tandai Terbaik</button>
              </form>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <div class="kartu">
    <div class="judul-bagian mb-14"><i class="ri-edit-line" style="color:var(--brand)"></i> Tulis Balasan</div>
    <form method="POST" action="index.php?halaman=balas_utas">
      <?= inputCsrf() ?>
      <input type="hidden" name="id_utas" value="<?= $utas['id'] ?>">
      <div class="grup-form">
        <textarea name="isi" class="area-form" rows="4" required
                  placeholder="Tulis balasan Anda... (min. 3 karakter)"></textarea>
      </div>
      <div style="display:flex;justify-content:flex-end">
        <button type="submit" class="tombol tombol-utama">Kirim Balasan →</button>
      </div>
    </form>
  </div>
</div>
<?php require __DIR__ . '/layout_end.php'; ?>
