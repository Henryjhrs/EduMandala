<?php
// Identitas pengguna diambil langsung dari sesi agar selalu konsisten
// di setiap halaman, tidak bergantung pada variabel yang (mungkin lupa)
// di-set oleh masing-masing controller.
$peran          = Autentikasi::peran();
$namaPengguna   = $_SESSION['nama']   ?? '';
$avatar         = $_SESSION['avatar'] ?? '??';
$labelPeran = ['admin'=>'Administrator','dosen'=>'Dosen','mahasiswa'=>'Mahasiswa'][$peran] ?? '';
$jmlBelumDibaca = Autentikasi::sudahMasuk() ? ModelPemberitahuan::hitungBelumDibaca(Autentikasi::id()) : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($judulHalaman ?? 'EduMandala') ?> — EduMandala</title>
  <link rel="stylesheet" href="public/assets/css/style.css">
  <link rel="stylesheet" href="public/assets/css/remixicon.css">
</head>
<body>
<div class="tata-letak">
  <aside class="bilah-sisi">
    <div class="logo-sisi">
      <div class="ikon-logo"><i class="ri-graduation-cap-fill" style="color:#fff"></i></div>
      <div class="teks-logo">Edu<em>Mandala</em></div>
    </div>
    <div class="info-pengguna">
      <div class="avatar"><?= e($avatar) ?></div>
      <div style="overflow:hidden;flex:1">
        <div class="nama-pengguna truncate"><?= e($namaPengguna) ?></div>
        <div class="peran-pengguna"><?= e($labelPeran) ?></div>
      </div>
    </div>
    <nav class="nav-sisi">
      <?php
      $menu = [
        ['pem'=>'Menu Utama'],
        ['ikon'=>'<i class="ri-home-5-line"></i>',  'label'=>'Beranda',      'hal'=>'beranda'],
        ['ikon'=>'<i class="ri-book-open-line"></i>','label'=>'Mata Kuliah',  'hal'=>'mata_kuliah'],
        ['ikon'=>'<i class="ri-calendar-event-line"></i>','label'=>'Kalender','hal'=>'kalender'],
      ];
      if($peran==='admin'){
        $menu[]=['pem'=>'Manajemen'];
        $menu[]=['ikon'=>'<i class="ri-group-line"></i>',      'label'=>'Kelola Pengguna','hal'=>'daftar_pengguna'];
        $menu[]=['ikon'=>'<i class="ri-megaphone-line"></i>',  'label'=>'Pengumuman',     'hal'=>'pengumuman'];
        $menu[]=['ikon'=>'<i class="ri-add-circle-line"></i>', 'label'=>'Tambah Kelas',   'hal'=>'buat_matkul'];
      }
      if($peran==='dosen'){
        $menu[]=['pem'=>'Pengajaran'];
        $menu[]=['ikon'=>'<i class="ri-megaphone-line"></i>','label'=>'Pengumuman','hal'=>'pengumuman'];
      }
      if($peran==='mahasiswa'){
        $menu[]=['pem'=>'Akademik'];
        $menu[]=['ikon'=>'<i class="ri-award-line"></i>','label'=>'Nilai Saya','hal'=>'nilai_saya'];
      }
      $menu[]=['pem'=>'Lainnya'];
      $menu[]=['ikon'=>'<i class="ri-notification-3-line"></i>','label'=>'Pemberitahuan','hal'=>'pemberitahuan','lencana'=>$jmlBelumDibaca??0];
      foreach($menu as $item):
        if(isset($item['pem'])): ?>
          <div class="bag-nav"><div class="label-bag"><?= e($item['pem']) ?></div></div>
        <?php else: ?>
          <div class="bag-nav">
            <a href="index.php?halaman=<?= e($item['hal']) ?>" class="item-nav <?= ($halamanAktif??'')===$item['hal']?'aktif':'' ?>">
              <span class="ikon-nav"><?= $item['ikon'] ?></span><?= e($item['label']) ?>
              <?php if(!empty($item['lencana'])): ?><span class="lencana lencana-merah" style="margin-left:auto;font-size:10px;padding:2px 7px"><?= (int)$item['lencana'] ?></span><?php endif; ?>
            </a>
          </div>
        <?php endif; endforeach; ?>
    </nav>
    <div class="bawah-sisi"><a href="index.php?halaman=keluar" class="tombol tombol-hantu tombol-penuh tombol-kecil"><i class="ri-logout-box-r-line"></i> Keluar</a></div>
  </aside>
  <div class="area-utama">
    <header class="bilah-atas">
      <span class="judul-bilah"><?= e($judulHalaman??'Beranda') ?></span>
      <div class="kanan-bilah">
        <form method="GET" action="index.php" style="display:flex">
          <input type="hidden" name="halaman" value="cari">
          <input type="text" name="q" placeholder="Cari..." class="masukan-form" style="width:180px;padding:7px 12px;font-size:13px;height:36px" value="<?= isset($_GET['q'])?e($_GET['q']):'' ?>">
        </form>
        <a href="index.php?halaman=pemberitahuan" class="bungkus-lonceng" style="text-decoration:none">
          <div class="tombol tombol-hantu tombol-ikon"><i class="ri-notification-3-line" style="font-size:17px"></i></div>
          <?php if(!empty($jmlBelumDibaca)): ?><span class="lencana-lonceng"><?= $jmlBelumDibaca ?></span><?php endif; ?>
        </a>
        <span class="teks-samar teks-kecil teks-tebal"><?= date('d M Y') ?></span>
        <div class="avatar"><?= e($avatar) ?></div>
      </div>
    </header>
    <div class="konten">
