<?php
// app/tampilan/bersama/rincian_matkul.php
$judulHalaman = $mataKuliah['judul'];
$halamanAktif = 'mata_kuliah';
require __DIR__ . '/layout.php';
$ikonJenis  = ['pdf'=>'<i class="ri-file-pdf-2-line"></i>','video'=>'<i class="ri-play-circle-line"></i>','ppt'=>'<i class="ri-slideshow-3-line"></i>','doc'=>'<i class="ri-file-word-2-line"></i>','zip'=>'<i class="ri-file-zip-line"></i>','lainnya'=>'<i class="ri-file-3-line"></i>'];
$kelasJenis = ['pdf'=>'jenis-pdf','video'=>'jenis-video','ppt'=>'jenis-ppt','doc'=>'jenis-doc','zip'=>'jenis-zip','lainnya'=>'jenis-lainnya'];
?>

<div class="remah-roti">
  <a href="index.php?halaman=mata_kuliah">Mata Kuliah</a>
  <span>›</span><span><?= e($mataKuliah['judul']) ?></span>
</div>

<?php if ($kilat['pesan']): ?>
  <div class="pesan pesan-<?= e($kilat['jenis']) ?>" style="margin-bottom:16px">
    <?= $kilat['jenis']==='sukses'?'<i class="ri-checkbox-circle-line"></i>':'<i class="ri-close-circle-line"></i>' ?> <?= e($kilat['pesan']) ?>
  </div>
<?php endif; ?>

<!-- Header Mata Kuliah -->
<div class="kartu" style="margin-bottom:20px">
  <div style="display:flex;justify-content:space-between;align-items:flex-start">
    <div>
      <div class="baris-flex" style="gap:8px;margin-bottom:8px">
        <span class="kode-matkul"><?= e($mataKuliah['kode']) ?></span>
        <span class="lencana lencana-biru"><?= $mataKuliah['sks'] ?> SKS</span>
        <span class="lencana lencana-abu"><?= e($mataKuliah['kategori']??'') ?></span>
      </div>
      <h2 style="font-size:20px;font-weight:900;margin-bottom:6px"><?= e($mataKuliah['judul']) ?></h2>
      <p class="teks-redup teks-kecil"><?= e($mataKuliah['deskripsi']??'') ?></p>
      <div class="baris-flex" style="margin-top:10px;gap:16px;font-size:13px;color:var(--teks3);font-weight:600">
        <span><i class="ri-user-star-line"></i> <?= e($mataKuliah['nama_dosen']) ?></span>
        <span><i class="ri-group-line"></i> <?= count($mahasiswa) ?> mahasiswa</span>
        <span><i class="ri-calendar-2-line"></i> <?= e($mataKuliah['semester']??'') ?></span>
      </div>
    </div>
  </div>
</div>

<!-- Tab Navigasi -->
<div class="tab-nav">
  <?php
  $daftarTab = ['materi'=>'<i class="ri-folder-open-line"></i> Materi','tugas'=>'<i class="ri-task-line"></i> Tugas','kuis'=>'<i class="ri-questionnaire-line"></i> Kuis','forum'=>'<i class="ri-discuss-line"></i> Forum'];
  if ($peran !== 'mahasiswa') $daftarTab['mahasiswa'] = '👥 Mahasiswa';
  foreach ($daftarTab as $kunci => $label):
  ?>
    <a href="?halaman=detail_matkul&id=<?= $mataKuliah['id'] ?>&tab=<?= $kunci ?>"
       class="tab-item <?= $tabAktif===$kunci?'aktif':'' ?>"><?= $label ?></a>
  <?php endforeach; ?>
</div>

