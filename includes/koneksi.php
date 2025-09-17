<?php
// Konfigurasi Database
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'tokoonline';

// Membuat koneksi ke database
$koneksi = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$koneksi) {
    die("Koneksi Gagal: " . mysqli_connect_error());
}

// Mengatur zona waktu jika diperlukan
// date_default_timezone_set('Asia/Jakarta');
?>