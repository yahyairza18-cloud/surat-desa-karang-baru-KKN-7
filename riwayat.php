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

// Contoh query untuk mengambil semua riwayat
// $query_riwayat = mysqli_query($conn, "SELECT * FROM pengajuan_surat ORDER BY tanggal_pengajuan DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Riwayat Surat | e-Surat Desa</title>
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
      <a href="surat-keluar.php"><i class="fa-solid fa-paper-plane"></i> Surat Keluar</a>
      <a href="riwayat.php" class="active"><i class="fa-solid fa-clock-rotate-left"></i> Riwayat</a>
      <a href="logout.php" class="logout"><i class="fa-solid fa-right-from-bracket"></i> Keluar</a>          
    </nav>
  </aside>

  <main class="main">
    <header class="topbar">
      <h3>Seluruh Riwayat Pengajuan Surat</h3>
      <div class="user">
        <i class="fa-solid fa-user"></i> <?= $_SESSION['username']; ?>
      </div>
    </header>

    <section class="table-box">
      <h4>Riwayat Global</h4>
      
      <div class="row header">
        <span>Jenis Surat</span>
        <span>Diajukan Oleh</span>
        <span>Tanggal Pengajuan</span>
        <span>Status</span>
      </div>

      <?php /* while ($data = mysqli_fetch_assoc($query_riwayat)) : */ ?>
      <div class="row">
        <span>Surat Domisili</span>
        <span>Budi Santoso</span>
        <span>16 Des 2025</span>
        <span class="done">Selesai</span>
      </div>
      <?php /* endwhile; */ ?>
      
      <div class="row">
        <span>Surat Usaha</span>
        <span>Dewi Lestari</span>
        <span>15 Des 2025</span>
        <span class="progress">Diproses</span>
      </div>
      <div class="row">
        <span>Surat Pengantar</span>
        <span>Andi Prasetyo</span>
        <span>14 Des 2025</span>
        <span class="error">Ditolak</span>
      </div>

    </section>

  </main>
</div>

</body>
</html>