<?php $judul = 'Statistik Toko'; require 'partials/header.php';
// Hanya angka gabungan, tidak menampilkan data pribadi pembeli
$pesanan = ambil('pesanan'); $custom = ambil('custom'); $ulasan = ulasan_semua(); $produk = produk_semua();
$nilai = array_map('floatval', array_column($pesanan, 'subtotal'));
$rating = array_map('intval', array_column($ulasan, 'rating'));
$n = count($rating);
$sebaran = array_count_values($rating);
$jenis = array_count_values(array_column($custom, 'jenis'));
$peringkat = [];
foreach ($produk as $id => $p) $peringkat[] = ['nama'=>$p['nama']] + rating_produk($id);
usort($peringkat, fn($a, $b) => $b['bayes'] <=> $a['bayes']);
$peringkat = array_slice($peringkat, 0, 10);
$kartu = [
  'Pesanan katalog' => count($pesanan), 'Pesanan custom' => count($custom),
  'Rata-rata nilai pesanan' => $nilai ? rupiah(array_sum($nilai) / count($nilai)) : '-',
  'Median nilai pesanan' => $nilai ? rupiah(median($nilai)) : '-',
  'Simpangan baku pesanan' => count($nilai) > 1 ? rupiah(simpangan_baku($nilai)) : '-',
  'Rata-rata rating' => $n ? number_format(array_sum($rating) / $n, 2) . " (n=$n)" : '-',
];
?>
<div class="container py-4">
  <h1>Statistik Toko</h1>
  <?php if (mode_demo()): ?><p class="alert alert-info">Ulasan di halaman ini termasuk data contoh.</p><?php endif ?>
  <div class="row g-3 mb-4"><?php foreach ($kartu as $label => $v): ?><div class="col-6 col-md-4"><div class="kotak h-100"><small><?= $label ?></small><div class="harga fs-4"><?= e($v) ?></div></div></div><?php endforeach ?></div>
  <div class="row g-4">
    <div class="col-md-6"><div class="kotak h-100"><h2 class="h5">Sebaran Rating</h2>
      <?php for ($i = 5; $i >= 1; $i--): $f = $sebaran[$i] ?? 0; $pct = $n ? round($f / $n * 100) : 0; ?>
        <div class="baris-grafik"><span><?= $i ?> ★</span><div class="batang"><i style="width:<?= $pct ?>%"></i></div><span><?= $f ?></span></div>
      <?php endfor ?></div></div>
    <div class="col-md-6"><div class="kotak h-100"><h2 class="h5">Minat Custom per Jenis</h2>
      <?php foreach ($jenis as $j => $f): ?><div class="baris-grafik lebar"><span><?= e($j) ?></span><div class="batang"><i style="width:<?= round($f / max($jenis) * 100) ?>%"></i></div><span><?= $f ?></span></div>
      <?php endforeach; if (!$jenis): ?><p>Belum ada pesanan custom.</p><?php endif ?></div></div>
    <div class="col-12"><div class="kotak"><h2 class="h5">10 Produk Teratas (Rating Bayesian)</h2>
      <p class="small">Skor = (v·R + m·C) / (v + m), dengan v = jumlah ulasan, R = rata-rata produk, C = rata-rata semua ulasan, m = 5. Produk dengan sedikit ulasan ditarik mendekati rata-rata toko.</p>
      <div class="table-responsive"><table class="table mb-0"><tr><th>Produk</th><th>v</th><th>R</th><th>Skor</th></tr>
      <?php foreach ($peringkat as $x): ?><tr><td><?= e($x['nama']) ?></td><td><?= $x['jumlah'] ?></td><td><?= $x['jumlah'] ? number_format($x['rata'], 2) : '-' ?></td><td><?= number_format($x['bayes'], 2) ?></td></tr><?php endforeach ?>
      </table></div></div></div>
  </div>
</div>
<?php require 'partials/footer.php'; ?>
