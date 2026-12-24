<?php require_once 'includes/functions.php';
$produk = produk_semua();
$id = is_string($_GET['id'] ?? null) ? $_GET['id'] : '';
if (!isset($produk[$id])) { header('Location: catalog.php'); exit; }
$p = $produk[$id];
$pesan = $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = input('nama', 50); $komentar = input('komentar', 500); $rating = (int)input('rating', 1);
    if (!csrf_ok() || input('website') !== '') $error = 'Sesi kedaluwarsa, muat ulang halaman.';
    elseif ($nama === '' || $komentar === '' || $rating < 1 || $rating > 5) $error = 'Lengkapi nama, rating, dan komentar.';
    elseif (simpan('ulasan', ['tanggal'=>date('Y-m-d H:i'), 'produk_id'=>$id, 'nama'=>$nama, 'rating'=>$rating, 'komentar'=>$komentar, 'status'=>'pending'])) {
        header('Location: product.php?id=' . urlencode($id) . '&ok=1#ulasan'); exit;
    } else $error = 'Gagal menyimpan ulasan. Coba lagi.';
}
if (isset($_GET['ok'])) $pesan = 'Terima kasih, ulasanmu akan tampil setelah disetujui.';
$r = rating_produk($id);
$ulasan = array_reverse(array_filter(ulasan_semua(), fn($u) => $u['produk_id'] === $id));
$sebaran = array_count_values(array_map(fn($u) => (int)$u['rating'], $ulasan));
// Produk serupa: kategori yang sama dulu, lalu ruangan yang sama
$serupa = array_filter($produk, fn($x, $k) => $k !== $id && $x['ruang'] === $p['ruang'], ARRAY_FILTER_USE_BOTH);
uasort($serupa, fn($a, $b) => ($b['kategori'] === $p['kategori']) <=> ($a['kategori'] === $p['kategori']));
$judul = $p['nama']; require 'partials/header.php';
?>
<div class="container py-4">
  <nav aria-label="breadcrumb"><ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="catalog.php">Katalog</a></li>
    <li class="breadcrumb-item"><a href="catalog.php?ruang=<?= urlencode($p['ruang']) ?>"><?= e($p['ruang']) ?></a></li>
    <li class="breadcrumb-item"><a href="catalog.php?ruang=<?= urlencode($p['ruang']) ?>&amp;kategori=<?= urlencode($p['kategori']) ?>"><?= e($p['kategori']) ?></a></li>
  </ol></nav>
  <div class="row g-4">
    <div class="col-md-6"><img src="assets/img/<?= e($p['img']) ?>" class="foto-detail rounded-4" alt="<?= e($p['nama']) ?>"></div>
    <div class="col-md-6">
      <span class="label-kategori"><?= e($p['kategori']) ?></span>
      <h1 class="judul-produk"><?= e($p['nama']) ?></h1>
      <p><?php if ($r['jumlah']): ?><?= bintang($r['rata']) ?> <?= number_format($r['rata'], 1) ?> dari <a href="#ulasan"><?= $r['jumlah'] ?> ulasan</a>
        <?php else: ?><span class="teks-lembut">Belum ada ulasan</span><?php endif ?></p>
      <p class="harga fs-3"><?= rupiah($p['harga']) ?></p>
      <p><?= e($p['deskripsi']) ?></p>
      <table class="table"><tr><th>Bahan</th><td><?= e($p['kayu']) ?></td></tr><tr><th>Ukuran</th><td><?= e($p['ukuran']) ?></td></tr><tr><th>Estimasi PO</th><td><?= $p['po'] ?> hari</td></tr></table>
      <div class="d-flex gap-2 flex-wrap align-items-center">
        <label for="qty" class="visually-hidden">Jumlah</label>
        <input type="number" class="form-control input-qty" id="qty" min="1" max="99" value="1">
        <button class="btn btn-jati btn-lg" data-tambah="<?= e($id) ?>" data-dari="qty">+ Keranjang</button>
        <a class="btn btn-garis btn-lg" href="custom-order.php">Ukuran lain</a>
        <?php if (NOMOR_WA): ?><a class="btn btn-success btn-lg" target="_blank" rel="noopener" href="https://wa.me/<?= e(NOMOR_WA) ?>?text=<?= rawurlencode("Halo, saya mau tanya {$p['nama']}") ?>">Tanya via WhatsApp</a><?php endif ?>
      </div>
    </div>
  </div>
  <div class="row g-4 mt-3" id="ulasan">
    <div class="col-md-6"><h2 class="h4">Ulasan</h2>
      <?php if ($r['jumlah']): ?><div class="kotak mb-3">
        <?php for ($i = 5; $i >= 1; $i--): $n = $sebaran[$i] ?? 0; ?>
        <div class="baris-grafik"><span><?= $i ?> ★</span><div class="batang"><i style="width:<?= round($n / $r['jumlah'] * 100) ?>%"></i></div><span><?= $n ?></span></div>
        <?php endfor ?></div><?php endif ?>
      <?php foreach ($ulasan as $u): ?><div class="kotak mb-2"><?= bintang((float)$u['rating']) ?> <strong><?= e($u['nama']) ?></strong><?php if (!empty($u['contoh'])): ?> <span class="badge text-bg-secondary">contoh</span><?php endif ?><p class="mb-0"><?= e($u['komentar']) ?></p></div>
      <?php endforeach; if (!$ulasan): ?><p>Belum ada ulasan untuk produk ini.</p><?php endif ?>
    </div>
    <div class="col-md-6"><h2 class="h4">Tulis Ulasan</h2>
      <?php if ($pesan): ?><div class="alert alert-success"><?= e($pesan) ?></div><?php endif ?>
      <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif ?>
      <form method="post" class="kotak" action="product.php?id=<?= urlencode($id) ?>#ulasan"><?= csrf_field() ?><input type="text" name="website" class="jebakan" tabindex="-1" autocomplete="off">
        <label class="form-label" for="nama">Nama</label><input class="form-control mb-2" id="nama" name="nama" maxlength="50" value="<?= e(input('nama', 50)) ?>" required>
        <label class="form-label" for="rating">Rating</label><select class="form-select mb-2" id="rating" name="rating" required><option value="">Pilih</option><?php for ($i = 5; $i >= 1; $i--): ?><option value="<?= $i ?>"<?= input('rating', 1) === (string)$i ? ' selected' : '' ?>><?= $i ?> bintang</option><?php endfor ?></select>
        <label class="form-label" for="komentar">Komentar</label><textarea class="form-control mb-3" id="komentar" name="komentar" rows="3" maxlength="500" required><?= e(input('komentar', 500)) ?></textarea>
        <button class="btn btn-jati">Kirim Ulasan</button>
      </form>
    </div>
  </div>
  <h2 class="h4 mt-5">Produk serupa</h2>
  <div class="row g-4">
    <?php foreach (array_slice($serupa, 0, 4, true) as $sid => $s): ?><div class="col-sm-6 col-lg-3"><?= kartu_produk($sid, $s) ?></div><?php endforeach ?>
  </div>
</div>
<?php require 'partials/footer.php'; ?>
