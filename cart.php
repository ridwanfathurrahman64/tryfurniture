<?php require_once 'includes/functions.php';
$error = ''; $sukses = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $produk = produk_semua();
    $nama = input('nama', 60); $wa = input('wa', 20); $alamat = input('alamat', 300);
    $keranjang = json_decode(input('keranjang', 6000), true);
    $item = []; $subtotal = 0; $jumlah = 0;
    // Harga SELALU dihitung ulang di server, tidak percaya angka dari browser
    foreach (is_array($keranjang) ? $keranjang : [] as $id => $qty) {
        $qty = min(99, max(0, (int)$qty));
        if (!isset($produk[$id]) || !$qty) continue;
        $item[] = $produk[$id]['nama'] . " x$qty";
        $subtotal += $produk[$id]['harga'] * $qty; $jumlah += $qty;
    }
    if (!csrf_ok()) $error = 'Sesi kedaluwarsa, muat ulang halaman.';
    elseif (!$item) $error = 'Keranjang masih kosong.';
    elseif ($nama === '' || $alamat === '' || !wa_valid($wa)) $error = 'Lengkapi nama, alamat, dan nomor WhatsApp yang benar (08...).';
    else {
        $kode = kode_pesanan('ORD');
        if (simpan('pesanan', ['kode'=>$kode, 'tanggal'=>date('Y-m-d H:i'), 'nama'=>$nama, 'wa'=>$wa, 'alamat'=>$alamat, 'item'=>implode(', ', $item), 'jumlah'=>$jumlah, 'subtotal'=>$subtotal, 'status'=>'Diterima'])) {
            $sukses = ['kode'=>$kode, 'item'=>implode(', ', $item), 'subtotal'=>$subtotal];
        } else $error = 'Gagal mengirim pesanan. Keranjangmu masih tersimpan, coba lagi.';
    }
}
$judul = 'Keranjang'; require 'partials/header.php';
?>
<div class="container py-4">
<?php if ($sukses): ?>
  <div class="kotak text-center" id="pesanan-sukses">
    <h1>Pesanan diterima</h1>
    <p>Simpan kode ini untuk melacak pesanan:</p><p class="kode"><?= e($sukses['kode']) ?></p>
    <p><?= e($sukses['item']) ?><br><strong>Subtotal <?= rupiah($sukses['subtotal']) ?></strong> (belum termasuk ongkir)</p>
    <?php if (NOMOR_WA): ?><a class="btn btn-success" href="https://wa.me/<?= e(NOMOR_WA) ?>?text=<?= rawurlencode("Halo, saya sudah pesan dengan kode {$sukses['kode']}: {$sukses['item']}") ?>">Konfirmasi via WhatsApp</a><?php endif ?>
    <a class="btn btn-jati" href="lacak.php">Lacak Pesanan</a>
  </div>
<?php else: ?>
  <h1>Keranjang Belanja</h1>
  <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif ?>
  <div class="row g-4">
    <div class="col-lg-7"><div id="isi-keranjang"></div>
      <button type="button" class="btn btn-link text-danger px-0" id="kosongkan" hidden>Kosongkan keranjang</button></div>
    <div class="col-lg-5"><div class="kotak">
      <h2 class="h5">Ringkasan Pesanan</h2>
      <ul class="list-unstyled small" id="r-rincian"></ul>
      <p class="d-flex justify-content-between"><span>Total barang</span><strong id="r-jumlah">0</strong></p>
      <p class="d-flex justify-content-between"><span>Subtotal</span><strong id="r-subtotal">Rp0</strong></p>
      <p class="d-flex justify-content-between"><span>Estimasi PO terlama</span><strong id="r-po">-</strong></p>
      <p class="small teks-lembut">Belum termasuk ongkir. Ongkir dikonfirmasi setelah pesanan diterima.</p>
      <hr>
      <form method="post"><?= csrf_field() ?><input type="hidden" name="keranjang" id="input-keranjang">
        <label class="form-label" for="nama">Nama</label><input class="form-control mb-2" id="nama" name="nama" maxlength="60" value="<?= e(input('nama')) ?>" required>
        <label class="form-label" for="wa">No. WhatsApp</label><input class="form-control mb-2" id="wa" name="wa" inputmode="tel" placeholder="08xxxxxxxxxx" value="<?= e(input('wa')) ?>" required>
        <label class="form-label" for="alamat">Alamat kirim</label><textarea class="form-control mb-3" id="alamat" name="alamat" maxlength="300" required><?= e(input('alamat', 300)) ?></textarea>
        <button class="btn btn-jati w-100" id="tombol-pesan">Kirim Pesanan</button>
      </form>
    </div></div>
  </div>
<?php endif ?>
</div>
<?php require 'partials/footer.php'; ?>
