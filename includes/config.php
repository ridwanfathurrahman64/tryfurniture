<?php
// Pengaturan umum. Rahasia (URL Apps Script & token) ditaruh di config.local.php
// supaya TIDAK ikut ter-upload ke GitHub.
if (is_file(__DIR__ . '/config.local.php')) {
    require __DIR__ . '/config.local.php';
}
defined('APPS_SCRIPT_URL') || define('APPS_SCRIPT_URL', '');   // kosong = mode demo (simpan di folder data/)
defined('APPS_SCRIPT_TOKEN') || define('APPS_SCRIPT_TOKEN', '');

define('NAMA_TOKO', 'LiftherKriya');        // ganti dengan nama UMKM
define('NOMOR_WA', '');                  // format 62812xxxx, kosong = tombol WA disembunyikan
date_default_timezone_set('Asia/Jakarta');