<!-- ═══ TAB MATERI ═══ -->
<?php if ($tabAktif === 'materi'): ?>
  <div class="kepala-bagian mb-14">
    <div class="judul-bagian"><i class="ri-folder-open-line" style="color:var(--brand)"></i> Materi (<?= count($materi) ?>)</div>
    <?php if ($peran !== 'mahasiswa'): ?>
      <button class="tombol tombol-utama tombol-kecil" onclick="bukaModal('modal-unggah')">+ Unggah</button>
    <?php endif; ?>
  </div>

  <?php if (empty($materi)): ?>
    <div class="kosong"><div class="ikon-kosong"><i class="ri-inbox-line"></i></div><div class="teks-kosong">Belum ada materi</div></div>
  <?php else: ?>
    <?php foreach ($materi as $m): ?>
      <div class="item-materi">
        <div class="ikon-materi <?= $kelasJenis[$m['jenis_berkas']] ?? 'jenis-lainnya' ?>"><?= $ikonJenis[$m['jenis_berkas']] ?? '📎' ?></div>
        <div class="info-materi">
          <div class="judul-materi"><?= e($m['judul']) ?></div>
          <div class="meta-materi"><?= strtoupper($m['jenis_berkas']) ?> · <?= e($m['ukuran_berkas']) ?> · <?= formatTanggal($m['dibuat_pada']) ?> oleh <?= e($m['nama_pengunggah']) ?></div>
          <?php if ($m['deskripsi']): ?><div class="teks-xs teks-redup" style="margin-top:2px"><?= e($m['deskripsi']) ?></div><?php endif; ?>
        </div>
        <div class="aksi-materi">
          <a href="index.php?halaman=unduh_materi&id=<?= $m['id'] ?>" class="tombol tombol-sekunder tombol-kecil"><i class="ri-download-2-line"></i> Unduh</a>
          <?php if ($peran !== 'mahasiswa'): ?>
            <form method="POST" action="index.php?halaman=hapus_materi">
              <?= inputCsrf() ?>
              <input type="hidden" name="id" value="<?= $m['id'] ?>">
              <button type="submit" class="tombol tombol-bahaya tombol-kecil tombol-ikon"
                      data-konfirmasi="Hapus materi ini?"><i class="ri-delete-bin-6-line"></i></button>
            </form>
          <?php endif; ?>
        </div>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>

  <?php if ($peran !== 'mahasiswa'): ?>
  <div class="latar-modal" id="modal-unggah" style="display:none">
    <div class="kotak-modal">
      <div class="judul-modal"><i class="ri-upload-cloud-line"></i> Unggah Materi
        <button class="tutup-modal" onclick="tutupModal('modal-unggah')">✕</button>
      </div>
      <form method="POST" action="index.php?halaman=unggah_materi" enctype="multipart/form-data">
        <?= inputCsrf() ?>
        <input type="hidden" name="id_mata_kuliah" value="<?= $mataKuliah['id'] ?>">
        <div class="grup-form">
          <label class="label-form">Judul Materi</label>
          <input type="text" name="judul" class="masukan-form" required placeholder="Pengantar HTML5">
        </div>
        <div class="grup-form">
          <label class="label-form">Deskripsi (opsional)</label>
          <textarea name="deskripsi" class="area-form" rows="2" placeholder="Deskripsi singkat materi..."></textarea>
        </div>
        <div class="grup-form">
          <label class="label-form">Berkas (PDF, Video, PPT, DOC, ZIP)</label>
          <input type="file" name="berkas" class="masukan-form" required
                 accept=".pdf,.doc,.docx,.ppt,.pptx,.mp4,.avi,.mov,.zip,.rar">
          <div class="bantuan-form">Ukuran maksimal 50 MB</div>
        </div>
        <div style="display:flex;justify-content:flex-end;gap:8px">
          <button type="button" class="tombol tombol-sekunder" onclick="tutupModal('modal-unggah')">Batal</button>
          <button type="submit" class="tombol tombol-utama">Unggah →</button>
        </div>
      </form>
    </div>
  </div>
  <?php endif; ?>

