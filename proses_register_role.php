<?php
session_start();
// Asumsi koneksi.php berada di folder yang sama
include 'koneksi.php'; 

// Pastikan data dikirim melalui metode POST
if (!isset($_POST['register'])) {
    header("Location: register_role.html");
    exit;
}

// Ambil dan sanitasi data
$nik = mysqli_real_escape_string($conn, $_POST['nik']);
$nama_lengkap = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = $_POST['password'];
$role = mysqli_real_escape_string($conn, $_POST['role']); // Ambil role yang dipilih

// Hash password menggunakan MD5 atau fungsi hash yang Anda gunakan
// Kunci utama: Gunakan fungsi hash yang sama dengan yang Anda gunakan untuk login masyarakat!
$hashed_password = md5($password); 

// 1. Cek duplikasi NIK atau Username
$check_query = mysqli_query($conn, 
    "SELECT * FROM users WHERE nik='$nik' OR username='$username'"
);

if (mysqli_num_rows($check_query) > 0) {
    echo "<script>
        alert('NIK atau Username sudah terdaftar. Silakan gunakan yang lain.');
        window.location='register_role.html';
    </script>";
    exit;
}

// 2. Masukkan data ke tabel 'users'
$insert_query = "INSERT INTO users (nik, nama_lengkap, username, password, role) 
                 VALUES ('$nik', '$nama_lengkap', '$username', '$hashed_password', '$role')";

if (mysqli_query($conn, $insert_query)) {
    // Pendaftaran berhasil
    echo "<script>
        alert('Pendaftaran berhasil! Role: $role. Silakan login.');
        window.location='index.html'; 
    </script>";
    exit;
} 
else {
    // Pendaftaran gagal karena alasan lain
    echo "<script>
        alert('Pendaftaran gagal. Error: " . mysqli_error($conn) . "');
        window.location='register_role.html';
    </script>";
    exit;
}
?>