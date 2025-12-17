<?php
session_start();
include 'koneksi.php'; // Asumsi: koneksi.php berada di folder yang sama

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: register.html");
    exit;
}

$nik = mysqli_real_escape_string($conn, $_POST['nik']);
$nama_lengkap = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = $_POST['password'];

$hashed_password = md5($password);
$role = 'masyarakat'; 

// 1. Cek duplikasi NIK atau Username
$check_query = mysqli_query($conn, 
    "SELECT * FROM users WHERE nik='$nik' OR username='$username'"
);

if (!$check_query) {
    echo "<script>
        alert('FATAL SQL ERROR (Cek Duplikasi): " . mysqli_error($conn) . "');
        window.location='register.html';
    </script>";
    exit;
}

if (mysqli_num_rows($check_query) > 0) {
    echo "<script>
        alert('NIK atau Username sudah terdaftar. Silakan gunakan yang lain.');
        window.location='register.html';
    </script>";
    exit;
}

// 2. Insert data
$insert_query = "INSERT INTO users (nik, nama_lengkap, username, password, role) 
                 VALUES ('$nik', '$nama_lengkap', '$username', '$hashed_password', '$role')";

if (mysqli_query($conn, $insert_query)) {
    echo "<script>
        alert('Pendaftaran berhasil! Silakan login.');
        window.location='index.html'; 
    </script>";
    exit;
} 
else {
    echo "<script>
        alert('Pendaftaran gagal. Error: " . mysqli_error($conn) . "');
        window.location='register.html';
    </script>";
    exit;
}
?>