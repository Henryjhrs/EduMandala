<?php
// app/tampilan/bersama/kalender.php
$judulHalaman = 'Kalender Akademik';
$halamanAktif = 'kalender';
require __DIR__ . '/layout.php';
$warnaAcara = ['ujian'=>'#e63946','libur'=>'#0ea876','acara'=>'#2f6fe0','lainnya'=>'#8b95ad'];
$labelAcara = ['ujian'=>'Ujian','libur'=>'Libur','acara'=>'Acara','lainnya'=>'Lainnya'];
?>
<div class="kepala-halaman baris-antara">
  <div>
    <div class="judul-halaman">Kalender Akademik</div>
    <div class="sub-halaman">Jadwal dan acara penting akademik<?= $peran!=='admin'?' — hanya admin yang dapat mengelola kalender':'' ?></div>
  </div>
  <?php if ($peran === 'admin'): ?>
    <button class="tombol tombol-utama" onclick="bukaModal('modal-acara')"><i class="ri-add-line"></i> Tambah Acara</button>
  <?php endif; ?>
</div>

<?php if ($kilat['pesan']): ?>
  <div class="pesan pesan-<?= e($kilat['jenis']) ?>"><i class="ri-checkbox-circle-line"></i> <?= e($kilat['pesan']) ?></div>
<?php endif; ?>

<div class="baris-flex" style="gap:14px;margin-bottom:20px;flex-wrap:wrap">
  <?php foreach ($labelAcara as $j=>$l): ?>
    <div class="baris-flex" style="gap:6px">
      <div style="width:10px;height:10px;border-radius:50%;background:<?= $warnaAcara[$j] ?>;flex-shrink:0"></div>
      <span class="teks-xs teks-samar teks-sangat-tebal"><?= $l ?></span>
    </div>
  <?php endforeach; ?>
</div>

<div class="kotak-2" style="align-items:start">
  <!-- Kotak Kalender -->
  <div class="kartu">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px">
      <button class="tombol tombol-hantu tombol-kecil" id="bulan-sebelum">‹</button>
      <div class="teks-sangat-tebal" id="judul-bulan" style="font-size:15px"></div>
      <button class="tombol tombol-hantu tombol-kecil" id="bulan-berikut">›</button>
    </div>
    <div class="bungkus-kalender">
      <div style="display:grid;grid-template-columns:repeat(7,minmax(32px,1fr));gap:2px;margin-bottom:6px;min-width:280px">
        <?php foreach(['Min','Sen','Sel','Rab','Kam','Jum','Sab'] as $h): ?>
          <div style="text-align:center;font-size:10px;font-weight:800;color:var(--teks3);padding:4px"><?= $h ?></div>
        <?php endforeach; ?>
      </div>
      <div class="kotak-kalender" id="kotak-kalender"></div>
    </div>
  </div>

  <!-- Daftar Acara -->
  <div class="kartu">
    <div class="judul-bagian mb-14"><i class="ri-calendar-event-line" style="color:var(--brand)"></i> Semua Acara (<?= count($acara) ?>)</div>
    <div style="max-height:500px;overflow-y:auto;padding-right:4px">
      <?php if (empty($acara)): ?>
        <div class="kosong" style="padding:20px"><div class="ikon-kosong"><i class="ri-inbox-line"></i></div><div class="teks-kosong">Belum ada acara</div></div>
      <?php else: ?>
        <?php foreach ($acara as $a):
          $warna = $warnaAcara[$a['jenis']] ?? '#8b95ad';
        ?>
          <div style="display:flex;gap:12px;padding:10px 0;border-bottom:1px solid var(--batas);align-items:flex-start">
            <div style="width:3px;min-height:42px;border-radius:2px;background:<?= $warna ?>;flex-shrink:0;margin-top:2px"></div>
            <div style="flex:1">
              <div class="teks-sangat-tebal teks-kecil"><?= e($a['judul']) ?></div>
              <?php if ($a['deskripsi']): ?><div class="teks-xs teks-redup"><?= e($a['deskripsi']) ?></div><?php endif; ?>
              <div class="baris-flex" style="gap:8px;margin-top:4px">
                <span class="teks-xs teks-samar"><i class="ri-calendar-2-line"></i> <?= formatTanggal($a['tanggal_mulai']) ?></span>
                <?php if ($a['tanggal_selesai'] && $a['tanggal_selesai']!==$a['tanggal_mulai']): ?>
                  <span class="teks-xs teks-samar">→ <?= formatTanggal($a['tanggal_selesai']) ?></span>
                <?php endif; ?>
                <span class="lencana" style="font-size:9px;background:<?= $warna ?>22;color:<?= $warna ?>"><?= $labelAcara[$a['jenis']]??'Lainnya' ?></span>
              </div>
            </div>
            <?php if ($peran === 'admin'): ?>
              <form method="POST" action="index.php?halaman=hapus_acara" style="flex-shrink:0">
                <?= inputCsrf() ?>
                <input type="hidden" name="id" value="<?= $a['id'] ?>">
                <button type="submit" class="tombol tombol-bahaya tombol-kecil tombol-ikon"
                        data-konfirmasi="Hapus acara ini?"><i class="ri-delete-bin-6-line"></i></button>
              </form>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php if ($peran === 'admin'): ?>
