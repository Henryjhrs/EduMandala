<?php
// app/tampilan/admin/announcements.php
$judulHalaman = 'Pengumuman';
$halamanAktif = 'announcements';
require __DIR__ . '/../shared/layout.php';
?>
<div class="kepala-halaman baris-antara">
  <div>
    <div class="judul-halaman"><i class="ri-megaphone-line" style="color:var(--brand)"></i> Pengumuman Global</div>
    <div class="sub-halaman">Kelola announcements untuk semua users</div>
  </div>
  <button class="tombol tombol-utama" onclick="bukaModal('modal-tambah')">+ Buat Pengumuman</button>
</div>

<?php if (!empty($galat)): ?>
  <div class="pesan pesan-galat">
    <?php foreach ($galat as $g): ?><div><i class="ri-error-warning-line"></i> <?= e($g) ?></div><?php endforeach; ?>
  </div>
<?php endif; ?>

<?php if (empty($announcements)): ?>
  <div class="kosong"><div class="ikon-kosong"><i class="ri-inbox-line"></i></div><div class="teks-kosong">Belum ada announcements</div></div>
<?php else: ?>
  <?php foreach ($announcements as $pg): ?>
    <div class="kartu kartu-kecil" style="margin-bottom:10px;border-left:3px solid var(--brand)">
      <div style="display:flex;justify-content:space-between;align-items:flex-start">
        <div style="flex:1">
          <div class="teks-sangat-tebal" style="margin-bottom:4px"><?= e($pg['title']) ?></div>
          <div class="teks-kecil teks-redup"><?= e($pg['content']) ?></div>
          <div class="teks-xs teks-samar" style="margin-top:6px">
            Oleh: <?= e($pg['nama_pembuat']) ?> · <?= formatTanggalJam($pg['created_at']) ?>
          </div>
        </div>
        <form method="POST" action="index.php?halaman=hapus_pengumuman" style="margin-left:12px;flex-shrink:0">
          <?= inputCsrf() ?>
          <input type="hidden" name="id" value="<?= $pg['id'] ?>">
          <button type="submit" class="tombol tombol-bahaya tombol-kecil tombol-ikon"
                  data-konfirmasi="Hapus announcements ini?"><i class="ri-delete-bin-6-line"></i></button>
        </form>
      </div>
    </div>
  <?php endforeach; ?>
<?php endif; ?>

<div class="latar-modal" id="modal-tambah" style="display:none">
  <div class="kotak-modal">
    <div class="judul-modal"><i class="ri-megaphone-line"></i> Buat Pengumuman
      <button class="tutup-modal" onclick="tutupModal('modal-tambah')">✕</button>
    </div>
    <form method="POST" action="index.php?halaman=announcements">
      <?= inputCsrf() ?>
      <div class="grup-form">
        <label class="label-form">Judul</label>
        <input type="text" name="title" class="masukan-form" required placeholder="Judul announcements">
      </div>
      <div class="grup-form">
        <label class="label-form">Isi Pengumuman</label>
        <textarea name="content" class="area-form" rows="4" required
                  placeholder="Tuliskan isi announcements..."></textarea>
      </div>
      <div style="display:flex;justify-content:flex-end;gap:8px">
        <button type="button" class="tombol tombol-sekunder" onclick="tutupModal('modal-tambah')">Batal</button>
        <button type="submit" class="tombol tombol-utama">Kirim Pengumuman →</button>
      </div>
    </form>
  </div>
</div>
<?php require __DIR__ . '/../shared/layout_end.php'; ?>
