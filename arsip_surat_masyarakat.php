<?php
session_start();
include 'koneksi.php'; // Pastikan jalur koneksi.php sudah benar

// --- PENGAMANAN & AUTENTIKASI ---
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'masyarakat') {
    header("Location: index.html"); 
    exit;
}

$id_user_aktif = $_SESSION['id'];
$username_aktif = $_SESSION['username'] ?? 'Masyarakat';

// QUERY UTAMA: Mengambil semua surat yang diajukan oleh user yang sedang login
// Menggunakan JOIN untuk menampilkan nama jenis surat yang lebih deskriptif
$query_arsip = mysqli_query($conn, "
    SELECT 
        s.id_surat, 
        s.tanggal_pengajuan, 
        s.keperluan, 
        s.status_surat,
        j.nama_jenis
    FROM surat s
    JOIN jenis_surat j ON s.id_jenis = j.id_jenis
    WHERE s.id_user = '$id_user_aktif'
    ORDER BY s.tanggal_pengajuan DESC
") or die("Error Query Arsip Surat: " . mysqli_error($conn));

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Arsip Riwayat Surat | e-Surat Desa</title>
    <link rel="stylesheet" href="css/style.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        /* Gaya Konsisten */
        body { font-family: sans-serif; background-color: #020617; color: white; margin: 0; }
        .navbar { background-color: #1e293b; padding: 15px 40px; display: flex; justify-content: space-between; align-items: center; }
        .logo { font-weight: bold; font-size: 1.5em; }
        
        .navbar nav {
            display: flex; 
            gap: 15px; 
        }
        
        .navbar a { 
            color: white; 
            text-decoration: none; 
            padding: 5px 10px; 
            border-radius: 5px; 
            transition: background 0.3s; 
        }
        .navbar a:hover, .navbar a.active { background-color: #334155; }
        
        .main-content { padding: 40px; max-width: 1200px; margin: 50px auto; background: #1e293b; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
        h2 { border-bottom: 2px solid #5b21b6; padding-bottom: 10px; margin-bottom: 30px; }
        
        /* Gaya Tabel */
        .data-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .data-table th, .data-table td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #475569; }
        .data-table th { background-color: #334155; color: #fff; font-weight: 600; }
        .data-table tr:hover td { background-color: #1e293b; }
        
        /* Status Badges */
        .badge { padding: 5px 10px; border-radius: 15px; font-size: 0.8em; font-weight: 600; display: inline-block; text-transform: uppercase; }
        .badge-Pending { background-color: #ffc107; color: #333; }
        .badge-Diproses { background-color: #2196f3; color: white; }
        .badge-Selesai { background-color: #4caf50; color: white; }
        .badge-Ditolak { background-color: #f44336; color: white; }
        
        .btn-detail { background: #5b21b6; color: white; padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 0.9em; transition: background 0.3s; }
        .btn-detail:hover { background: #6d28d9; }
        
        .user-info { color: #cbd5e1; font-weight: 500; }
    </style>
</head>
<body>

<header class="navbar">
    <div class="logo">e-Surat Masyarakat</div>
    <nav>
        <a href="buat-surat-masyarakat.php">Beranda</a> 
        <a href="arsip_surat_masyarakat.php" class="active">Arsip Surat</a>
        <a href="buat-surat-masyarakat.php">Ajukan Surat</a>
        <a href="logout.php" style="color: #fca5a5;">Keluar <i class="fas fa-sign-out-alt"></i></a>
    </nav>
</header>

<div class="main-content">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2><i class="fas fa-archive"></i> Arsip Riwayat Pengajuan Surat</h2>
        <span class="user-info"><i class="fas fa-user-circle"></i> User: <?= htmlspecialchars($username_aktif); ?></span>
    </div>

    <?php if (mysqli_num_rows($query_arsip) > 0): ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tanggal Pengajuan</th>
                    <th>Jenis Surat</th>
                    <th>Keperluan Singkat</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($query_arsip)): ?>
                <tr>
                    <td>#<?= htmlspecialchars($row['id_surat']); ?></td>
                    <td><?= date('d M Y H:i', strtotime($row['tanggal_pengajuan'])); ?></td>
                    <td><?= htmlspecialchars($row['nama_jenis']); ?></td>
                    <td><?= substr(htmlspecialchars($row['keperluan']), 0, 50) . '...'; ?></td>
                    <td>
                        <?php 
                        $status = htmlspecialchars($row['status_surat']);
                        echo "<span class='badge badge-$status'>$status</span>";
                        ?>
                    </td>
                    <td>
                        <a href="detail_surat.php?id=<?= $row['id_surat']; ?>" class="btn-detail">Lihat Detail</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div style="background: #0f172a; padding: 20px; border-radius: 8px; text-align: center; border: 1px dashed #5b21b6;">
            <p><i class="fas fa-info-circle"></i> Anda belum memiliki riwayat pengajuan surat.</p>
            <p>Silakan ajukan surat baru melalui menu "Ajukan Surat".</p>
        </div>
    <?php endif; ?>
</div>
</body>
</html>