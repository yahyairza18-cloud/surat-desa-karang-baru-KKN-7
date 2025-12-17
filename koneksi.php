<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "surat_desa"; 

// Membuat koneksi ke database
$conn = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$conn) {
    die("Koneksi Database Gagal: " . mysqli_connect_error() . ". Pastikan modul MySQL server Anda berjalan.");
}
?>