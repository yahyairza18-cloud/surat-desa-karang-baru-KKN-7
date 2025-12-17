<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] === 'admin') {
  header("Location: index.html");
  exit;
}
include 'koneksi.php'; 

// Ambil ID user dari sesi (Asumsi: ID disimpan di sesi)
// $user_id = $_SESSION['user_id']; 

// Query untuk mengambil riwayat pengajuan surat user yang sedang login
// $query_status = mysqli_query($conn, "SELECT * FROM pengajuan_surat WHERE user_id='$user_id' ORDER BY tanggal_pengajuan DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Status Surat | e-Surat Desa</title>
  <link rel="stylesheet" href="css/style.css"> 
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<header class="navbar">
    <div class="logo">e-Surat Masyarakat</div>
    <nav>
        <a href="user_dashboard.php">Beranda</a>
        <a href="buat-surat-masyarakat.php">Ajukan Surat</a>
        <a href="status-surat-masyarakat.php" class="active">Status Surat</a>
        <a href="logout.php">Keluar</a>
    </nav>
</header>

<section class="hero" style="min-height: 80vh; padding-top: 150px;">
    <div class="auth-card" style="max-width: 900px; margin: 0 auto; background: #0f172a; border: 1px solid rgba(255,255,255,0.1);">
        <h3>Status Pengajuan Surat Anda</h3>

        <table style="width: 100%; border-collapse: collapse; margin-top: 20px; text-align: left;">
            <thead>
                <tr style="background: #1e293b;">
                    <th style="padding: 10px; border-bottom: 1px solid #374151;">ID Pengajuan</th>
                    <th style="padding: 10px; border-bottom: 1px solid #374151;">Jenis Surat</th>
                    <th style="padding: 10px; border-bottom: 1px solid #374151;">Tanggal</th>
                    <th style="padding: 10px; border-bottom: 1px solid #374151;">Status</th>
                    <th style="padding: 10px; border-bottom: 1px solid #374151;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php /* while ($data = mysqli_fetch_assoc($query_status)) : */ ?>
                <tr>
                    <td style="padding: 10px; border-bottom: 1px solid #1f2937;">#1001</td>
                    <td style="padding: 10px; border-bottom: 1px solid #1f2937;">Surat Keterangan Domisili</td>
                    <td style="padding: 10px; border-bottom: 1px solid #1f2937;">16 Des 2025</td>
                    <td style="padding: 10px; border-bottom: 1px solid #1f2937;"><span style="color: yellow;">Diproses</span></td>
                    <td style="padding: 10px; border-bottom: 1px solid #1f2937;"><a href="#" style="color: #6366f1; text-decoration: none;">Lihat Detail</a></td>
                </tr>
                <tr>
                    <td style="padding: 10px; border-bottom: 1px solid #1f2937;">#1000</td>
                    <td style="padding: 10px; border-bottom: 1px solid #1f2937;">Surat Keterangan Usaha</td>
                    <td style="padding: 10px; border-bottom: 1px solid #1f2937;">10 Des 2025</td>
                    <td style="padding: 10px; border-bottom: 1px solid #1f2937;"><span style="color: lightgreen;">Selesai</span></td>
                    <td style="padding: 10px; border-bottom: 1px solid #1f2937;"><a href="#" style="color: #6366f1; text-decoration: none;">Unduh Surat</a></td>
                </tr>
                <?php /* endwhile; */ ?>
            </tbody>
        </table>
        </div>
</section>

</body>
</html>