</main>

<footer class="kaki">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-5">
        <p class="kaki-nama">LiftherKriya</p>
        <p class="mb-0">Furniture kayu buatan pengrajin Jepara, siap pakai maupun pesan sesuai ukuran.</p>
      </div>
      <div class="col-6 col-md-3">
        <p class="fw-bold">Belanja</p>
        <a href="catalog.php">Katalog</a><a href="custom-order.php">Custom Order</a><a href="cart.php">Keranjang</a>
      </div>
      <div class="col-6 col-md-4">
        <p class="fw-bold">Bantuan</p>
        <a href="lacak.php">Lacak Pesanan</a><a href="statistik.php">Statistik Toko</a><a href="about.php#kirim">Info Pengiriman</a>
      </div>
    </div>
    <p class="small opacity-75 mt-4 mb-0">Proyek Responsi Praktikum SIM. Produk dan harga masih contoh.</p>
  </div>
</footer>

<?php if (NOMOR_WA): ?>
  <a class="tombol-wa" href="https://wa.me/<?= e(NOMOR_WA) ?>" target="_blank" rel="noopener">Chat WhatsApp</a>
<?php endif ?>

<script>window.PRODUK = <?= json_encode(array_map(fn($p) => ['nama'=>$p['nama'], 'harga'=>$p['harga'], 'img'=>$p['img'], 'po'=>$p['po']], produk_semua()), JSON_HEX_TAG) ?>;</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/app.js"></script>
</body>
</html>
