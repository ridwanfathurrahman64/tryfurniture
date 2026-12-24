<?php
// Model estimasi harga custom (koefisien CONTOH, kalibrasi dengan data pengrajin).
// harga = harga_dasar * (volume / volume_dasar)^0.7 * faktor_kayu * faktor_finishing, rentang ±15%
return [
    'jenis' => [ // [panjang, lebar, tinggi (cm), harga dasar Jati natural]
        'Kursi'        => [60, 60, 90, 850000],
        'Meja'         => [120, 70, 75, 2000000],
        'Lemari'       => [120, 60, 200, 4200000],
        'Tempat Tidur' => [200, 160, 100, 5000000],
    ],
    'kayu'      => ['Jati'=>1.0, 'Trembesi'=>0.85, 'Mahoni'=>0.7, 'Mindi'=>0.6],
    'finishing' => ['Natural'=>1.0, 'Melamin'=>1.08, 'Duco (cat)'=>1.15, 'Ukir'=>1.35],
    'pangkat'   => 0.7,
    'rentang'   => 0.15,
];
