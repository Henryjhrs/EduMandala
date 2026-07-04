<?php
// app/views/shared/daftar_matkul.php
$judulHalaman = 'Mata Kuliah';
$halamanAktif = 'courses';
require __DIR__ . '/layout.php';
?>
<div class="kepala-halaman baris-antara">
  <div>
    <div class="judul-halaman">Mata Kuliah</div>
    <div class="sub-halaman">
      <?= $peran==='admin' ? 'Semua mata kuliah dalam sistem'
        : ($peran==='dosen' ? 'Mata kuliah yang Anda ampu'
        : 'Semua mata kuliah tersedia — klik <b>Daftar</b> untuk bergabung') ?>
    </div>
  </div>
  <?php if ($peran==='admin'): ?>
    <a href="index.php?halaman=buat_matkul" class="tombol tombol-utama">
      <i class="ri-add-line"></i> Tambah
    </a>
  <?php endif; ?>
</div>

<?php if (empty($mataKuliah)): ?>
  <div class="kosong">
    <div class="ikon-kosong"><i class="ri-inbox-line"></i></div>
    <div class="teks-kosong">Belum ada mata kuliah</div>
    <?php if ($peran==='admin'): ?>
      <a href="index.php?halaman=buat_matkul" class="tombol tombol-utama" style="margin-top:12px">
        <i class="ri-add-line"></i> Tambah Mata Kuliah
      </a>
    <?php endif; ?>
  </div>