<!-- ═══ TAB TUGAS ═══ -->
<?php elseif ($tabAktif === 'tugas'): ?>
  <div class="kepala-bagian mb-14">
    <div class="judul-bagian"><i class="ri-task-line" style="color:var(--brand)"></i> Tugas (<?= count($tugas) ?>)</div>
    <?php if ($peran !== 'mahasiswa'): ?>
      <button class="tombol tombol-utama tombol-kecil" onclick="bukaModal('modal-tugas')">+ Buat Tugas</button>
    <?php endif; ?>
  </div>

  <?php if (empty($tugas)): ?>
    <div class="kosong"><div class="ikon-kosong"><i class="ri-inbox-line"></i></div><div class="teks-kosong">Belum ada tugas</div></div>
  <?php else: ?>
    <?php foreach ($tugas as $t):
      $sudahLewat_ = sudahLewat($t['batas_waktu']);
      $pengumpulanSaya = $peran==='mahasiswa' ? ModelTugas::ambilPengumpulanPengguna($t['id'],Autentikasi::id()) : null;
    ?>
      <div class="kartu kartu-kecil" style="margin-bottom:8px">
        <div style="display:flex;justify-content:space-between;align-items:flex-start">
          <div style="flex:1">
            <div class="baris-flex" style="margin-bottom:6px;flex-wrap:wrap;gap:6px">
              <span class="teks-sangat-tebal"><?= e($t['judul']) ?></span>
              <span class="lencana lencana-<?= $sudahLewat_?'merah':'hijau' ?>"><?= $sudahLewat_?'Ditutup':'Aktif' ?></span>
              <?php if ($pengumpulanSaya): ?>
                <?php if ($pengumpulanSaya['nilai']!==null): ?>
                  <span class="lencana lencana-hijau"><i class="ri-checkbox-circle-line"></i> Nilai: <?= $pengumpulanSaya['nilai'] ?>/<?= $t['nilai_maksimal'] ?></span>
                <?php else: ?>
                  <span class="lencana lencana-kuning"><i class="ri-time-line"></i> Dikumpulkan</span>
                <?php endif; ?>
              <?php endif; ?>
            </div>
            <div class="teks-samar teks-xs">
              Batas waktu: <?= formatTanggalJam($t['batas_waktu']) ?> · Nilai maks: <?= $t['nilai_maksimal'] ?>
              <?php if ($peran!=='mahasiswa'): ?>
                · <i class='ri-upload-2-line'></i> <?= $t['jumlah_dikumpulkan'] ?> dikumpulkan · <i class='ri-checkbox-circle-line'></i> <?= $t['jumlah_dinilai'] ?> dinilai
              <?php endif; ?>
            </div>
          </div>
          <div style="display:flex;gap:6px;flex-shrink:0;margin-left:12px">
            <a href="index.php?halaman=detail_tugas&id=<?= $t['id'] ?>" class="tombol tombol-sekunder tombol-kecil">Rincian →</a>
            <?php if ($peran!=='mahasiswa'): ?>
              <form method="POST" action="index.php?halaman=hapus_tugas">
                <?= inputCsrf() ?>
                <input type="hidden" name="id" value="<?= $t['id'] ?>">
                <button type="submit" class="tombol tombol-bahaya tombol-kecil tombol-ikon"
                        data-konfirmasi="Hapus tugas ini?"><i class="ri-delete-bin-6-line"></i></button>
              </form>
            <?php endif; ?>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>

  <?php if ($peran !== 'mahasiswa'): ?>
  <div class="latar-modal" id="modal-tugas" style="display:none">
    <div class="kotak-modal">
      <div class="judul-modal"><i class="ri-task-line"></i> Buat Tugas <button class="tutup-modal" onclick="tutupModal('modal-tugas')">✕</button></div>
      <form method="POST" action="index.php?halaman=buat_tugas">
        <?= inputCsrf() ?>
        <input type="hidden" name="id_mata_kuliah" value="<?= $mataKuliah['id'] ?>">
        <div class="grup-form">
          <label class="label-form">Judul Tugas</label>
          <input type="text" name="judul" class="masukan-form" required placeholder="Tugas 1: Buat Halaman Web">
        </div>
        <div class="grup-form">
          <label class="label-form">Instruksi / Deskripsi</label>
          <textarea name="deskripsi" class="area-form" rows="4" required placeholder="Jelaskan instruksi tugas secara rinci..."></textarea>
        </div>
        <div class="baris-form">
          <div class="grup-form">
            <label class="label-form">Batas Waktu</label>
            <input type="datetime-local" name="batas_waktu" class="masukan-form" required>
          </div>
          <div class="grup-form">
            <label class="label-form">Nilai Maksimum</label>
            <input type="number" name="nilai_maksimal" class="masukan-form" value="100" min="1" max="1000">
          </div>
        </div>
        <div style="display:flex;justify-content:flex-end;gap:8px">
          <button type="button" class="tombol tombol-sekunder" onclick="tutupModal('modal-tugas')">Batal</button>
          <button type="submit" class="tombol tombol-utama">Simpan →</button>
        </div>
      </form>
    </div>
  </div>
  <?php endif; ?>

