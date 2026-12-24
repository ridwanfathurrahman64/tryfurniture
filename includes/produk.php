<?php
// Data produk (CONTOH). Harga, ukuran, bahan, dan lama PO harus diganti dengan data asli pengrajin.
// Foto ada di assets/img/produk/<id>.jpg
// Urutan isi: id => [nama, harga, ukuran, bahan, lama PO (hari), deskripsi]
$katalog = [
'Ruang Tamu' => [
  'Sofa' => [
    'scandinavian-sofa' => ['Sofa Skandinavia 3 Dudukan', 4800000, '210 x 85 x 80 cm', 'Jati, kain linen', 30, 'Sofa krem dengan rangka dan kaki kayu terang.'],
    'sectional-l-sofa'  => ['Sofa L Abu Modern', 7500000, '270 x 180 x 85 cm', 'Mahoni, kain', 35, 'Sofa bentuk L untuk ruang tamu yang lapang.'],
    'velvet-sofa'       => ['Sofa Beludru Hijau', 6200000, '210 x 90 x 80 cm', 'Mahoni, beludru', 30, 'Beludru hijau tua dengan alas berwarna emas.'],
  ],
  'Kursi Tamu' => [
    'classic-velvet-chair' => ['Kursi Tamu Klasik Ukir', 2850000, '70 x 72 x 110 cm', 'Jati, beludru', 30, 'Rangka berukir dengan dudukan beludru biru tua.'],
    'curved-lounge-chair'  => ['Kursi Lounge Lengkung', 2400000, '80 x 78 x 75 cm', 'Mahoni, kain boucle', 21, 'Bentuk membulat yang empuk untuk sudut baca.'],
    'teak-accent-chair'    => ['Kursi Aksen Jati', 1750000, '68 x 75 x 82 cm', 'Jati, kain', 18, 'Rangka jati bergaya retro dengan bantalan kuning.'],
  ],
  'Coffee Table' => [
    'walnut-coffee-table'     => ['Meja Kopi Walnut', 1650000, '120 x 60 x 45 cm', 'Jati finishing walnut', 14, 'Meja lonjong dengan rak bawah berkisi.'],
    'travertine-coffee-table' => ['Meja Kopi Bulat Travertine', 3200000, 'Ø 90 x 40 cm', 'Mindi, motif travertine', 21, 'Meja bulat dengan badan beralur.'],
    'marble-coffee-table'     => ['Meja Kopi Marmer Oval', 3400000, '130 x 70 x 42 cm', 'Marmer, rangka logam emas', 21, 'Daun marmer putih dengan kaki menyilang.'],
  ],
  'Side Table' => [
    'oak-side-table'        => ['Meja Samping Oak', 550000, 'Ø 50 x 55 cm', 'Mindi finishing oak', 10, 'Meja bulat kecil berkaki tiga.'],
    'marble-side-table'     => ['Meja Samping Marmer', 1450000, 'Ø 45 x 55 cm', 'Marmer, kuningan', 14, 'Daun marmer di atas kaki berwarna kuningan.'],
    'travertine-side-table' => ['Meja Samping Travertine', 1150000, 'Ø 45 x 55 cm', 'Mindi, motif travertine', 14, 'Kaki silinder beralur, serasi dengan meja kopinya.'],
  ],
  'Rak TV' => [
    'walnut-tv-credenza' => ['Bufet TV Walnut', 3600000, '180 x 45 x 60 cm', 'Jati finishing walnut', 25, 'Pintu geser berkisi, rak terbuka, dan laci.'],
    'rattan-tv-cabinet'  => ['Rak TV Rotan', 2500000, '180 x 40 x 50 cm', 'Mahoni, anyaman rotan', 21, 'Kabinet rendah dengan pintu anyaman.'],
    'floating-tv-unit'   => ['Rak TV Gantung Hitam', 4200000, '240 x 35 x 40 cm', 'Multipleks, cat duco', 25, 'Menempel di dinding sehingga lantai tetap lega.'],
  ],
  'Kabinet' => [
    'walnut-credenza'          => ['Kabinet Credenza Walnut', 3300000, '160 x 45 x 80 cm', 'Jati finishing walnut', 25, 'Gaya retro dengan pintu geser dan tiga laci.'],
    'scandinavian-sideboard'   => ['Sideboard Skandinavia', 2900000, '160 x 42 x 75 cm', 'Mindi', 21, 'Empat pintu polos berwarna kayu terang.'],
    'travertine-black-cabinet' => ['Kabinet Travertine Hitam', 4100000, '150 x 45 x 85 cm', 'Mahoni, motif travertine', 28, 'Pintu beralur dengan bingkai hitam.'],
  ],
],
'Ruang Keluarga' => [
  'Sofa Sectional' => [
    'nordic-l-sofa'        => ['Sofa L Nordic', 7200000, '260 x 170 x 85 cm', 'Jati, kain', 35, 'Sofa L berkaki kayu dengan warna netral.'],
    'curved-cream-sofa'    => ['Sofa Lengkung Krem', 9500000, '320 x 160 x 75 cm', 'Mahoni, kain boucle', 45, 'Sofa melengkung untuk ruang keluarga besar.'],
    'brown-leather-l-sofa' => ['Sofa L Kulit Cokelat', 9800000, '270 x 180 x 82 cm', 'Jati, kulit sintetis', 40, 'Sofa L dengan jahitan kancing.'],
  ],
  'Armchair' => [
    'wood-armchair'     => ['Armchair Kayu Lengkung', 1850000, '68 x 75 x 80 cm', 'Jati, kain', 18, 'Sandaran tangan kayu melengkung.'],
    'leather-armchair'  => ['Armchair Kulit Klasik', 3900000, '90 x 90 x 100 cm', 'Mahoni, kulit sintetis', 30, 'Sandaran tinggi berkancing, nyaman untuk membaca.'],
    'corduroy-armchair' => ['Armchair Korduroi', 2700000, '110 x 90 x 80 cm', 'Mahoni, kain korduroi', 25, 'Dudukan lebar berwarna terakota.'],
  ],
  'Meja Multifungsi' => [
    'storage-coffee-table' => ['Meja Tamu Angkat + Laci', 2600000, '120 x 60 x 45 cm', 'Jati', 21, 'Daun meja bisa diangkat, ada laci penyimpanan.'],
    'nesting-coffee-table' => ['Meja Susun 3', 1950000, '90 x 60 x 45 cm', 'Mahoni, rangka besi', 18, 'Tiga meja yang bisa disusun atau dipisah.'],
    'rattan-round-table'   => ['Meja Bulat Rotan', 1350000, 'Ø 75 x 40 cm', 'Rotan, daun mindi', 14, 'Badan anyaman rotan dengan pegangan.'],
  ],
  'Penyimpanan Dinding' => [
    'walnut-wall-shelf'    => ['Rak Dinding Walnut Modular', 4500000, '240 x 40 x 180 cm', 'Jati finishing walnut', 30, 'Ambalan dan kabinet gantung yang menempel di dinding.'],
    'cube-wall-shelf'      => ['Rak Kubus Dinding', 3100000, '200 x 35 x 200 cm', 'Multipleks', 25, 'Susunan kotak, sebagian berpintu.'],
    'industrial-wall-rack' => ['Rak Industrial + Tangga', 8500000, '300 x 45 x 240 cm', 'Trembesi, rangka besi', 45, 'Rak tinggi bergaya industrial dengan tangga geser.'],
  ],
  'Karpet' => [
    'jute-area-rug'  => ['Karpet Goni', 750000, '200 x 290 cm', 'Serat goni', 7, 'Anyaman serat alami berwarna pasir.'],
    'moroccan-rug'   => ['Karpet Motif Maroko', 950000, '200 x 290 cm', 'Wol sintetis', 7, 'Motif wajik dengan rumbai.'],
    'white-shag-rug' => ['Karpet Bulu Putih', 850000, '200 x 290 cm', 'Poliester', 7, 'Bulu tebal yang lembut.'],
  ],
],
'Dapur & Ruang Makan' => [
  'Meja Makan' => [
    'oak-dining-table'       => ['Meja Makan Oak 6 Orang', 3500000, '180 x 90 x 75 cm', 'Jati finishing oak', 25, 'Meja persegi panjang (kursi dijual terpisah).'],
    'oval-dining-table'      => ['Meja Makan Oval', 4200000, '180 x 100 x 75 cm', 'Trembesi', 30, 'Meja lonjong berkaki beralur (kursi dijual terpisah).'],
    'farmhouse-dining-table' => ['Meja Makan Farmhouse', 4600000, '200 x 95 x 76 cm', 'Jati', 30, 'Kaki bubut bergaya pedesaan (kursi dijual terpisah).'],
  ],
  'Kursi Makan' => [
    'cane-dining-chair'   => ['Kursi Makan Rotan', 650000, '55 x 52 x 80 cm', 'Mahoni, anyaman rotan', 14, 'Harga per kursi.'],
    'fabric-dining-chair' => ['Kursi Makan Kain', 700000, '50 x 55 x 82 cm', 'Kain, kaki besi', 14, 'Sandaran membulat, harga per kursi.'],
    'metal-dining-chair'  => ['Kursi Makan Besi', 500000, '45 x 50 x 85 cm', 'Besi, dudukan kayu', 10, 'Gaya industrial, harga per kursi.'],
  ],
  'Kitchen Set' => [
    'classic-kitchen-set' => ['Kitchen Set Klasik Krem', 18500000, 'Panjang 4 m', 'Multipleks, cat duco', 60, 'Kabinet atas dan bawah bergaya klasik.'],
    'modern-kitchen-set'  => ['Kitchen Set Modern', 21000000, 'Panjang 4 m', 'Multipleks, HPL', 60, 'Garis bersih dengan rak kayu terbuka.'],
    'sage-kitchen-set'    => ['Kitchen Set Sage', 19500000, 'Panjang 4 m', 'Multipleks, cat duco', 60, 'Kombinasi hijau sage dan kayu.'],
  ],
  'Kitchen Island' => [
    'wood-kitchen-island'   => ['Kitchen Island Kayu', 7500000, '200 x 100 x 90 cm', 'Jati, cat duco', 40, 'Daun kayu tebal di atas kabinet laci.'],
    'curved-kitchen-island' => ['Kitchen Island Lengkung', 9800000, '220 x 100 x 90 cm', 'Multipleks, motif travertine', 45, 'Ujung membulat dengan rak terbuka.'],
    'black-marble-island'   => ['Kitchen Island Marmer Hitam', 12500000, '240 x 110 x 90 cm', 'Multipleks, marmer', 45, 'Permukaan marmer gelap dengan ruang untuk bangku.'],
  ],
  'Bufet' => [
    'fluted-credenza'     => ['Bufet Beralur', 3400000, '180 x 45 x 75 cm', 'Mindi, daun motif batu', 25, 'Pintu geser beralur dengan sudut membulat.'],
    'sage-hutch-buffet'   => ['Bufet Hutch Sage', 5800000, '130 x 45 x 210 cm', 'Mahoni, cat duco', 35, 'Lemari pajang kaca di atas, laci di bawah.'],
    'wood-mesh-sideboard' => ['Bufet Rustic Kawat', 3700000, '170 x 45 x 90 cm', 'Jati', 28, 'Pintu berpanel kawat dan serat kayu kasar.'],
  ],
  'Rak Penyimpanan' => [
    'kitchen-trolley'      => ['Troli Rak Dapur', 1600000, '100 x 45 x 170 cm', 'Kayu mindi, rangka besi', 14, 'Rak beroda untuk alat masak dan microwave.'],
    'modular-kitchen-rack' => ['Rak Dapur Modular', 2400000, '180 x 40 x 200 cm', 'Kayu mahoni, rangka besi', 18, 'Ambalan terbuka yang muat banyak toples.'],
    'wall-kitchen-rack'    => ['Rak Dapur Dinding', 1200000, '150 x 30 x 140 cm', 'Mindi, kawat besi', 14, 'Rak gantung ringan agar meja dapur lega.'],
  ],
],
'Kamar Tidur' => [
  'Ranjang' => [
    'low-platform-bed'  => ['Ranjang Platform Rendah', 5200000, '160 x 200 cm', 'Jati', 35, 'Dipan rendah dengan sandaran lebar (tanpa kasur).'],
    'rattan-boho-bed'   => ['Ranjang Boho Rotan', 4300000, '160 x 200 cm', 'Jati, anyaman rotan', 35, 'Sandaran anyaman bernuansa hangat (tanpa kasur).'],
    'velvet-tufted-bed' => ['Ranjang Beludru Kancing', 5900000, '180 x 200 cm', 'Mahoni, beludru', 40, 'Sandaran tinggi biru tua (tanpa kasur).'],
  ],
  'Lemari Pakaian' => [
    'scandinavian-wardrobe' => ['Lemari Skandinavia Cermin', 4500000, '130 x 60 x 200 cm', 'Mindi', 35, 'Tiga pintu dengan cermin di tengah.'],
    'rattan-wardrobe'       => ['Lemari Rotan 3 Pintu', 5100000, '140 x 60 x 200 cm', 'Jati, anyaman rotan', 40, 'Pintu anyaman, cermin, dan laci bawah.'],
    'sliding-wardrobe'      => ['Lemari Pintu Geser', 6800000, '220 x 60 x 240 cm', 'Jati finishing walnut', 45, 'Pintu geser bergaya Jepang, hemat tempat.'],
  ],
  'Laci' => [
    'oak-drawer-chest'   => ['Laci Kabinet Oak 5 Susun', 2400000, '90 x 45 x 110 cm', 'Mindi finishing oak', 21, 'Lima laci dengan kaki miring.'],
    'rattan-dresser'     => ['Laci Rotan 4 Susun', 2300000, '80 x 45 x 105 cm', 'Jati, anyaman rotan', 21, 'Empat laci berpanel rotan.'],
    'wide-wood-dresser'  => ['Dresser Lebar 6 Laci', 3200000, '160 x 48 x 75 cm', 'Jati finishing walnut', 25, 'Enam laci tanpa gagang menonjol.'],
  ],
  'Nakas' => [
    'oak-bedside-table' => ['Nakas Oak', 750000, '50 x 40 x 55 cm', 'Mindi finishing oak', 10, 'Satu laci dan satu rak terbuka.'],
    'walnut-nightstand' => ['Nakas Walnut 2 Laci', 950000, '60 x 45 x 65 cm', 'Mahoni finishing walnut', 14, 'Dua laci dengan rak bawah.'],
    'low-nightstand'    => ['Nakas Rendah', 700000, '55 x 40 x 35 cm', 'Jati', 10, 'Cocok dipasangkan dengan ranjang rendah.'],
  ],
  'Meja Rias' => [
    'scandinavian-dressing-table' => ['Meja Rias Skandinavia', 1900000, '100 x 45 x 78 cm', 'Mindi', 18, 'Dua laci dan bangku. Tanyakan cermin terpisah.'],
    'rattan-vanity-desk'          => ['Meja Rias Rotan', 2100000, '100 x 45 x 78 cm', 'Jati, anyaman rotan', 21, 'Laci berpanel rotan. Cermin dan puff terpisah.'],
    'minimalist-vanity-desk'      => ['Meja Rias Minimalis', 2000000, '140 x 45 x 75 cm', 'Jati finishing walnut', 18, 'Meja ramping dengan bangku.'],
  ],
],
'Kamar Mandi & Laundry' => [
  'Kabinet Tahan Lembap' => [
    'natural-wood-vanity'     => ['Kabinet Wastafel Kayu', 3300000, '100 x 50 x 75 cm', 'Jati', 25, 'Jati dipilih karena tahan lembap. Wastafel terpisah.'],
    'classic-bathroom-vanity' => ['Kabinet Wastafel Klasik', 6400000, '120 x 55 x 85 cm', 'Jati, top marmer', 40, 'Banyak laci dengan top marmer.'],
    'rattan-storage-cabinet'  => ['Kabinet Rotan Serbaguna', 2200000, '100 x 40 x 90 cm', 'Jati, anyaman rotan', 21, 'Pintu rotan dan rak keranjang.'],
  ],
  'Bangku Penyimpanan' => [
    'rattan-trunk-bench'  => ['Bangku Peti Rotan', 1250000, '100 x 40 x 55 cm', 'Rotan, kaki besi', 14, 'Peti cucian yang juga bisa diduduki.'],
    'white-storage-bench' => ['Bangku Laci Putih', 1800000, '140 x 40 x 45 cm', 'Multipleks, cat duco', 18, 'Laci dorong untuk handuk.'],
    'built-in-bench'      => ['Bangku Tanam Kamar Mandi', 3800000, '220 x 45 x 45 cm', 'Jati, top motif batu', 35, 'Dibuat menyesuaikan ukuran ruangan.'],
  ],
  'Meja Lipat' => [
    'folding-wall-table'   => ['Meja Lipat Dinding', 450000, '80 x 45 cm', 'Kayu laminasi, siku besi', 7, 'Dilipat saat tidak dipakai.'],
    'folding-wall-vanity'  => ['Meja Rias Lipat Dinding', 1100000, '70 x 15 x 90 cm', 'Mindi', 14, 'Kotak gantung berrak dengan daun lipat.'],
    'walnut-folding-table' => ['Meja Lipat Walnut', 600000, '80 x 40 cm', 'Jati finishing walnut, siku besi', 10, 'Daun tebal dengan siku lipat hitam.'],
  ],
],
];

$unggulan = ['teak-accent-chair', 'walnut-tv-credenza', 'oak-dining-table', 'rattan-boho-bed'];
$produk = [];
foreach ($katalog as $ruang => $daftarKategori) {
    foreach ($daftarKategori as $kategori => $daftar) {
        foreach ($daftar as $id => [$nama, $harga, $ukuran, $bahan, $po, $deskripsi]) {
            $produk[$id] = ['ruang'=>$ruang, 'nama'=>$nama, 'kategori'=>$kategori, 'harga'=>$harga, 'ukuran'=>$ukuran,
                'kayu'=>$bahan, 'po'=>$po, 'unggulan'=>in_array($id, $unggulan, true), 'img'=>"produk/$id.jpg", 'deskripsi'=>$deskripsi];
        }
    }
}
return $produk;
