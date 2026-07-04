<?php
// app/tampilan/admin/edit_mata_kuliah.php
$judulHalaman = 'Ubah Mata Kuliah';
$halamanAktif = 'courses';
require __DIR__ . '/../shared/layout.php';
?>
<div class="remah-roti">
  <a href="index.php?halaman=courses">Mata Kuliah</a><span>›</span><span>Ubah</span>
</div>
<div class="kepala-halaman"><div class="judul-halaman">✏️ Ubah Mata Kuliah</div></div>

<div style="max-width:600px">
  <?php if (!empty($galat)): ?>
    <div class="pesan pesan-galat">
      <?php foreach ($galat as $g): ?><div><i class="ri-error-warning-line"></i> <?= e($g) ?></div><?php endforeach; ?>
    </div>
  <?php endif; ?>
  <div class="kartu">
    <form method="POST" action="index.php?halaman=edit_matkul&id=<?= $mk['id'] ?>">
      <?= inputCsrf() ?>
      <div class="baris-form">
        <div class="grup-form">
          <label class="label-form">Kode Mata Kuliah</label>
          <input type="text" name="code" class="masukan-form mono" required
                 placeholder="TI301" value="<?= e($lama['code'] ?? '') ?>">
          <div class="bantuan-form">Huruf kapital dan angka, 2–10 karakter (contoh: TI301)</div>
        </div>
        <div class="grup-form">
          <label class="label-form">SKS</label>
          <input type="number" name="credits" class="masukan-form" required
                 min="1" max="6" value="<?= e($lama['credits'] ?? 3) ?>">
        </div>
      </div>
      <div class="grup-form">
        <label class="label-form">Nama Mata Kuliah</label>
        <input type="text" name="title" class="masukan-form" required
               placeholder="Pemrograman Web" value="<?= e($lama['title'] ?? '') ?>">
      </div>
      <div class="grup-form">
        <label class="label-form">Deskripsi</label>
        <textarea name="description" class="area-form"
                  placeholder="Deskripsi singkat mata kuliah..."><?= e($lama['description'] ?? '') ?></textarea>
      </div>
      <div class="baris-form">
        <div class="grup-form">
          <label class="label-form">Kategori / Jurusan</label>
          <input type="text" name="category" class="masukan-form"
                 placeholder="Teknik Informatika" value="<?= e($lama['category'] ?? '') ?>">
        </div>
        <div class="grup-form">
          <label class="label-form">Semester</label>
          <input type="text" name="semester" class="masukan-form"
                 placeholder="Ganjil 2024/2025" value="<?= e($lama['semester'] ?? '') ?>">
        </div>
      </div>
      <div class="grup-form">
        <label class="label-form">Dosen Pengampu</label>
        <select name="dosen_id" class="pilihan-form" required>
          <option value="">— Pilih Dosen —</option>
          <?php foreach ($dosens as $d): ?>
            <option value="<?= $d['id'] ?>" <?= ($lama['dosen_id']??'')==$d['id']?'selected':'' ?>>
              <?= e($d['name']) ?> (<?= e($d['identifier'] ?? '') ?>)
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:8px">
        <a href="index.php?halaman=courses" class="tombol tombol-sekunder">Batal</a>
        <button type="submit" class="tombol tombol-utama"><i class="ri-save-line"></i> Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>
<?php require __DIR__ . '/../shared/layout_end.php'; ?>
