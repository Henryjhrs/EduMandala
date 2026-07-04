<?php
// app/tampilan/admin/buat_pengguna.php
$judulHalaman = 'Tambah Pengguna';
$halamanAktif = 'pengguna_admin';
require __DIR__ . '/../shared/layout.php';
?>
<div class="remah-roti">
  <a href="index.php?halaman=daftar_pengguna">Pengguna</a><span>›</span><span>Tambah</span>
</div>
<div class="kepala-halaman"><div class="judul-halaman"><i class="ri-add-line"></i> Tambah Pengguna Baru</div></div>

<div style="max-width:560px">
  <?php if (!empty($galat)): ?>
    <div class="pesan pesan-galat">
      <div><?php foreach ($galat as $g): ?><div><i class="ri-error-warning-line"></i> <?= e($g) ?></div><?php endforeach; ?></div>
    </div>
  <?php endif; ?>
  <div class="kartu">
    <form method="POST" action="index.php?halaman=buat_pengguna">
      <?= inputCsrf() ?>
      <div class="baris-form">
        <div class="grup-form">
          <label class="label-form">Nama Lengkap</label>
          <input type="text" name="name" class="masukan-form" required
                 placeholder="Dr. Budi Santoso" value="<?= e($lama['name'] ?? '') ?>">
        </div>
        <div class="grup-form">
          <label class="label-form">Peran</label>
          <select name="role" class="pilihan-form" required>
            <option value="">— Pilih Peran —</option>
            <?php foreach (['admin'=>'⚙️ Administrator','dosen'=>'👨‍🏫 Dosen','mahasiswa'=>'🎓 Mahasiswa'] as $nilai=>$label): ?>
              <option value="<?= $nilai ?>" <?= ($lama['role']??'')===$nilai?'selected':'' ?>><?= $label ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="grup-form">
        <label class="label-form">Surel</label>
        <input type="email" name="email" class="masukan-form" required
               placeholder="nama@edumandala.id" value="<?= e($lama['email'] ?? '') ?>">
      </div>
      <div class="baris-form">
        <div class="grup-form">
          <label class="label-form">Kata Sandi</label>
          <input type="password" name="password" class="masukan-form" required placeholder="Min. 6 karakter">
          <div class="bantuan-form">Akan di-hash dengan bcrypt</div>
        </div>
        <div class="grup-form">
          <label class="label-form">Konfirmasi Kata Sandi</label>
          <input type="password" name="konfirmasi_sandi" class="masukan-form" required placeholder="Ulangi kata sandi">
        </div>
      </div>
      <div class="grup-form">
        <label class="label-form">NIM / NIP (opsional)</label>
        <input type="text" name="identifier" class="masukan-form mono"
               placeholder="2021001 / NIP001" value="<?= e($lama['identifier'] ?? '') ?>">
      </div>
      <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:8px">
        <a href="index.php?halaman=daftar_pengguna" class="tombol tombol-sekunder">Batal</a>
        <button type="submit" class="tombol tombol-utama">Simpan Pengguna →</button>
      </div>
    </form>
  </div>
</div>
<?php require __DIR__ . '/../shared/layout_end.php'; ?>
