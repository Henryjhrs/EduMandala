<?php
$judulHalaman = 'Pencarian';
$halamanAktif = '';
require __DIR__ . '/layout.php';
$totalHasil = array_sum(array_map('count', $hasil));
?>

<div class="kepala-halaman">
  <div class="judul-halaman">🔍 Hasil Pencarian</div>
  <div class="sub-halaman">
    <?php if (!empty($kataCari)): ?>
      <strong><?= $totalHasil ?></strong> hasil untuk "<strong><?= e($kataCari) ?></strong>"
    <?php else: ?>
      Masukkan kata kunci untuk mencari
    <?php endif; ?>
  </div>
</div>

<form method="GET" action="index.php" style="margin-bottom:24px">
  <input type="hidden" name="halaman" value="cari">
  <div style="display:flex;gap:10px">
    <input type="text" name="q" class="masukan-form" value="<?= e($kataCari ?? '') ?>"
           placeholder="Cari mata kuliah, materials, forum..." style="flex:1;font-size:15px;padding:12px 16px" autofocus>
    <button type="submit" class="tombol tombol-utama" style="padding:12px 22px">🔍 Cari</button>
  </div>
</form>

<?php if (!empty($kataCari) && $totalHasil === 0): ?>
  <div class="kosong">
    <div class="ikon-kosong">🔍</div>
    <div class="teks-kosong">Tidak ada hasil ditemukan</div>
    <div class="sub-kosong">Coba kata kunci yang berbeda</div>
  </div>
<?php endif; ?>

<?php
$renderHasil = function(array $items, string $ikon, string $judul, callable $buatTautan) {
  if (empty($items)) return;
  echo '<div class="kartu" style="margin-bottom:16px">';
  echo '<div class="judul-bagian mb-14" style="margin-bottom:12px">' . $ikon . ' ' . $judul . ' (' . count($items) . ')</div>';
  foreach ($items as $r) {
    $tautan = $buatTautan($r);
    echo '<a href="' . e($tautan) . '" style="display:flex;align-items:center;gap:12px;padding:10px 0;border-bottom:1px solid var(--batas);text-decoration:none;color:inherit">';
    echo '<div style="width:36px;height:36px;background:var(--permukaan2);border:1.5px solid var(--batas);border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0">' . $ikon . '</div>';
    echo '<div style="flex:1;overflow:hidden"><div class="teks-sangat-tebal teks-kecil">' . e($r['nama'] ?? $r['name'] ?? '') . '</div>';
    echo '<div class="teks-samar teks-xs truncate">' . e(mb_substr($r['keterangan']??'',0,80)) . '</div></div>';
    echo '<span class="teks-utama">→</span></a>';
  }
  echo '</div>';
};

$renderHasil($hasil['courses'] ?? [], '📚', 'Mata Kuliah', fn($r) => 'index.php?halaman=detail_matkul&id='.$r['id']);
$renderHasil($hasil['materials']     ?? [], '📦', 'Materi',      fn($r) => 'index.php?halaman=detail_matkul&id='.$r['course_id'].'&tab=materi');
$renderHasil($hasil['forum']      ?? [], '💬', 'Forum',       fn($r) => 'index.php?halaman=forum_threads&id='.$r['id']);

if (!empty($hasil['users'])): ?>
  <div class="kartu">
    <div class="judul-bagian mb-14" style="margin-bottom:12px">👥 Pengguna (<?= count($hasil['users']) ?>)</div>
    <?php foreach ($hasil['users'] as $r): ?>
      <div style="display:flex;align-items:center;gap:12px;padding:10px 0;border-bottom:1px solid var(--batas)">
        <div class="avatar"><?= e(buatInisial($r['nama'] ?? $r['name'] ?? '')) ?></div>
        <div>
          <div class="teks-sangat-tebal teks-kecil"><?= e($r['nama'] ?? $r['name'] ?? '') ?></div>
          <div class="teks-samar teks-xs"><?= e($r['keterangan']) ?></div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<?php require __DIR__ . '/layout_end.php'; ?>
