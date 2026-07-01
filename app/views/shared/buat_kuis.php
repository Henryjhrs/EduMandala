<?php
// app/tampilan/bersama/buat_kuis.php
$judulHalaman = 'Buat Kuis';
$halamanAktif = 'mata_kuliah';
require __DIR__ . '/layout.php';
?>
<div class="remah-roti">
  <a href="index.php?halaman=detail_matkul&id=<?= $mataKuliah['id'] ?>&tab=kuis">← Kembali ke Kuis</a>
</div>
<div class="kepala-halaman">
  <div class="judul-halaman"> Buat Kuis Baru</div>
  <div class="sub-halaman">Untuk: <?= e($mataKuliah['judul']) ?></div>
</div>
<form method="POST" action="index.php?halaman=simpan_kuis" id="formulir-kuis">
  <?= inputCsrf() ?>
  <input type="hidden" name="id_mata_kuliah" value="<?= $mataKuliah['id'] ?>">
  <div class="kartu" style="margin-bottom:18px">
    <div class="judul-bagian mb-14"> Informasi Kuis</div>
    <div class="grup-form">
      <label class="label-form">Judul Kuis</label>
      <input type="text" name="judul" class="masukan-form" required placeholder="Kuis HTML5 Dasar">
    </div>
    <div class="grup-form">
      <label class="label-form">Deskripsi (opsional)</label>
      <textarea name="deskripsi" class="area-form" rows="2" placeholder="Deskripsi singkat kuis..."></textarea>
    </div>
    <div class="baris-form">
      <div class="grup-form">
        <label class="label-form">Durasi (menit)</label>
        <input type="number" name="durasi_menit" class="masukan-form" value="30" min="5" max="180">
        <div class="bantuan-form">Antara 5–180 menit</div>
      </div>
      <div class="grup-form">
        <label class="label-form">Maks Percobaan</label>
        <input type="number" name="maks_percobaan" class="masukan-form" value="1" min="1" max="10">
      </div>
    </div>
    <div class="baris-form">
      <div class="grup-form">
        <label class="label-form">Nilai Lulus (%)</label>
        <input type="number" name="nilai_kelulusan" class="masukan-form" value="60" min="1" max="100">
      </div>
      <div class="grup-form">
        <label class="label-form">Batas Waktu (opsional)</label>
        <input type="datetime-local" name="batas_waktu" class="masukan-form">
      </div>
    </div>
  </div>
  <div class="kepala-bagian mb-14">
    <div class="judul-bagian">📝 Daftar Soal</div>
    <button type="button" class="tombol tombol-sukses tombol-kecil" onclick="tambahSoal()"><i class="ri-add-line"></i> Tambah Soal</button>
  </div>
  <div id="wadah-soal"></div>
  <div class="kartu" style="margin-top:16px">
    <div style="display:flex;justify-content:space-between;align-items:center">
      <div class="teks-kecil teks-redup" id="info-jumlah-soal">Tambahkan minimal 1 soal</div>
      <div style="display:flex;gap:8px">
        <a href="index.php?halaman=detail_matkul&id=<?= $mataKuliah['id'] ?>&tab=kuis" class="tombol tombol-sekunder">Batal</a>
        <button type="submit" class="tombol tombol-utama" id="tombol-simpan" disabled><i class="ri-save-line"></i> Simpan Kuis →</button>
      </div>
    </div>
  </div>
</form>
<script>
let jumlahSoal = 0;
function tambahSoal() {
  jumlahSoal++;
  const idx = jumlahSoal - 1;
  const wadah = document.getElementById('wadah-soal');
  const div = document.createElement('div');
  div.className = 'kartu-soal';
  div.id = 'soal-' + jumlahSoal;
  div.style.marginBottom = '16px';
  div.innerHTML = `
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
      <div class="nomor-soal">Soal ${jumlahSoal}</div>
      <button type="button" class="tombol tombol-bahaya tombol-kecil" onclick="hapusSoal(${jumlahSoal})">✕ Hapus</button>
    </div>
    <div class="grup-form">
      <label class="label-form">Pertanyaan (min. tulis pertanyaan)</label>
      <textarea name="soal[${idx}][pertanyaan]" class="area-form" rows="2" required
                placeholder="Tulis pertanyaan di sini..."></textarea>
    </div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
      ${['a','b','c','d'].map(p => `
        <div class="grup-form" style="margin-bottom:8px">
          <label class="label-form">Pilihan ${p.toUpperCase()}</label>
          <input type="text" name="soal[${idx}][pilihan_${p}]" class="masukan-form" required placeholder="Pilihan ${p.toUpperCase()}">
        </div>
      `).join('')}
    </div>
    <div class="grup-form">
      <label class="label-form">Kunci Jawaban</label>
      <select name="soal[${idx}][kunci_jawaban]" class="pilihan-form" required>
        <option value="">— Pilih kunci jawaban yang benar —</option>
        ${['a','b','c','d'].map(p => `<option value="${p}">Pilihan ${p.toUpperCase()}</option>`).join('')}
      </select>
    </div>
  `;
  wadah.appendChild(div);
  perbaruiTombol();
}
function hapusSoal(id) {
  document.getElementById('soal-' + id).remove();
  perbaruiTombol();
}
function perbaruiTombol() {
  const daftar = document.querySelectorAll('.kartu-soal');
  const tombol = document.getElementById('tombol-simpan');
  const info   = document.getElementById('info-jumlah-soal');
  tombol.disabled = daftar.length === 0;
  info.textContent = daftar.length > 0 ? `${daftar.length} soal siap disimpan` : 'Tambahkan minimal 1 soal';
}
tambahSoal();
</script>
<?php require __DIR__ . '/layout_end.php'; ?>
