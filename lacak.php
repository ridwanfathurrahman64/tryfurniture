<?php require_once 'includes/functions.php';
$hasil = null; $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode = strtoupper(trim(input('kode', 30)));
    $akhir = preg_replace('/\D/', '', input('akhir', 4));
    if (!csrf_ok()) $error = 'Sesi kedaluwarsa, muat ulang halaman.';
    else {
        foreach (ambil(str_starts_with($kode, 'CST') ? 'custom' : 'pesanan', true) as $b) {
            // Kode + 4 digit akhir WA harus cocok, supaya data orang lain tidak bisa diintip
            $kodeBaris = (string)($b['kode'] ?? '');
            $waBaris = (string)($b['wa'] ?? '');
            if ($kodeBaris === $kode && substr(preg_replace('/\D/', '', $waBaris), -4) === $akhir) { $hasil = $b; break; }
        }
        if (!$hasil) $error = 'Pesanan tidak ditemukan. Periksa kode dan nomor.';
    }
}
$tahap = ['Diterima', 'Diproses', 'Finishing', 'Dikirim', 'Selesai'];
$judul = 'Lacak Pesanan'; require 'partials/header.php';
?>
<div class="container py-4" style="max-width:720px">
  <h1>Lacak Pesanan</h1>
  <form method="post" class="kotak row g-3"><?= csrf_field() ?>
    <div class="col-md-6"><label class="form-label" for="kode">Kode pesanan</label><input class="form-control" id="kode" name="kode" placeholder="ORD-261223-ABC123" value="<?= e(input('kode')) ?>" required></div>
    <div class="col-md-3"><label class="form-label" for="akhir">4 digit akhir WA</label><input class="form-control" id="akhir" name="akhir" inputmode="numeric" pattern="\d{4}" maxlength="4" required></div>
    <div class="col-md-3 d-flex align-items-end"><button class="btn btn-jati w-100">Lacak</button></div>
  </form>
  <?php if ($error): ?><div class="alert alert-warning mt-3"><?= e($error) ?></div><?php endif ?>
  <?php if ($hasil): $posisi = array_search($hasil['status'], $tahap, true); ?>
  <div class="kotak mt-3"><h2 class="h5"><?= e($hasil['kode']) ?></h2><p>Status: <strong><?= e($hasil['status']) ?></strong></p>
    <ol class="tahap"><?php foreach ($tahap as $i => $t): ?><li class="<?= $posisi !== false && $i <= $posisi ? 'lewat' : '' ?>"><?= $t ?></li><?php endforeach ?></ol></div>
  <?php endif ?>
</div>
<?php require 'partials/footer.php'; ?>