<!-- ═══ TAB KUIS ═══ -->
<?php elseif ($tabAktif === 'kuis'): ?>
  <div class="kepala-bagian mb-14">
    <div class="judul-bagian"><i class="ri-questionnaire-line" style="color:var(--brand)"></i> Kuis (<?= count($kuis) ?>)</div>
    <?php if ($peran !== 'mahasiswa'): ?>
      <a href="index.php?halaman=buat_kuis&id_mata_kuliah=<?= $mataKuliah['id'] ?>" class="tombol tombol-utama tombol-kecil">+ Buat Kuis</a>
    <?php endif; ?>
  </div>

  <?php if (empty($kuis)): ?>
    <div class="kosong"><div class="ikon-kosong"><i class="ri-inbox-line"></i></div><div class="teks-kosong">Belum ada kuis</div></div>
  <?php else: ?>
    <?php foreach ($kuis as $k):
      $percobaanSaya = [];
      if ($peran === 'mahasiswa') {
        $percobaanSaya = array_filter(ModelKuis::ambilPercobaanPengguna($k['id'],Autentikasi::id()), fn($p)=>$p['diselesaikan_pada']!==null);
      }
      $nilaiTerbaik = !empty($percobaanSaya) ? (float)max(array_column(array_values($percobaanSaya),'nilai')) : null;
      $sisaCoba     = (int)$k['maks_percobaan'] - count($percobaanSaya);
      $bisaDikerjakan = $sisaCoba>0 && (!$k['batas_waktu'] || !sudahLewat($k['batas_waktu']));
    ?>
      <div class="kartu kartu-kecil" style="margin-bottom:8px">
        <div style="display:flex;justify-content:space-between;align-items:flex-start">
          <div style="flex:1">
            <div class="baris-flex" style="margin-bottom:6px;flex-wrap:wrap;gap:6px">
              <span class="teks-sangat-tebal"><?= e($k['judul']) ?></span>
              <span class="lencana lencana-abu"><i class="ri-timer-line"></i> <?= $k['durasi_menit'] ?> menit</span>
              <span class="lencana lencana-abu"><i class="ri-questionnaire-line"></i> <?= $k['jumlah_soal'] ?> soal</span>
              <?php if ($nilaiTerbaik!==null): ?>
                <span class="lencana lencana-<?= $nilaiTerbaik>=$k['nilai_kelulusan']?'hijau':'merah' ?>">Nilai: <?= round($nilaiTerbaik) ?>%</span>
              <?php endif; ?>
            </div>
            <div class="teks-samar teks-xs">
              <?= $k['batas_waktu']?'Batas waktu: '.formatTanggalJam($k['batas_waktu']):'Tanpa batas waktu' ?>
              · Maks: <?= $k['maks_percobaan'] ?>x · Lulus: <?= $k['nilai_kelulusan'] ?>%
              <?php if ($peran!=='mahasiswa'): ?> · <i class="ri-user-line"></i> <?= $k['jumlah_peserta'] ?> peserta<?php endif; ?>
            </div>
          </div>
          <div style="display:flex;gap:6px;flex-shrink:0;margin-left:12px">
            <a href="index.php?halaman=detail_kuis&id=<?= $k['id'] ?>" class="tombol tombol-sekunder tombol-kecil">Rincian</a>
            <?php if ($peran==='mahasiswa' && $bisaDikerjakan): ?>
              <a href="index.php?halaman=kerjakan_kuis&id=<?= $k['id'] ?>" class="tombol tombol-utama tombol-kecil">Kerjakan →</a>
            <?php endif; ?>
            <?php if ($peran!=='mahasiswa'): ?>
              <form method="POST" action="index.php?halaman=hapus_kuis">
                <?= inputCsrf() ?>
                <input type="hidden" name="id" value="<?= $k['id'] ?>">
                <button type="submit" class="tombol tombol-bahaya tombol-kecil tombol-ikon"
                        data-konfirmasi="Hapus kuis ini?"><i class="ri-delete-bin-6-line"></i></button>
              </form>
            <?php endif; ?>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>

