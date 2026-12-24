<?php
require_once __DIR__ . '/../includes/functions.php';
$halaman = basename($_SERVER['SCRIPT_NAME']);
$menu = [
    'index.php'        => 'Home',
    'catalog.php'      => 'Katalog',
    'custom-order.php' => 'Custom Order',
    'lacak.php'        => 'Lacak Pesanan',
    'about.php'        => 'Tentang',
    'cart.php'         => 'Keranjang',
];
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($judul ?? 'Home') ?> | <?= e(NAMA_TOKO) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600&family=Plus+Jakarta+Sans:wght@400;500;700&display=swap" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light menu-atas sticky-top">
  <div class="container">
    <a class="navbar-brand" href="index.php">Lifther<span>Kriya</span></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Buka menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav mx-auto">
        <?php foreach ($menu as $file => $nama): ?>
          <li class="nav-item">
            <a class="nav-link <?= $halaman === $file ? 'active' : '' ?>" href="<?= $file ?>">
              <?= $nama ?>
              <?php if ($file === 'cart.php'): ?><span class="badge rounded-pill bg-dark" id="jumlah-keranjang">0</span><?php endif ?>
            </a>
          </li>
        <?php endforeach ?>
      </ul>
      <form action="catalog.php" class="kotak-cari">
        <input type="search" name="cari" class="form-control" placeholder="Cari furniture..." aria-label="Cari furniture">
      </form>
    </div>
  </div>
</nav>

<?php if (mode_demo()): ?>
  <div class="pita-demo">Mode demo: data belum tersambung ke Google Sheets.</div>
<?php endif ?>
<main>
