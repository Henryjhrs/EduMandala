<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>Masuk — EduMandala</title>
  <link rel="stylesheet" href="public/assets/css/style.css">
  <link rel="stylesheet" href="public/assets/css/remixicon.css">
</head>
<body>
<div class="bungkus-masuk">
  <div class="latar-masuk"></div><div class="titik-masuk"></div>
  <div class="kartu-masuk">
    <div class="logo-masuk"><div class="ikon-logo-masuk"><i class="ri-graduation-cap-fill" style="color:#fff;font-size:21px"></i></div><div class="teks-logo-masuk">Edu<em>Mandala</em></div></div>
    <h1 class="judul-masuk">Selamat Datang</h1>
    <p class="sub-masuk">Masuk ke platform e-learning Anda</p>
    <?php if(!empty($galat)): ?><div class="pesan pesan-galat"><i class="ri-error-warning-line"></i> <?= e($galat) ?></div><?php endif; ?>
    <form method="POST" action="index.php?halaman=masuk">
      <?= inputCsrf() ?>
      <div class="grup-form"><label class="label-form">Surel</label><input type="email" name="email" class="masukan-form" required placeholder="nama@edumandala.id" value="<?= e($_POST['email']??'') ?>"></div>
      <div class="grup-form"><label class="label-form">Kata Sandi</label><input type="password" name="password" class="masukan-form" required placeholder="••••••••"></div>
      <button type="submit" class="tombol tombol-utama tombol-penuh" style="margin-top:4px">Masuk ke Sistem →</button>
    </form>
    <div class="bungkus-demo">
      <div class="label-demo">Akun Demo — klik untuk isi otomatis</div>
      <div class="baris-demo" onclick="isiLogin('admin@edumandala.id','admin123')"><span>admin@edumandala.id</span><span class="peran-demo"><i class="ri-shield-user-line"></i> Admin</span></div>
      <div class="baris-demo" onclick="isiLogin('budi@edumandala.id','dosen123')"><span>budi@edumandala.id</span><span class="peran-demo"><i class="ri-user-star-line"></i> Dosen</span></div>
      <div class="baris-demo" onclick="isiLogin('siti@edumandala.id','dosen123')"><span>siti@edumandala.id</span><span class="peran-demo"><i class="ri-user-star-line"></i> Dosen</span></div>
      <div class="baris-demo" onclick="isiLogin('andi@edumandala.id','mhs123')"><span>andi@edumandala.id</span><span class="peran-demo"><i class="ri-graduation-cap-line"></i> Mahasiswa</span></div>
      <div class="baris-demo" onclick="isiLogin('dewi@edumandala.id','mhs123')"><span>dewi@edumandala.id</span><span class="peran-demo"><i class="ri-graduation-cap-line"></i> Mahasiswa</span></div>
    </div>
  </div>
</div>
<script src="public/assets/js/app.js"></script>
<script>function isiLogin(s,p){document.querySelector('[name=surel]').value=s;document.querySelector('[name=sandi]').value=p;}</script>
</body></html>
