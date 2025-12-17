<?php
session_start();
if (!isset($_SESSION['login'])) {
  header("Location: login.html");
  exit;
}
if ($_SESSION['role'] !== 'admin') {
  header("Location: user_dashboard.php");
  exit;
}
include 'koneksi.php'; 

// Contoh query untuk mengambil data surat keluar (status 'Selesai'/'Disetujui')
// $query_surat_keluar = mysqli_query($conn, "SELECT * FROM pengajuan_surat WHERE status='Selesai' ORDER BY tanggal_selesai DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Surat Keluar | e-Surat Desa</title>
  <link rel="stylesheet" href="css/dashboard.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<div class="container">

  <aside class="sidebar">
    <h2>📨 e-Surat</h2>
    <nav>
      <a href="dashboard.php"><i class="fa-solid fa-house"></i> Dashboard</a>
      <a href="buat-surat.php"><i class="fa-solid fa-file-circle-plus"></i> Buat Surat</a>
      <a href="surat-masuk.php"><i class="fa-solid fa-inbox"></i> Surat Masuk</a>
      <a href="surat-keluar.php" class="active"><i class="fa-solid fa-paper-plane"></i> Surat Keluar</a>
      <a href="riwayat.php"><i class="fa-solid fa-clock-rotate-left"></i> Riwayat</a>
      <a href="logout.php" class="logout"><i class="fa-solid fa-right-from-bracket"></i> Keluar</a>          
    </nav>
  </aside>

  <main class="main">
    <header class="topbar">
      <h3>Arsip Surat Keluar (Telah Disetujui)</h3>
      <div class="user">
        <i class="fa-solid fa-user"></i> <?= $_SESSION['username']; ?>
      </div>
    </header>

    <section class="table-box">
      <h4>Daftar Surat Selesai</h4>
      
      <div class="row header">
        <span>Nomor Surat</span>
        <span>Jenis Surat</span>
        <span>Penerima</span>
        <span>Tanggal Keluar</span>
      </div>

      <?php /* while ($data = mysqli_fetch_assoc($query_surat_keluar)) : */ ?>
      <div class="row" onclick="window.location.href='surat-detail.php?id=3'">
        <span>SKD/12/XII/2025</span>
        <span>Surat Domisili</span>
        <span>Toni Permana</span>
        <span>10 Des 2025</span>
      </div>
      <?php /* endwhile; */ ?>
      
      <div class="row" onclick="window.location.href='surat-detail.php?id=4'">
        <span>SKU/11/XII/2025</span>
        <span>Surat Usaha</span>
        <span>Susi Wijaya</span>
        <span>09 Des 2025</span>
      </div>

    </section>

  </main>
</div>

</body>
</html>