<?php
// Konfigurasi database
$host     = "localhost";   // server database
$user     = "root";        // username default XAMPP
$pass     = "";            // password (kosong jika default XAMPP)
$db       = "koperasi_app"; // nama database

// Membuat koneksi
$conn = mysqli_connect($host, $user, $pass, $db);

// Mengecek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Jika berhasil
// echo "Koneksi berhasil"; // bisa diaktifkan untuk cek
?>