<?php else: ?>
  <?php
    // Untuk mahasiswa: pisah yang sudah daftar dan belum
    $sudahDaftar = $belumDaftar = [];
    if ($peran === 'mahasiswa') {
      foreach ($mataKuliah as $mk) {
        if ($mk['sudah_daftar']) $sudahDaftar[] = $mk;
        else                     $belumDaftar[] = $mk;
      }
    }
  ?>

  <?php if ($peran === 'mahasiswa'): ?>
    <!-- Mata Kuliah yang Sudah Diikuti -->
    <?php if (!empty($sudahDaftar)): ?>
      <div class="kepala-bagian">
        <div class="judul-bagian">
          <i class="ri-bookmark-fill" style="color:var(--brand)"></i>
          Mata Kuliah Saya (<?= count($sudahDaftar) ?>)
        </div>
      </div>
      <div class="kotak-otomatis" style="margin-bottom:28px">
        <?php foreach ($sudahDaftar as $mk): ?>
          <a href="index.php?halaman=detail_matkul&id=<?= $mk['id'] ?>" class="kartu-matkul">
            <div style="display:flex;justify-content:space-between;align-items:center">
              <span class="kode-matkul"><?= e($mk['code']) ?></span>
              <span class="lencana lencana-hijau"><?= $mk['credits'] ?> SKS</span>
            </div>
            <div class="judul-matkul"><?= e($mk['title']) ?></div>
            <div class="desc-matkul"><?= e($mk['description']??'') ?></div>
            <hr>
            <div style="display:flex;justify-content:space-between;font-size:13px;color:var(--teks3);font-weight:600">
              <span><i class="ri-user-star-line"></i> <?= e($mk['nama_dosen']??'') ?></span>
              <span class="lencana lencana-hijau" style="font-size:11px">
                <i class="ri-checkbox-circle-fill"></i> Terdaftar
              </span>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="pesan pesan-info" style="margin-bottom:20px">
        <i class="ri-information-line"></i>
        Anda belum terdaftar di mata kuliah apapun. Pilih mata kuliah di bawah lalu klik <b>Daftar</b>.
      </div>
    <?php endif; ?>

    <!-- Mata Kuliah Tersedia (belum daftar) -->
    <?php if (!empty($belumDaftar)): ?>
      <div class="kepala-bagian">
        <div class="judul-bagian">
          <i class="ri-book-2-line" style="color:var(--teks2)"></i>
          Mata Kuliah Tersedia (<?= count($belumDaftar) ?>)
        </div>
      </div>
      <div class="kotak-otomatis">
        <?php foreach ($belumDaftar as $mk): ?>
          <div class="kartu-matkul" style="opacity:.82;border-style:dashed">
            <div style="display:flex;justify-content:space-between;align-items:center">
              <span class="kode-matkul"><?= e($mk['code']) ?></span>
              <span class="lencana lencana-abu"><?= $mk['credits'] ?> SKS</span>
            </div>
            <div class="judul-matkul"><?= e($mk['title']) ?></div>
            <div class="desc-matkul"><?= e($mk['description']??'') ?></div>
            <hr>
            <div style="display:flex;justify-content:space-between;align-items:center;font-size:13px;font-weight:600;color:var(--teks3)">
              <span><i class="ri-user-star-line"></i> <?= e($mk['nama_dosen']??'') ?></span>
              <form method="POST" action="index.php?halaman=daftarkan_matkul" style="margin:0">
                <?= inputCsrf() ?>
                <input type="hidden" name="course_id" value="<?= $mk['id'] ?>">
                <button type="submit" class="tombol tombol-utama tombol-kecil">
                  <i class="ri-add-circle-line"></i> Daftar
                </button>
              </form>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

  <?php else: ?>
    <!-- Admin / Dosen -->
    <div class="kotak-otomatis">
      <?php foreach ($mataKuliah as $mk): ?>
        <?php if ($peran === 'admin'): ?>
          <div class="kartu-matkul" style="display:flex;flex-direction:column">
            <a href="index.php?halaman=detail_matkul&id=<?= $mk['id'] ?>" style="text-decoration:none;color:inherit">
              <div style="display:flex;justify-content:space-between;align-items:center">
                <span class="kode-matkul"><?= e($mk['code']) ?></span>
                <span class="lencana lencana-biru"><?= $mk['credits'] ?> SKS</span>
              </div>
              <div class="judul-matkul"><?= e($mk['title']) ?></div>
              <div class="desc-matkul"><?= e($mk['description']??'') ?></div>
            </a>
            <hr>
            <div style="display:flex;justify-content:space-between;align-items:center;font-size:13px;color:var(--teks3);font-weight:600;margin-bottom:10px">
              <span><i class="ri-user-star-line"></i> <?= e($mk['nama_dosen']??'') ?></span>
              <span><i class="ri-group-line"></i> <?= $mk['jumlah_mahasiswa']??0 ?> mhs</span>
            </div>
            <div style="display:flex;gap:6px">
              <a href="index.php?halaman=edit_matkul&id=<?= $mk['id'] ?>"
                 class="tombol tombol-sekunder tombol-kecil" style="flex:1">✏️ Ubah</a>
              <form method="POST" action="index.php?halaman=hapus_matkul" style="flex:1">
                <?= inputCsrf() ?>
                <input type="hidden" name="id" value="<?= $mk['id'] ?>">
                <button type="submit" class="tombol tombol-bahaya tombol-kecil" style="width:100%"
                        data-konfirmasi="Hapus mata kuliah <?= e($mk['title']) ?>? Semua materials, assignments, quizzes, forum, dan enrollments mahasiswa di dalamnya akan ikut terhapus dan tidak bisa dikembalikan.">
                  🗑 Hapus
                </button>
              </form>
            </div>
          </div>
        <?php else: ?>
          <a href="index.php?halaman=detail_matkul&id=<?= $mk['id'] ?>" class="kartu-matkul">
            <div style="display:flex;justify-content:space-between;align-items:center">
              <span class="kode-matkul"><?= e($mk['code']) ?></span>
              <span class="lencana lencana-biru"><?= $mk['credits'] ?> SKS</span>
            </div>
            <div class="judul-matkul"><?= e($mk['title']) ?></div>
            <div class="desc-matkul"><?= e($mk['description']??'') ?></div>
            <hr>
            <div style="display:flex;justify-content:space-between;font-size:13px;color:var(--teks3);font-weight:600">
              <span><i class="ri-user-star-line"></i> <?= e($mk['nama_dosen']??'') ?></span>
              <span><i class="ri-group-line"></i> <?= $mk['jumlah_mahasiswa']??0 ?> mhs</span>
            </div>
          </a>
        <?php endif; ?>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
<?php endif; ?>
<?php require __DIR__ . '/layout_end.php'; ?>
