/* ============================================================
   EduMandala — aplikasi.js
   Semua nama variabel dan fungsi dalam Bahasa Indonesia
   ============================================================ */

'use strict';

// ── Modal ────────────────────────────────────────────────────
function bukaModal(id) {
  const el = document.getElementById(id);
  if (!el) return;
  el.style.display = 'flex';
  document.body.style.overflow = 'hidden';
  setTimeout(() => {
    const masukan = el.querySelector('input:not([type=hidden]),textarea,select');
    if (masukan) masukan.focus();
  }, 100);
}

function tutupModal(id) {
  const el = document.getElementById(id);
  if (!el) return;
  el.style.display = 'none';
  document.body.style.overflow = '';
}

function toggleModal(id) {
  const el = document.getElementById(id);
  if (!el) return;
  el.style.display === 'flex' ? tutupModal(id) : bukaModal(id);
}

// Tutup saat klik di luar modal
document.addEventListener('click', e => {
  if (e.target.classList.contains('latar-modal')) {
    e.target.style.display = 'none';
    document.body.style.overflow = '';
  }
});

// Tutup saat tekan Escape
document.addEventListener('keydown', e => {
  if (e.key === 'Escape') {
    document.querySelectorAll('.latar-modal').forEach(el => {
      el.style.display = 'none';
    });
    document.body.style.overflow = '';
  }
});

// ── Tandai menu aktif ────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
  const halamanSaatIni = new URLSearchParams(window.location.search).get('halaman') || 'beranda';
  document.querySelectorAll('.item-nav').forEach(item => {
    const href = item.getAttribute('href') || '';
    const halamanItem = new URLSearchParams(href.split('?')[1] || '').get('halaman');
    if (halamanItem === halamanSaatIni) item.classList.add('aktif');
  });
});

// ── Sembunyikan pesan kilat otomatis ─────────────────────────
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.pesan-sukses').forEach(el => {
    setTimeout(() => {
      el.style.transition = 'opacity .5s';
      el.style.opacity = '0';
      setTimeout(() => el.remove(), 500);
    }, 3500);
  });
});

// ── Konfirmasi hapus ─────────────────────────────────────────
document.addEventListener('click', e => {
  const tombol = e.target.closest('[data-konfirmasi]');
  if (tombol && !confirm(tombol.dataset.konfirmasi)) e.preventDefault();
});

// ── Perbarui label masukan berkas ────────────────────────────
document.addEventListener('change', e => {
  if (e.target.type === 'file') {
    const berkas = e.target.files[0];
    if (!berkas) return;
    const label = e.target.previousElementSibling;
    if (label && label.classList.contains('label-form')) {
      label.textContent = '📎 ' + berkas.name;
    }
  }
});

// ── Pemberitahuan singkat ────────────────────────────────────
function tampilkanPemberitahuan(pesan, jenis = 'info') {
  const warna = {
    sukses   : 'var(--aksen)',
    galat    : 'var(--bahaya)',
    peringatan: 'var(--peringatan)',
    info     : 'var(--utama)',
  };
  const ikon = { sukses:'✅', galat:'❌', peringatan:'⚠️', info:'ℹ️' };

  const el = document.createElement('div');
  el.style.cssText = `
    position:fixed;bottom:24px;right:24px;z-index:9999;
    background:var(--permukaan);border:1.5px solid ${warna[jenis]||'var(--batas)'};
    border-radius:10px;padding:12px 18px;
    font-family:var(--font);font-size:14px;font-weight:700;color:var(--teks);
    box-shadow:0 8px 32px rgba(0,0,0,.5);
    display:flex;align-items:center;gap:8px;
    animation:muncul-atas .3s ease;max-width:320px;
  `;
  el.innerHTML = `<span>${ikon[jenis]||'ℹ️'}</span><span>${pesan}</span>`;
  document.body.appendChild(el);
  setTimeout(() => {
    el.style.transition = 'opacity .3s';
    el.style.opacity = '0';
    setTimeout(() => el.remove(), 300);
  }, 3500);
}

// Suntikkan animasi
const gaya = document.createElement('style');
gaya.textContent = `@keyframes muncul-atas{from{opacity:0;transform:translateY(10px)}to{opacity:1;transform:none}}`;
document.head.appendChild(gaya);
