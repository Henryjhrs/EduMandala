<?php
// app/tampilan/admin/pengguna.php
$judulHalaman = 'Kelola Pengguna';
$halamanAktif = 'pengguna_admin';
require __DIR__ . '/../shared/layout.php';
$hitungPeran = ['admin'=>0,'dosen'=>0,'mahasiswa'=>0];
foreach ($pengguna as $pg) $hitungPeran[$pg['peran']]++;
?>

<div class="kepala-halaman baris-antara">
  <div>
    <div class="judul-halaman"> Kelola Pengguna</div>
    <div class="sub-halaman">Tambah, ubah, atau hapus pengguna sistem</div>
  </div>
  <a href="index.php?halaman=buat_pengguna" class="tombol tombol-utama"><i class="ri-add-line"></i> Tambah Pengguna</a>
</div>

<?php if ($kilat['pesan']): ?>
  <div class="pesan pesan-<?= e($kilat['jenis']) ?>" style="margin-bottom:16px">
    <?= $kilat['jenis']==='sukses'?'✅':'❌' ?> <?= e($kilat['pesan']) ?>
  </div>
<?php endif; ?>

<div class="kotak-statistik" style="grid-template-columns:repeat(3,1fr);margin-bottom:20px">
  <div class="kartu-statistik stat-merah">
    <div class="ikon-statistik"><i class="ri-user-star-line"></i></div>
    <div class="nilai-statistik"><?= $hitungPeran['admin'] ?></div>
    <div class="label-statistik">Administrator</div>
  </div>
  <div class="kartu-statistik stat-biru">
    <div class="ikon-statistik"><i class="ri-user-star-line"></i></div>
    <div class="nilai-statistik"><?= $hitungPeran['dosen'] ?></div>
    <div class="label-statistik">Dosen</div>
  </div>
  <div class="kartu-statistik stat-hijau">
    <div class="ikon-statistik"><i class="ri-graduation-cap-line"></i></div>
    <div class="nilai-statistik"><?= $hitungPeran['mahasiswa'] ?></div>
    <div class="label-statistik">Mahasiswa</div>
  </div>
</div>

<div class="bungkus-tabel">
  <table>
    <thead>
      <tr>
        <th>Pengguna</th><th>Surel</th><th>NIM/NIP</th>
        <th>Peran</th><th>Terdaftar</th><th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($pengguna as $pg): ?>
        <tr>
          <td>
            <div class="baris-flex">
              <div class="avatar"><?= e($pg['avatar']) ?></div>
              <span class="teks-sangat-tebal teks-kecil"><?= e($pg['nama']) ?></span>
            </div>
          </td>
          <td class="teks-redup teks-kecil"><?= e($pg['surel']) ?></td>
          <td><span class="mono teks-xs"><?= e($pg['nomor_id'] ?? '—') ?></span></td>
          <td>
            <span class="lencana lencana-<?= $pg['peran']==='admin'?'merah':($pg['peran']==='dosen'?'biru':'hijau') ?>">
              <?= $pg['peran'] ?>
            </span>
          </td>
          <td class="teks-samar teks-xs"><?= formatTanggal($pg['dibuat_pada']) ?></td>
          <td>
            <div style="display:flex;gap:6px">
              <a href="index.php?halaman=edit_pengguna&id=<?= $pg['id'] ?>"
                 class="tombol tombol-sekunder tombol-kecil"><i class="ri-pencil-line"></i> Ubah</a>
              <?php if ((int)$pg['id'] !== Autentikasi::id()): ?>
                <form method="POST" action="index.php?halaman=hapus_pengguna" style="display:inline">
                  <?= inputCsrf() ?>
                  <input type="hidden" name="id" value="<?= $pg['id'] ?>">
                  <button type="submit" class="tombol tombol-bahaya tombol-kecil"
                          data-konfirmasi="Hapus pengguna <?= e($pg['nama']) ?>? Data tidak bisa dikembalikan.">
                    🗑 Hapus
                  </button>
                </form>
              <?php else: ?>
                <span class="teks-samar teks-xs" style="padding:6px">—</span>
              <?php endif; ?>
            </div>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php require __DIR__ . '/../shared/layout_end.php'; ?>
