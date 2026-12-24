<?php
$judul = 'Tentang';
require 'partials/header.php';

$material = [
    'Jati'     => 'Kuat dan tahan lama karena punya minyak alami. Harganya paling tinggi.',
    'Trembesi' => 'Seratnya lebar dan kontras, enak dilihat untuk daun meja.',
    'Mahoni'   => 'Seratnya halus dan mudah diwarnai. Cocok untuk dalam ruangan.',
    'Mindi'    => 'Ringan dan lebih murah, tapi perlu dijauhkan dari lembap.',
];
$kirim = [
    'Jawa Tengah dan DIY' => '2 sampai 4 hari',
    'Jawa lainnya'        => '3 sampai 7 hari',
    'Luar Jawa'           => '7 sampai 21 hari (kargo)',
];
?>

<div class="container pembuka">
  <div class="row align-items-center gy-5 gx-lg-5">
    <div class="col-lg-6">
      <p class="teks-kecil">Tentang kami</p>
      <h1>LiftherKriya</h1>
      <p class="teks-lembut">Kami ingin membawa hasil kerja pengrajin Jepara ke pembeli yang tidak sempat datang langsung ke bengkelnya.</p>
      <p>Nama kami berasal dari <b>Li</b> (Lili), <b>If</b> (Ifa), <b>Th</b> (Fathur), dan <b>Er</b> dari kata <i>modern</i>. <b>Kriya</b> berarti kerajinan tangan.</p>
    </div>
    <div class="col-lg-6">
      <img src="<?= gambar('hero-teras') ?>" class="img-fluid rounded-4" alt="Kursi dan meja di teras">
    </div>
  </div>
</div>

<section class="container bagian">
  <h2>Cara kami bekerja</h2>
  <div class="row g-4">
    <?php foreach (['Pilih kayu' => 'Kayu dipilih sesuai pesanan dan dikeringkan dulu.', 'Rakit dan ukir' => 'Dikerjakan pengrajin di workshop.', 'Finishing' => 'Diamplas, lalu diberi lapisan sesuai pilihan.', 'Cek dan kirim' => 'Diperiksa, dibungkus, baru dikirim.'] as $nama => $isi): ?>
      <div class="col-sm-6 col-lg-3">
        <div class="kotak h-100"><h3 class="h5"><?= $nama ?></h3><p class="mb-0"><?= $isi ?></p></div>
      </div>
    <?php endforeach ?>
  </div>
</section>

<section class="container bagian">
  <h2>Material</h2>
  <div class="table-responsive">
    <table class="table">
      <?php foreach ($material as $nama => $isi): ?>
        <tr><th><?= $nama ?></th><td><?= $isi ?></td></tr>
      <?php endforeach ?>
    </table>
  </div>
</section>

<section class="container bagian" id="kirim">
  <h2>Pengiriman</h2>
  <table class="table">
    <tr><th>Tujuan</th><th>Perkiraan setelah produksi</th></tr>
    <?php foreach ($kirim as $area => $lama): ?>
      <tr><td><?= $area ?></td><td><?= $lama ?></td></tr>
    <?php endforeach ?>
  </table>
  <p class="small teks-lembut">Masih perkiraan. Ongkir dikonfirmasi sesuai ukuran barang dan alamat.</p>
</section>

<?php require 'partials/footer.php'; ?>