<div class="latar-modal" id="modal-acara" style="display:none">
  <div class="kotak-modal">
    <div class="judul-modal"><i class="ri-calendar-event-line"></i> Tambah Acara <button class="tutup-modal" onclick="tutupModal('modal-acara')">✕</button></div>
    <form method="POST" action="index.php?halaman=tambah_acara">
      <?= inputCsrf() ?>
      <div class="grup-form">
        <label class="label-form">Judul Acara</label>
        <input type="text" name="judul" class="masukan-form" required placeholder="UTS Semester Ganjil">
      </div>
      <div class="baris-form">
        <div class="grup-form">
          <label class="label-form">Jenis Acara</label>
          <select name="jenis" class="pilihan-form">
            <?php foreach ($labelAcara as $j=>$l): ?><option value="<?= $j ?>"><?= $l ?></option><?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="baris-form">
        <div class="grup-form">
          <label class="label-form">Tanggal Mulai</label>
          <input type="date" name="tanggal_mulai" class="masukan-form" required>
        </div>
        <div class="grup-form">
          <label class="label-form">Tanggal Selesai (opsional)</label>
          <input type="date" name="tanggal_selesai" class="masukan-form">
        </div>
      </div>
      <div class="grup-form">
        <label class="label-form">Deskripsi (opsional)</label>
        <textarea name="deskripsi" class="area-form" rows="2"></textarea>
      </div>
      <div style="display:flex;justify-content:flex-end;gap:8px">
        <button type="button" class="tombol tombol-sekunder" onclick="tutupModal('modal-acara')">Batal</button>
        <button type="submit" class="tombol tombol-utama">Simpan →</button>
      </div>
    </form>
  </div>
</div>
<?php endif; ?>

<script>
const ACARA  = <?= json_encode(array_values($acara)) ?>;
const WARNA  = <?= json_encode($warnaAcara) ?>;
const BULAN_NAMA = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
let tanggalSaatIni = new Date();

function gambarKalender(tgl) {
  const th = tgl.getFullYear(), bl = tgl.getMonth();
  document.getElementById('judul-bulan').textContent = BULAN_NAMA[bl] + ' ' + th;
  const hariPertama = new Date(th,bl,1).getDay();
  const hariTerakhir = new Date(th,bl+1,0).getDate();
  const hari = new Date();
  let html = '';
  for(let i=0;i<hariPertama;i++) html+='<div class="hari-kalender"></div>';
  for(let d=1;d<=hariTerakhir;d++){
    const tglStr = th+'-'+String(bl+1).padStart(2,'0')+'-'+String(d).padStart(2,'0');
    const hariIni = hari.getFullYear()===th&&hari.getMonth()===bl&&hari.getDate()===d;
    const acaraHari = ACARA.filter(a => a.tanggal_mulai<=tglStr&&(!a.tanggal_selesai||a.tanggal_selesai>=tglStr));
    html+=`<div class="hari-kalender${hariIni?' hari-ini':''}">
      <div class="nomor-hari">${d}</div>`;
    acaraHari.slice(0,2).forEach(a=>{
      const w=WARNA[a.jenis]||'#7c8aae';
      html+=`<div class="acara-kalender" style="background:${w}22;border-left-color:${w};color:${w}" title="${a.judul}">${a.judul}</div>`;
    });
    if(acaraHari.length>2) html+=`<div style="font-size:8px;color:var(--teks3);text-align:center">+${acaraHari.length-2}</div>`;
    html+='</div>';
  }
  document.getElementById('kotak-kalender').innerHTML=html;
}
document.getElementById('bulan-sebelum').onclick=()=>{tanggalSaatIni.setMonth(tanggalSaatIni.getMonth()-1);gambarKalender(tanggalSaatIni);};
document.getElementById('bulan-berikut').onclick=()=>{tanggalSaatIni.setMonth(tanggalSaatIni.getMonth()+1);gambarKalender(tanggalSaatIni);};
gambarKalender(tanggalSaatIni);
</script>
<?php require __DIR__ . '/layout_end.php'; ?>
