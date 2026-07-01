<?php
// app/views/admin/kelola_pendaftaran.php
$judulHalaman = 'Kelola Pendaftaran';
$halamanAktif = 'pengguna_admin';
require __DIR__ . '/../shared/layout.php';
?>

<div class="remah-roti">
  <a href="index.php?halaman=daftar_pengguna">Pengguna</a>
  <span>›</span>
  <span>Kelola Pendaftaran</span>
</div>

<div class="kepala-halaman baris-antara">
  <div>
    <div class="judul-halaman">Pendaftaran Mata Kuliah</div>
    <div class="sub-halaman">Centang mata kuliah yang diikuti oleh mahasiswa ini</div>
  </div>
  <a href="index.php?halaman=daftar_pengguna" class="tombol tombol-sekunder">
    <i class="ri-arrow-left-line"></i> Kembali
  </a>
</div>

<?php if ($kilat['pesan']): ?>
  <div class="pesan pesan-<?= e($kilat['jenis']) ?>" style="margin-bottom:16px">
    <?= $kilat['jenis']==='sukses'
      ? '<i class="ri-checkbox-circle-line"></i>'
      : '<i class="ri-error-warning-line"></i>' ?>
    <?= e($kilat['pesan']) ?>
  </div>
<?php endif; ?>

<div style="max-width:680px">

  <!-- Info mahasiswa -->
  <div class="kartu" style="margin-bottom:18px">
    <div style="display:flex;align-items:center;gap:14px">
      <div class="avatar avatar-sedang"><?= e($pengguna['avatar']) ?></div>
      <div>
        <div class="teks-sangat-tebal" style="font-size:15px"><?= e($pengguna['nama']) ?></div>
        <div class="teks-samar teks-xs">
          <?= e($pengguna['surel']) ?> &nbsp;·&nbsp;
          NIM <span class="mono"><?= e($pengguna['nomor_id'] ?? '—') ?></span>
        </div>
      </div>
      <span class="lencana lencana-hijau" style="margin-left:auto">
        <?= count($terdaftarIds) ?> dari <?= count($semuaMatkul) ?> matkul
      </span>
    </div>
  </div>

  <!-- Form ceklis -->
  <form method="POST" action="index.php?halaman=kelola_pendaftaran&id=<?= $pengguna['id'] ?>">
    <?= inputCsrf() ?>

    <div class="kartu" style="padding:0;overflow:hidden">

      <!-- Header tabel -->
      <div style="padding:12px 18px;background:var(--permukaan2);border-bottom:1px solid var(--batas);
                  display:flex;align-items:center;gap:10px">
        <input type="checkbox" id="pilih-semua" style="width:16px;height:16px;accent-color:var(--brand)">
        <label for="pilih-semua" class="teks-sangat-tebal teks-kecil" style="cursor:pointer;user-select:none">
          Pilih / Batal Semua
        </label>
      </div>

      <?php if (empty($semuaMatkul)): ?>
        <div class="kosong" style="padding:32px">
          <div class="ikon-kosong"><i class="ri-inbox-line"></i></div>
          <div class="teks-kosong">Belum ada mata kuliah</div>
        </div>
      <?php else: ?>
        <?php foreach ($semuaMatkul as $i => $mk):
          $checked = in_array((int)$mk['id'], array_map('intval', $terdaftarIds), true);
        ?>
          <label for="mk-<?= $mk['id'] ?>"
                 style="display:flex;align-items:center;gap:14px;padding:13px 18px;cursor:pointer;
                        border-bottom:<?= $i < count($semuaMatkul)-1 ? '1px solid var(--batas)' : 'none' ?>;
                        transition:background .12s;
                        <?= $checked ? 'background:rgba(249,115,22,.04)' : '' ?>"
                 class="baris-matkul"
                 onmouseover="this.style.background='var(--permukaan2)'"
                 onmouseout="this.style.background='<?= $checked ? 'rgba(249,115,22,.04)' : 'transparent' ?>'">

            <input type="checkbox"
                   id="mk-<?= $mk['id'] ?>"
                   name="matkul[]"
                   value="<?= $mk['id'] ?>"
                   class="ceklis-matkul"
                   <?= $checked ? 'checked' : '' ?>
                   style="width:17px;height:17px;accent-color:var(--brand);flex-shrink:0">

            <div style="flex:1;min-width:0">
              <div style="display:flex;align-items:center;gap:8px;margin-bottom:2px">
                <span class="mono" style="font-size:11px;background:var(--brand-light);color:var(--brand);
                      padding:2px 8px;border-radius:5px;font-weight:700"><?= e($mk['kode']) ?></span>
                <span class="teks-sangat-tebal" style="font-size:13.5px"><?= e($mk['judul']) ?></span>
              </div>
              <div class="teks-samar" style="font-size:12px">
                <i class="ri-user-star-line"></i> <?= e($mk['nama_dosen'] ?? '—') ?>
                &nbsp;·&nbsp; <?= (int)($mk['sks'] ?? 0) ?> SKS
                &nbsp;·&nbsp; <?= e($mk['semester'] ?? '—') ?>
              </div>
            </div>

            <?php if ($checked): ?>
              <span class="lencana lencana-hijau" style="flex-shrink:0">
                <i class="ri-checkbox-circle-fill"></i> Terdaftar
              </span>
            <?php else: ?>
              <span class="lencana lencana-abu" style="flex-shrink:0">
                <i class="ri-checkbox-blank-circle-line"></i> Belum
              </span>
            <?php endif; ?>
          </label>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <?php if (!empty($semuaMatkul)): ?>
      <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:16px">
        <a href="index.php?halaman=daftar_pengguna" class="tombol tombol-sekunder">
          Batal
        </a>
        <button type="submit" class="tombol tombol-utama">
          <i class="ri-save-line"></i> Simpan Perubahan
        </button>
      </div>
    <?php endif; ?>
  </form>
</div>

<script>
// Pilih semua / batal semua
document.getElementById('pilih-semua').addEventListener('change', function() {
  document.querySelectorAll('.ceklis-matkul').forEach(cb => cb.checked = this.checked);
});
// Sinkron status "pilih semua" saat ceklis individual diubah
document.querySelectorAll('.ceklis-matkul').forEach(cb => {
  cb.addEventListener('change', function() {
    const total   = document.querySelectorAll('.ceklis-matkul').length;
    const checked = document.querySelectorAll('.ceklis-matkul:checked').length;
    const pa      = document.getElementById('pilih-semua');
    pa.checked       = checked === total;
    pa.indeterminate = checked > 0 && checked < total;
  });
});
// Set indeterminate awal
(function() {
  const total   = document.querySelectorAll('.ceklis-matkul').length;
  const checked = document.querySelectorAll('.ceklis-matkul:checked').length;
  const pa      = document.getElementById('pilih-semua');
  pa.checked       = checked === total && total > 0;
  pa.indeterminate = checked > 0 && checked < total;
})();
</script>

<?php require __DIR__ . '/../shared/layout_end.php'; ?>
