<?php
$judul = 'Home';
require 'partials/header.php';

$produk = produk_semua();

// slide di bagian atas: nama gambar => keterangan
$slide = [
    'hero-teras' => 'Sudut santai di teras',
    'hero-makan' => 'Ruang makan keluarga',
    'hero-kamar' => 'Kamar tidur berukir',
];

// kategori berdasarkan ruangan
$ruang = [   // nama ruangan => foto
    'Ruang Tamu'            => 'scandinavian-sofa',
    'Ruang Keluarga'        => 'leather-armchair',
    'Dapur & Ruang Makan'   => 'oak-dining-table',
    'Kamar Tidur'           => 'rattan-boho-bed',
    'Kamar Mandi & Laundry' => 'natural-wood-vanity',
];

// ambil 3 ulasan terbaru yang ratingnya minimal 4
$testimoni = array_filter(ulasan_semua(), fn($u) => $u['rating'] >= 4);
$testimoni = array_slice(array_reverse($testimoni), 0, 3);
?>

<!-- 1. Bagian pembuka -->
<section class="container pembuka">
  <div class="row align-items-center gy-5 gx-lg-5">
    <div class="col-lg-5">
      <p class="teks-kecil">Kriya kayu dari Jepara</p>
      <h1>Perabot yang pas untuk rumahmu</h1>
      <p class="teks-lembut">Pilih yang sudah ada di katalog, atau kirim ukuranmu sendiri. Pengrajin yang mengerjakan, kamu bisa pantau sampai dikirim.</p>
      <a href="catalog.php" class="btn btn-gelap me-2 mb-2">Lihat Katalog</a>
      <a href="custom-order.php" class="btn btn-garis mb-2">Buat Custom Order</a>
    </div>

    <div class="col-lg-7">
      <div id="slideUtama" class="carousel slide carousel-fade" data-bs-ride="carousel">
        <div class="carousel-indicators">
          <?php for ($i = 0; $i < count($slide); $i++): ?>
            <button type="button" data-bs-target="#slideUtama" data-bs-slide-to="<?= $i ?>" class="<?= $i === 0 ? 'active' : '' ?>" aria-label="Slide <?= $i + 1 ?>"></button>
          <?php endfor ?>
        </div>
        <div class="carousel-inner">
          <?php $pertama = true; foreach ($slide as $file => $teks): ?>
            <div class="carousel-item <?= $pertama ? 'active' : '' ?>">
              <img src="<?= gambar($file) ?>" class="d-block w-100" alt="<?= e($teks) ?>">
              <span class="label-slide"><?= e($teks) ?></span>
            </div>
          <?php $pertama = false; endforeach ?>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 2. Kategori ruang -->
<section class="container bagian">
  <div class="judul-bagian">
    <h2>Cari menurut ruangan</h2>
    <a href="catalog.php">Lihat semua</a>
  </div>
  <div class="row g-4 text-center justify-content-center">
    <?php foreach ($ruang as $nama => $ikon): ?>
      <div class="col-6 col-md-4 col-lg">
        <a class="bulat" href="catalog.php?ruang=<?= urlencode($nama) ?>">
          <img src="assets/img/produk/<?= $ikon ?>.jpg" alt="">
          <span><?= e($nama) ?></span>
        </a>
      </div>
    <?php endforeach ?>
  </div>
</section>

<!-- 3. Produk unggulan -->
<section class="container bagian">
  <div class="judul-bagian">
    <h2>Produk unggulan</h2>
    <a href="catalog.php">Lihat semua</a>
  </div>
  <div class="row g-4">
    <?php foreach ($produk as $id => $p): ?>
      <?php if ($p['unggulan']): ?>
        <div class="col-sm-6 col-lg-3"><?= kartu_produk($id, $p) ?></div>
      <?php endif ?>
    <?php endforeach ?>
  </div>
</section>

<!-- 4. Ajakan custom order -->
<section class="blok-custom">
  <div class="container">
    <div class="row align-items-center gy-5 gx-lg-5">
      <div class="col-lg-5">
        <h2>Ukurannya tidak ada yang cocok?</h2>
        <p>Buat pesananmu sendiri. Perkiraan harga langsung muncul sebelum kamu mengirim apa pun.</p>
        <a href="custom-order.php" class="btn btn-light">Mulai Custom Order</a>
      </div>
      <div class="col-lg-7">
        <div class="row g-3">
          <?php
          $langkah = [
              'Isi ukuran'   => 'Panjang, lebar, dan tinggi dalam cm.',
              'Pilih bahan'  => 'Jenis kayu dan finishing yang kamu mau.',
              'Kirim contoh' => 'Unggah foto atau sketsa sebagai referensi.',
              'Pantau'       => 'Cek status pengerjaan dengan kode pesanan.',
          ];
          $no = 1;
          foreach ($langkah as $nama => $isi): ?>
            <div class="col-sm-6">
              <div class="langkah">
                <b><?= $no++ ?></b>
                <h3><?= $nama ?></h3>
                <p><?= $isi ?></p>
              </div>
            </div>
          <?php endforeach ?>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 5. Galeri inspirasi -->
<section class="container bagian">
  <div class="judul-bagian"><h2>Galeri inspirasi</h2></div>
  <div class="galeri">
    <?php foreach (['hero-makan' => 'Makan bersama', 'hero-teras' => 'Sore di teras', 'hero-kamar' => 'Istirahat'] as $file => $teks): ?>
      <figure>
        <img src="<?= gambar($file) ?>" alt="<?= $teks ?>">
        <figcaption><?= $teks ?></figcaption>
      </figure>
    <?php endforeach ?>
  </div>
</section>

<!-- 6. Keunggulan dan catatan jujur -->
<section class="container bagian">
  <div class="row gy-4 gx-md-5">
    <div class="col-md-6">
      <h2>Yang kami usahakan</h2>
      <ul class="daftar">
        <li>Ukuran, kayu, dan finishing bisa disesuaikan.</li>
        <li>Harga katalog tertulis jelas.</li>
        <li>Progres pesanan bisa dilacak sendiri.</li>
      </ul>
    </div>
    <div class="col-md-6">
      <div class="catatan">
        <h2>Yang perlu kamu tahu</h2>
        <ul class="daftar mb-0">
          <li>Sistem pre-order, sekitar 10 sampai 45 hari di luar pengiriman.</li>
          <li>Serat dan warna kayu asli bisa berbeda dari gambar.</li>
          <li>Ongkir dihitung terpisah sesuai tujuan.</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- 7. Testimoni -->
<section class="container bagian">
  <div class="judul-bagian"><h2>Kata pembeli</h2></div>
  <div class="row g-4">
    <?php if (!$testimoni): ?>
      <p>Belum ada ulasan. Kamu bisa jadi yang pertama.</p>
    <?php endif ?>
    <?php foreach ($testimoni as $t): ?>
      <div class="col-md-4">
        <div class="kotak h-100">
          <?= bintang($t['rating']) ?>
          <p class="my-2"><?= e($t['komentar']) ?></p>
          <small class="teks-lembut"><?= e($t['nama']) ?>, <?= e($produk[$t['produk_id']]['nama'] ?? '') ?></small>
        </div>
      </div>
    <?php endforeach ?>
  </div>
</section>

<?php require 'partials/footer.php'; ?>
