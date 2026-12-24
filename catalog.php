<?php $judul = 'Katalog'; require 'partials/header.php';
$produk = produk_semua();
$q = fn(string $k) => is_string($_GET[$k] ?? null) ? mb_substr($_GET[$k], 0, 50) : '';
$pilihRuang = $q('ruang'); $pilihKategori = $q('kategori'); $cari = $q('cari');
$kategori = [];   // kategori => ruang
foreach ($produk as $p) $kategori[$p['kategori']] = $p['ruang'];
$rentang = ['0-999999999'=>'Semua harga', '0-1000000'=>'Sampai Rp1 juta', '1000001-3000000'=>'Rp1 juta – 3 juta',
            '3000001-7000000'=>'Rp3 juta – 7 juta', '7000001-999999999'=>'Di atas Rp7 juta'];
?>
<div class="container py-4">
  <h1>Katalog Produk</h1>
  <form class="kotak row g-3 mb-3" id="filter" onsubmit="return false">
    <div class="col-md-4"><label class="form-label" for="f-cari">Cari</label><input type="search" class="form-control" id="f-cari" placeholder="mis. meja jati" value="<?= e($cari) ?>"></div>
    <div class="col-md-4"><label class="form-label" for="f-ruang">Ruangan</label><select class="form-select" id="f-ruang"><option value="">Semua ruangan</option>
      <?php foreach (array_unique(array_column($produk, 'ruang')) as $r): ?><option<?= $r === $pilihRuang ? ' selected' : '' ?>><?= e($r) ?></option><?php endforeach ?></select></div>
    <div class="col-md-4"><label class="form-label" for="f-kategori">Kategori</label><select class="form-select" id="f-kategori"><option value="">Semua kategori</option>
      <?php foreach ($kategori as $k => $r): ?><option data-ruang="<?= e($r) ?>"<?= $k === $pilihKategori ? ' selected' : '' ?>><?= e($k) ?></option><?php endforeach ?></select></div>
    <div class="col-md-4"><label class="form-label" for="f-harga">Harga</label><select class="form-select" id="f-harga">
      <?php foreach ($rentang as $v => $teks): ?><option value="<?= $v ?>"><?= $teks ?></option><?php endforeach ?></select></div>
    <div class="col-md-4"><label class="form-label" for="f-urut">Urutkan</label><select class="form-select" id="f-urut">
      <option value="bayes">Rekomendasi (rating Bayesian)</option><option value="murah">Harga termurah</option><option value="mahal">Harga termahal</option></select></div>
    <div class="col-md-4 d-flex align-items-end"><button type="button" class="btn btn-garis w-100" id="f-reset">Reset filter</button></div>
  </form>
  <p class="teks-lembut" id="info-hasil" aria-live="polite"></p>
  <div class="row g-4" id="daftar">
    <?php foreach ($produk as $id => $p): $r = rating_produk($id); ?>
    <div class="col-sm-6 col-lg-3 item" data-nama="<?= e(mb_strtolower($p['nama'] . ' ' . $p['kayu'] . ' ' . $p['kategori'])) ?>" data-ruang="<?= e($p['ruang']) ?>" data-kategori="<?= e($p['kategori']) ?>" data-harga="<?= $p['harga'] ?>" data-bayes="<?= $r['bayes'] ?>"><?= kartu_produk($id, $p) ?></div>
    <?php endforeach ?>
  </div>
  <div class="text-center mt-4"><button type="button" class="btn btn-garis" id="lebih">Tampilkan lebih banyak</button></div>
  <p id="kosong" class="text-center py-5" hidden>Tidak ada produk yang cocok. Coba longgarkan filter.</p>
</div>
<?php require 'partials/footer.php'; ?>
