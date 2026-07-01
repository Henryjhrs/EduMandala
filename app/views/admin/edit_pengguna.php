<?php
// app/views/admin/edit_pengguna.php
$judulHalaman = 'Ubah Pengguna';
$halamanAktif = 'pengguna_admin';
require __DIR__ . '/../shared/layout.php';
$peranSaatIni = $lama['peran'] ?? $pengguna['peran'];
?>
<div class="remah-roti">
  <a href="index.php?halaman=daftar_pengguna">Pengguna</a><span>›</span><span>Ubah</span>
</div>
<div class="kepala-halaman"><div class="judul-halaman"><i class="ri-pencil-line"></i> Ubah Data Pengguna</div></div>

<div style="max-width:600px">
  <?php if (!empty($galat)): ?>
    <div class="pesan pesan-galat">
      <?php foreach ($galat as $g): ?>
        <div><i class="ri-error-warning-line"></i> <?= e($g) ?></div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <form method="POST" action="index.php?halaman=edit_pengguna&id=<?= $pengguna['id'] ?>">
    <?= inputCsrf() ?>

    <!-- Info pengguna -->
    <div class="kartu" style="margin-bottom:14px">
      <div style="display:flex;align-items:center;gap:14px;padding:14px;
                  background:var(--permukaan2);border-radius:10px;margin-bottom:20px;
                  border:1.5px solid var(--batas)">
        <div class="avatar avatar-sedang"><?= e($pengguna['avatar']) ?></div>
        <div>
          <div class="teks-sangat-tebal"><?= e($pengguna['nama']) ?></div>
          <div class="teks-samar teks-xs">
            <?= e($pengguna['surel']) ?> · Terdaftar <?= formatTanggal($pengguna['dibuat_pada']) ?>
          </div>
        </div>
      </div>

      <div class="baris-form">
        <div class="grup-form">
          <label class="label-form">Nama Lengkap</label>
          <input type="text" name="nama" class="masukan-form" required
                 value="<?= e($lama['nama'] ?? $pengguna['nama']) ?>">
        </div>
        <div class="grup-form">
          <label class="label-form">Peran</label>
          <select name="peran" id="pilihan-peran" class="pilihan-form" required>
            <?php foreach (['admin'=>'Administrator','dosen'=>'Dosen','mahasiswa'=>'Mahasiswa'] as $val=>$lbl): ?>
              <option value="<?= $val ?>"
                <?= ($lama['peran'] ?? $pengguna['peran']) === $val ? 'selected' : '' ?>>
                <?= $lbl ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="grup-form">
        <label class="label-form">Surel</label>
        <input type="email" name="surel" class="masukan-form" required
               value="<?= e($lama['surel'] ?? $pengguna['surel']) ?>">
      </div>
      <div class="grup-form">
        <label class="label-form">NIM / NIP</label>
        <input type="text" name="nomor_id" class="masukan-form mono"
               value="<?= e($lama['nomor_id'] ?? $pengguna['nomor_id']) ?>">
      </div>
      <hr>
      <div class="baris-form">
        <div class="grup-form">
          <label class="label-form">Kata Sandi Baru <span class="teks-samar">(opsional)</span></label>
          <input type="password" name="sandi_baru" class="masukan-form"
                 placeholder="Kosongkan jika tidak diubah">
          <div class="bantuan-form">Min. 6 karakter</div>
        </div>
        <div class="grup-form">
          <label class="label-form">Konfirmasi Kata Sandi</label>
          <input type="password" name="konfirmasi_sandi" class="masukan-form"
                 placeholder="Ulangi kata sandi baru">
        </div>
      </div>
    </div>

    <!-- ═══ SEKSI MATA KULIAH (hanya untuk mahasiswa) ═════════════════ -->
    <div id="seksi-matkul" style="<?= $peranSaatIni !== 'mahasiswa' ? 'display:none' : '' ?>">
      <div class="kartu" style="padding:0;overflow:hidden;margin-bottom:14px">

        <div style="padding:13px 16px;background:var(--permukaan2);border-bottom:1px solid var(--batas);
                    display:flex;align-items:center;justify-content:space-between">
          <div style="display:flex;align-items:center;gap:9px">
            <i class="ri-book-2-line" style="color:var(--brand);font-size:16px"></i>
            <span class="teks-sangat-tebal">Mata Kuliah yang Diikuti</span>
          </div>
          <label style="display:flex;align-items:center;gap:7px;cursor:pointer;font-size:13px;font-weight:600;color:var(--teks2)">
            <input type="checkbox" id="pilih-semua-matkul"
                   style="width:15px;height:15px;accent-color:var(--brand)">
            Pilih Semua
          </label>
        </div>

        <?php if (empty($semuaMatkul)): ?>
          <div class="kosong" style="padding:24px">
            <div class="ikon-kosong"><i class="ri-inbox-line"></i></div>
            <div class="teks-kosong">Belum ada mata kuliah</div>
          </div>
        <?php else: ?>
          <?php foreach ($semuaMatkul as $i => $mk):
            $checked = in_array((int)$mk['id'], array_map('intval', $terdaftarIds), true);
          ?>
            <label for="mk-<?= $mk['id'] ?>"
                   style="display:flex;align-items:center;gap:12px;padding:11px 16px;
                          cursor:pointer;transition:background .12s;
                          border-bottom:<?= $i < count($semuaMatkul)-1 ? '1px solid var(--batas)' : 'none' ?>;
                          <?= $checked ? 'background:rgba(249,115,22,.04)' : '' ?>">
              <input type="checkbox"
                     id="mk-<?= $mk['id'] ?>"
                     name="matkul[]"
                     value="<?= $mk['id'] ?>"
                     class="ceklis-mk"
                     <?= $checked ? 'checked' : '' ?>
                     style="width:16px;height:16px;accent-color:var(--brand);flex-shrink:0">
              <div style="flex:1;min-width:0">
                <div style="display:flex;align-items:center;gap:7px">
                  <span class="mono"
                        style="font-size:10.5px;background:var(--brand-light);color:var(--brand);
                               padding:1px 7px;border-radius:4px;font-weight:700">
                    <?= e($mk['kode']) ?>
                  </span>
                  <span class="teks-sangat-tebal" style="font-size:13px"><?= e($mk['judul']) ?></span>
                </div>
                <div class="teks-samar" style="font-size:11.5px;margin-top:2px">
                  <i class="ri-user-star-line"></i> <?= e($mk['nama_dosen'] ?? '—') ?>
                  &nbsp;·&nbsp; <?= (int)($mk['sks'] ?? 0) ?> SKS
                </div>
              </div>
              <?php if ($checked): ?>
                <span class="lencana lencana-hijau" style="font-size:11px;flex-shrink:0">
                  <i class="ri-checkbox-circle-fill"></i> Terdaftar
                </span>
              <?php else: ?>
                <span class="lencana lencana-abu" style="font-size:11px;flex-shrink:0">Belum</span>
              <?php endif; ?>
            </label>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>

    <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:4px">
      <a href="index.php?halaman=daftar_pengguna" class="tombol tombol-sekunder">Batal</a>
      <button type="submit" class="tombol tombol-utama">
        <i class="ri-save-line"></i> Simpan Perubahan
      </button>
    </div>
  </form>
</div>

<script>
// Tampilkan / sembunyikan seksi matkul sesuai peran
document.getElementById('pilihan-peran').addEventListener('change', function() {
  document.getElementById('seksi-matkul').style.display =
    this.value === 'mahasiswa' ? '' : 'none';
});

// Pilih semua / batal semua
document.getElementById('pilih-semua-matkul').addEventListener('change', function() {
  document.querySelectorAll('.ceklis-mk').forEach(cb => cb.checked = this.checked);
});

// Sinkron indeterminate
function sinkronPilihSemua() {
  const total   = document.querySelectorAll('.ceklis-mk').length;
  const checked = document.querySelectorAll('.ceklis-mk:checked').length;
  const pa      = document.getElementById('pilih-semua-matkul');
  if (!pa) return;
  pa.checked       = checked === total && total > 0;
  pa.indeterminate = checked > 0 && checked < total;
}
document.querySelectorAll('.ceklis-mk').forEach(cb => cb.addEventListener('change', sinkronPilihSemua));
sinkronPilihSemua();
</script>

<?php require __DIR__ . '/../shared/layout_end.php'; ?>
