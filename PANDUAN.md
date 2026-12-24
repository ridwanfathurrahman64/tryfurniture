# Panduan Website LiftherKriya (Responsi 2 Praktikum SIM)

## 1. Jalankan di laptop
1. Pasang XAMPP (PHP 8 ke atas).
2. Salin folder `furniture-jepara` ke `htdocs` (Windows: `C:\xampp\htdocs`, Mac: `/Applications/XAMPP/htdocs`).
3. Start Apache, lalu buka `http://localhost/furniture-jepara/`.
4. Perlu internet, karena Bootstrap diambil dari CDN.

Sebelum spreadsheet disambungkan, website berjalan dalam **mode demo** (data masuk ke folder `data/`).
Di Mac/Linux, folder `data/` harus bisa ditulis oleh Apache: `chmod -R 777 data` (hanya untuk di laptop).

## 2. Sambungkan ke Google Sheets
1. Buat Google Sheets baru.
2. Menu **Extensions > Apps Script**, hapus isinya, tempel `apps-script/Code.gs`.
3. Ganti `TOKEN` dengan kata acak yang panjang.
4. Pilih fungsi `setup`, klik **Run**, lalu setujui izinnya. Tiga tab terbentuk: `pesanan`, `custom`, `ulasan`.
5. **Deploy > New deployment > Web app**. Execute as: **Me**. Who has access: **Anyone**. Salin URL yang berakhiran `/exec`.
6. Salin `includes/config.local.example.php` menjadi `includes/config.local.php`, isi URL dan token.
7. Coba kirim satu pesanan, lalu lihat apakah barisnya muncul di Sheet.

Kalau `Code.gs` diubah: **Deploy > Manage deployments > Edit > New version**.

Cara pemilik toko memakai Sheet:
- Ubah kolom `status` pesanan menjadi `Diterima`, `Diproses`, `Finishing`, `Dikirim`, atau `Selesai`. Halaman Lacak Pesanan ikut berubah.
- Ulasan baru berstatus `pending`. Ubah menjadi `approved` agar tampil (paling lambat 1 menit).

Sheet berisi nama, nomor WA, dan alamat. Untuk link di Google Classroom, bagikan **hanya ke email dosen** (Viewer),
atau buat salinan berisi data uji saja. Jangan "Anyone with the link" kalau sudah ada data pembeli asli.

## 3. Upload ke GitHub
Cara paling mudah: **GitHub Desktop** > File > Add local repository > pilih folder > Publish.
Atau lewat terminal:

    git init
    git add .
    git commit -m "Website furniture Jepara"
    git branch -M main
    git remote add origin https://github.com/USERNAME/furniture-jepara.git
    git push -u origin main

Pastikan `config.local.php` TIDAK ikut ter-upload (sudah diatur di `.gitignore`).

## 4. Online-kan (deploy)
GitHub Pages tidak bisa menjalankan PHP, jadi butuh hosting PHP. Opsi gratis: InfinityFree.
1. Buat akun dan subdomain.
2. Upload seluruh isi folder ke `htdocs` lewat File Manager atau FTP, termasuk `config.local.php` dan file `.htaccess`.
3. Tes kirim pesanan dari link online. Lakukan paling lambat H-3, supaya masih sempat ganti hosting kalau koneksi ke Google gagal.

## 5. Bahan tanya jawab
**Alurnya bagaimana?** Browser mengirim form ke PHP, PHP memvalidasi, lalu mengirim JSON dengan cURL ke Apps Script,
dan Apps Script menulis baris ke Google Sheets.

**Keranjang disimpan di mana?** Di `localStorage` browser (`assets/js/app.js`). Saat dikirim, server menghitung ulang
harga dari `includes/produk.php`, sehingga harga tidak bisa dimanipulasi dari browser.

**Rating Bayesian itu apa?** Skor = (v·R + m·C) / (v + m). v = jumlah ulasan produk, R = rata-ratanya,
C = rata-rata semua ulasan, m = 5 (bobot prior). Produk dengan satu ulasan bintang 5 tidak langsung
mengalahkan produk dengan puluhan ulasan bintang 4,8.

**Estimasi custom dari mana?** harga dasar × (volume/volume dasar)^0,7 × faktor kayu × faktor finishing, ±15%.
Pangkat 0,7 artinya harga naik lebih lambat daripada volume. **Semua koefisien masih asumsi**, bukan hasil
data. Katakan terus terang. Pengembangan: regresi log-linear dari data harga pengrajin.

**Kenapa median dan simpangan baku?** Median tidak terpengaruh pesanan yang sangat mahal. Simpangan baku
(pembagi n−1) menunjukkan seberapa beragam nilai pesanan.

**Keamanannya?** Token CSRF, `htmlspecialchars` (cegah XSS), validasi server, cek tipe dan ukuran file,
pencegahan rumus di Sheet, lacak pesanan butuh kode + 4 digit WA, rahasia tidak masuk GitHub.

**Kekurangannya?** Belum ada pembayaran online, halaman admin, atau verifikasi bahwa pengulas benar pembeli.
Halaman Statistik masih publik.

## 6. Peta file untuk tiap anggota
| Orang | Bagian | File |
|---|---|---|
| 1 | Layout, Home, Tentang | `index.php`, `about.php`, `partials/`, `assets/css/style.css` |
| 2 | Katalog, Rating, Keranjang | `catalog.php`, `product.php`, `cart.php`, `assets/js/app.js` |
| 3 | Custom, Sheets, Deploy | `custom-order.php`, `api/`, `lacak.php`, `apps-script/Code.gs` |

Foto asli: simpan sebagai `assets/img/foto/hero-teras.jpg`, `hero-makan.jpg`, `hero-kamar.jpg`. Otomatis menggantikan ilustrasi.

## 7. Sebelum dipakai UMKM sungguhan
- Ganti nama toko dan nomor WA di `includes/config.php`.
- Ganti produk, harga, ukuran (`includes/produk.php`), serta foto di `assets/img/produk/` dengan foto asli milik UMKM.
- Kalibrasi `includes/estimasi.php` bersama pengrajin.
- Cek teks material dan pengiriman di `about.php`.
- Beri kata sandi pada halaman Statistik.
- Pakai hosting berbayar dan domain sendiri.
