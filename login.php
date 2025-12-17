<?php
session_start();
include 'koneksi.php';

// Inisialisasi variabel
$username = '';
$password = '';
$redirect_failure = 'index.html';
$expected_role = '';

// --- LOGIKA PEMISAHAN LOGIN ---

// A. Jika tombol Masyarakat (dari index.html) yang ditekan
if (isset($_POST['submit_masyarakat'])) {
  $username = $_POST['username_masyarakat']; // Mengambil NIK/Username yang baru didaftarkan
  $password = md5($_POST['password_masyarakat']);
  $expected_role = 'masyarakat';
  // ...
}
// B. Jika tombol Admin (dari login.html) yang ditekan
else if (isset($_POST['submit_admin'])) {
    $username = $_POST['username_admin'];
    $password = md5($_POST['password_admin']);
    $expected_role = 'admin';
    $redirect_failure = 'login.html'; // Kembali ke halaman login admin jika gagal
} else {
    // Jika tidak ada tombol yang dikenali (akses langsung atau error)
    header("Location: index.html");
    exit;
}

// --- QUERY DATABASE ---

// Query untuk mencari user berdasarkan username/nik dan password
$query = mysqli_query($conn,
  "SELECT * FROM users WHERE username='$username' AND password='$password'"
);

$data = mysqli_fetch_assoc($query);

// --- HASIL LOGIN ---
if ($data) {
    // Cek apakah role yang ditemukan sesuai dengan role yang diharapkan
    if ($data['role'] === $expected_role) {
        
        $_SESSION['login'] = true;
        $_SESSION['id'] = $data['id']; // PENTING: ID USER
        $_SESSION['username'] = $data['username'];
        $_SESSION['role'] = $data['role'];

        // KOREKSI JALUR REDIRECT FINAL DENGAN ASUMSI STRUKTUR ANDA
        if ($data['role'] === 'admin') {
            // Admin diarahkan ke subfolder admin/
            header("Location: admin/admin_dashboard.php"); 
        } else {
            // Masyarakat diarahkan ke file di root (asumsi buat-surat-masyarakat.php adalah dashboard user)
            header("Location: buat-surat-masyarakat.php"); 
        }
        exit;
    } else {
        // ... (sisanya tidak perlu diubah) ...
// ...
        // ... (Kode untuk menangani jika role salah) ...
        // Jika login berhasil, tapi role salah (misal: Admin login via form Masyarakat)
        $msg = ($expected_role === 'masyarakat') 
               ? 'Username hanya untuk Admin. Silakan gunakan tombol Admin Desa.' 
               : 'Username hanya untuk Masyarakat. Silakan gunakan tombol Masuk di Beranda.';
        
        echo "<script>
            alert('$msg');
            window.location='$redirect_failure';
        </script>";
        exit;
    }

} else {
    // Login gagal (username/password salah)
    echo "<script>
        alert('Username atau password salah.');
        window.location='$redirect_failure';
    </script>";
    exit;
}
?>