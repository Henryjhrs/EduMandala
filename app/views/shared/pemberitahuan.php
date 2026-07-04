<?php
$judulHalaman = 'Pemberitahuan';
$halamanAktif = 'notifications';
require __DIR__ . '/layout.php';
$ikonJenis  = ['info'=>'<i class="ri-information-line"></i>','success'=>'<i class="ri-checkbox-circle-line"></i>','warning'=>'<i class="ri-error-warning-line"></i>','danger'=>'<i class="ri-close-circle-line"></i>'];
$warnaBadge = ['info'=>'lencana-biru','success'=>'lencana-hijau','warning'=>'lencana-kuning','danger'=>'lencana-merah'];
?>

<div class="kepala-halaman">
  <div class="judul-halaman"><i class="ri-notification-3-line" style="color:var(--brand)"></i> Pemberitahuan</div>
  <div class="sub-halaman"><?= count($notifications) ?> notifications</div>
</div>

<?php if (empty($notifications)): ?>
  <div class="kosong">
    <div class="ikon-kosong"><i class="ri-notification-3-line"></i></div>
    <div class="teks-kosong">Belum ada notifications</div>
    <div class="sub-kosong">Notifikasi tentang assignments, quizzes, dan diskusi akan muncul di sini</div>
  </div>
<?php else: ?>
  <?php foreach ($notifications as $pbt):
    $ikon  = $ikonJenis[$pbt['type']] ?? 'ℹ️';
    $badge = $warnaBadge[$pbt['type']] ?? 'lencana-abu';
  ?>
    <div class="kartu kartu-kecil" style="margin-bottom:8px;<?= !$pbt['is_read']?'border-left:3px solid var(--brand)':'' ?>">
      <div style="display:flex;align-items:flex-start;gap:14px">
        <div style="width:38px;height:38px;border-radius:10px;background:var(--permukaan2);border:1.5px solid var(--batas);display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0">
          <?= $ikon ?>
        </div>
        <div style="flex:1">
          <div style="display:flex;align-items:center;gap:8px;margin-bottom:3px">
            <span class="teks-sangat-tebal teks-kecil"><?= e($pbt['title']) ?></span>
            <?php if (!$pbt['is_read']): ?>
              <span class="lencana lencana-biru" style="font-size:10px">Baru</span>
            <?php endif; ?>
          </div>
          <div class="teks-kecil teks-redup"><?= e($pbt['message']) ?></div>
          <div class="teks-samar teks-xs" style="margin-top:4px"><?= formatTanggalJam($pbt['created_at']) ?></div>
        </div>
        <div style="display:flex;flex-direction:column;gap:6px;flex-shrink:0">
          <?php if ($pbt['link']): ?>
            <a href="<?= e($pbt['link']) ?>" class="tombol tombol-utama tombol-kecil">Buka</a>
          <?php endif; ?>
          <form method="POST" action="index.php?halaman=hapus_pemberitahuan">
            <?= inputCsrf() ?>
            <input type="hidden" name="id" value="<?= $pbt['id'] ?>">
            <button type="submit" class="tombol tombol-bahaya tombol-kecil tombol-ikon"
                    data-konfirmasi="Hapus notifications ini?"><i class="ri-delete-bin-6-line"></i></button>
          </form>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
<?php endif; ?>

<?php require __DIR__ . '/layout_end.php'; ?>