<!-- ═══ TAB FORUM ═══ -->
<?php elseif ($tabAktif === 'forum'): ?>
  <div class="kepala-bagian mb-14">
    <div class="judul-bagian"><i class="ri-discuss-line" style="color:var(--brand)"></i> Forum (<?= count($utasForum) ?>)</div>
    <button class="tombol tombol-utama tombol-kecil" onclick="bukaModal('modal-forum')">+ Buat Diskusi</button>
  </div>

  <?php if (empty($utasForum)): ?>
    <div class="kosong"><div class="ikon-kosong"><i class="ri-discuss-line"></i></div><div class="teks-kosong">Belum ada diskusi</div></div>
  <?php else: ?>
    <?php foreach ($utasForum as $u): ?>
      <a href="index.php?halaman=utas_forum&id=<?= $u['id'] ?>" class="item-utas" style="text-decoration:none;display:flex">
        <div class="avatar" style="flex-shrink:0"><?= e($u['avatar']??'?') ?></div>
        <div style="flex:1;overflow:hidden">
          <div class="baris-flex" style="gap:6px;margin-bottom:2px">
            <?php if ($u['disematkan']): ?><i class="ri-pushpin-fill" style="color:var(--peringatan);font-size:13px"></i><?php endif; ?>
            <span class="judul-utas"><?= e($u['judul']) ?></span>
          </div>
          <div class="pratinjau-utas"><?= e($u['isi']) ?></div>
          <div class="meta-utas">
            <span><?= e($u['nama_penulis']) ?></span>
            <span>·</span><span><i class='ri-chat-3-line'></i> <?= $u['jumlah_balasan'] ?></span>
            <span>·</span><span><i class="ri-eye-line"></i> <?= $u['jumlah_dilihat'] ?></span>
            <span>·</span><span><?= formatTanggal($u['diperbarui_pada']) ?></span>
          </div>
        </div>
        <?php if ($peran !== 'mahasiswa'): ?>
          <form method="POST" action="index.php?halaman=hapus_utas" onclick="event.stopPropagation()">
            <?= inputCsrf() ?>
            <input type="hidden" name="id" value="<?= $u['id'] ?>">
            <button type="submit" class="tombol tombol-bahaya tombol-kecil tombol-ikon" style="flex-shrink:0"
                    data-konfirmasi="Hapus diskusi ini?"><i class="ri-delete-bin-6-line"></i></button>
          </form>
        <?php endif; ?>
      </a>
    <?php endforeach; ?>
  <?php endif; ?>

  <div class="latar-modal" id="modal-forum" style="display:none">
    <div class="kotak-modal">
      <div class="judul-modal"><i class="ri-discuss-line"></i> Buat Diskusi <button class="tutup-modal" onclick="tutupModal('modal-forum')">✕</button></div>
      <form method="POST" action="index.php?halaman=buat_utas">
        <?= inputCsrf() ?>
        <input type="hidden" name="id_mata_kuliah" value="<?= $mataKuliah['id'] ?>">
        <div class="grup-form">
          <label class="label-form">Judul Diskusi</label>
          <input type="text" name="judul" class="masukan-form" required placeholder="Apa yang ingin Anda tanyakan? (min. 5 karakter)">
        </div>
        <div class="grup-form">
          <label class="label-form">Isi Pertanyaan</label>
          <textarea name="isi" class="area-form" rows="4" required
                    placeholder="Jelaskan pertanyaan Anda secara rinci... (min. 10 karakter)"></textarea>
        </div>
        <div style="display:flex;justify-content:flex-end;gap:8px">
          <button type="button" class="tombol tombol-sekunder" onclick="tutupModal('modal-forum')">Batal</button>
          <button type="submit" class="tombol tombol-utama">Posting →</button>
        </div>
      </form>
    </div>
  </div>

<!-- ═══ TAB MAHASISWA ═══ -->
<?php elseif ($tabAktif === 'mahasiswa'): ?>
  <div class="judul-bagian mb-14" style="margin-bottom:14px"><i class="ri-group-line" style="color:var(--brand)"></i> Daftar Mahasiswa (<?= count($mahasiswa) ?>)</div>
  <div class="bungkus-tabel">
    <table>
      <thead><tr><th>Mahasiswa</th><th>NIM</th><th>Surel</th><th>Bergabung</th></tr></thead>
      <tbody>
        <?php foreach ($mahasiswa as $mhs): ?>
          <tr>
            <td><div class="baris-flex"><div class="avatar"><?= e($mhs['avatar']) ?></div><span class="teks-sangat-tebal teks-kecil"><?= e($mhs['nama']) ?></span></div></td>
            <td><span class="mono teks-xs"><?= e($mhs['nomor_id']??'—') ?></span></td>
            <td class="teks-redup teks-kecil"><?= e($mhs['surel']) ?></td>
            <td class="teks-samar teks-xs"><?= formatTanggal($mhs['didaftarkan_pada']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>

<?php require __DIR__ . '/layout_end.php'; ?>
