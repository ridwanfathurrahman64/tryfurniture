<?php require_once 'includes/functions.php';
$m = require 'includes/estimasi.php';
$error = ''; $sukses = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = input('nama', 60); $wa = input('wa', 20); $jenis = input('jenis', 30); $kayu = input('kayu', 30); $fin = input('finishing', 30);
    $p = (int)input('panjang', 4); $l = (int)input('lebar', 4); $t = (int)input('tinggi', 4);
    $berkas = null; $f = $_FILES['referensi'] ?? null;
    if (!$_POST) $error = 'Ukuran file terlalu besar.';
    elseif (!csrf_ok()) $error = 'Sesi kedaluwarsa, muat ulang halaman.';
    elseif ($nama === '' || !wa_valid($wa)) $error = 'Isi nama dan nomor WhatsApp yang benar (08...).';
    elseif (!isset($m['jenis'][$jenis], $m['kayu'][$kayu], $m['finishing'][$fin])) $error = 'Pilih jenis, kayu, dan finishing.';
    elseif (min($p, $l, $t) < 20 || max($p, $l, $t) > 400) $error = 'Ukuran harus antara 20 dan 400 cm.';
    elseif ($f && $f['error'] !== UPLOAD_ERR_NO_FILE) {
        $izin = ['image/jpeg'=>'jpg', 'image/png'=>'png', 'application/pdf'=>'pdf'];
        $mime = $f['error'] === UPLOAD_ERR_OK ? mime_content_type($f['tmp_name']) : '';
        if ($f['error'] !== UPLOAD_ERR_OK || $f['size'] > 2 * 1024 * 1024 || !isset($izin[$mime])) $error = 'Referensi harus JPG, PNG, atau PDF maksimal 2 MB.';
        else $berkas = ['ext'=>$izin[$mime], 'mime'=>$mime, 'tmp'=>$f['tmp_name']];
    }
    if (!$error) {
        [$bp, $bl, $bt, $dasar] = $m['jenis'][$jenis];
        $harga = $dasar * pow(($p * $l * $t) / ($bp * $bl * $bt), $m['pangkat']) * $m['kayu'][$kayu] * $m['finishing'][$fin];
        $min = round($harga * (1 - $m['rentang']), -4); $max = round($harga * (1 + $m['rentang']), -4);
        $kode = kode_pesanan('CST'); $ref = ''; $kirim = null;
        if ($berkas) {
            $namaFile = "$kode.{$berkas['ext']}";
            if (mode_demo()) {
                if (!is_dir('data/uploads')) mkdir('data/uploads', 0755, true);
                if (move_uploaded_file($berkas['tmp'], "data/uploads/$namaFile")) $ref = $namaFile;
            } else {
                $kirim = ['name'=>$namaFile, 'mime'=>$berkas['mime'], 'data'=>base64_encode(file_get_contents($berkas['tmp']))];
            }
        }
        $baris = ['kode'=>$kode, 'tanggal'=>date('Y-m-d H:i'), 'nama'=>$nama, 'wa'=>$wa, 'jenis'=>$jenis, 'panjang'=>$p, 'lebar'=>$l, 'tinggi'=>$t,
                  'kayu'=>$kayu, 'finishing'=>$fin, 'catatan'=>input('catatan', 500), 'estimasi_min'=>$min, 'estimasi_max'=>$max, 'referensi'=>$ref, 'status'=>'Diterima'];
        if (simpan('custom', $baris, $kirim)) $sukses = ['kode'=>$kode, 'min'=>$min, 'max'=>$max];
        else $error = 'Gagal mengirim permintaan. Coba lagi.';
    }
}
$judul = 'Custom Order'; require 'partials/header.php';
?>
<div class="container py-4">
<?php if ($sukses): ?>
  <div class="kotak text-center"><h1>Permintaan custom diterima</h1><p>Kode pesanan:</p><p class="kode"><?= e($sukses['kode']) ?></p>
    <p>Estimasi <?= rupiah($sukses['min']) ?> sampai <?= rupiah($sukses['max']) ?>. Harga final dikonfirmasi pengrajin.</p>
    <a class="btn btn-jati" href="lacak.php">Lacak Pesanan</a></div>
<?php else: ?>
  <h1>Custom Order</h1><p>Isi ukuran dan bahan, estimasi harga muncul otomatis.</p>
  <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif ?>
  <form method="post" enctype="multipart/form-data" class="row g-4" id="form-custom" data-model="<?= e(json_encode($m)) ?>">
    <?= csrf_field() ?>
    <div class="col-lg-8"><div class="kotak row g-3">
      <div class="col-md-6"><label class="form-label" for="nama">Nama</label><input class="form-control" id="nama" name="nama" value="<?= e(input('nama')) ?>" required></div>
      <div class="col-md-6"><label class="form-label" for="wa">No. WhatsApp</label><input class="form-control" id="wa" name="wa" inputmode="tel" value="<?= e(input('wa')) ?>" required></div>
      <?php foreach (['jenis'=>'Jenis furniture', 'kayu'=>'Bahan kayu', 'finishing'=>'Finishing'] as $k => $label): ?>
      <div class="col-md-4"><label class="form-label" for="<?= $k ?>"><?= $label ?></label><select class="form-select" id="<?= $k ?>" name="<?= $k ?>" required>
        <?php foreach (array_keys($m[$k]) as $o): ?><option<?= input($k) === $o ? ' selected' : '' ?>><?= e($o) ?></option><?php endforeach ?></select></div>
      <?php endforeach ?>
      <?php foreach (['panjang'=>60, 'lebar'=>60, 'tinggi'=>90] as $k => $awal): ?>
      <div class="col-4"><label class="form-label" for="<?= $k ?>"><?= ucfirst($k) ?> (cm)</label><input type="number" class="form-control" id="<?= $k ?>" name="<?= $k ?>" min="20" max="400" value="<?= e(input($k) ?: $awal) ?>" required></div>
      <?php endforeach ?>
      <div class="col-12"><label class="form-label" for="catatan">Catatan</label><textarea class="form-control" id="catatan" name="catatan" rows="3" maxlength="500"><?= e(input('catatan', 500)) ?></textarea></div>
      <div class="col-12"><label class="form-label" for="referensi">Upload referensi (JPG/PNG/PDF, maks 2 MB)</label><input type="file" class="form-control" id="referensi" name="referensi" accept=".jpg,.jpeg,.png,.pdf"></div>
    </div></div>
    <div class="col-lg-4"><div class="kotak kotak-estimasi"><h2 class="h5">Estimasi Harga</h2><p class="harga fs-4" id="estimasi">-</p>
      <p class="small">Perkiraan awal dengan rentang ±15%. Belum termasuk ongkir.</p><button class="btn btn-jati w-100">Kirim Permintaan</button></div></div>
  </form>
<?php endif ?>
</div>
<?php require 'partials/footer.php'; ?>
