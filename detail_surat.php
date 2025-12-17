<?php
session_start();
include 'koneksi.php'; 

// --- PENGAMANAN & AUTENTIKASI ---
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'masyarakat') {
    header("Location: index.html"); 
    exit;
}

$id_user_aktif = $_SESSION['id'];

// 1. Ambil ID Surat dari URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    // Redirect jika ID surat tidak ada
    header("Location: dashboard.php"); 
    exit;
}

$id_surat = mysqli_real_escape_string($conn, $_GET['id']);

// 2. Query Detail Surat (JOIN untuk nama jenis, WHERE untuk memastikan milik user aktif)
$query_detail = mysqli_query($conn, "
    SELECT 
        s.*, 
        j.nama_jenis,
        u.nama_lengkap,
        u.nik AS nik_user,
        u.alamat
    FROM surat s
    JOIN jenis_surat j ON s.id_jenis = j.id_jenis
    JOIN users u ON s.id_user = u.id
    WHERE s.id_surat = '$id_surat' AND s.id_user = '$id_user_aktif'
") or die("Error Query Detail Surat: " . mysqli_error($conn));

if (mysqli_num_rows($query_detail) == 0) {
    // Jika surat tidak ditemukan atau bukan milik user ini (keamanan)
    echo "<script>alert('Surat tidak ditemukan atau Anda tidak memiliki akses ke surat ini.'); window.location='dashboard.php';</script>";
    exit;
}

$data = mysqli_fetch_assoc($query_detail);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Surat #<?= htmlspecialchars($data['id_surat']); ?> | e-Surat Desa</title>
    <link rel="stylesheet" href="css/style.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        /* CSS yang sudah dikoreksi untuk Navbar dan tampilan (diambil dari dashboard.php) */
        body { font-family: sans-serif; background-color: #020617; color: white; margin: 0; }
        .navbar { background-color: #1e293b; padding: 15px 40px; display: flex; justify-content: space-between; align-items: center; }
        .logo { font-weight: bold; font-size: 1.5em; }
        .navbar nav { display: flex; gap: 15px; }
        .navbar a { color: white; text-decoration: none; padding: 5px 10px; border-radius: 5px; transition: background 0.3s; }
        .navbar a:hover, .navbar a.active { background-color: #334155; }
        
        .main-content { padding: 40px; max-width: 900px; margin: 50px auto; background: #1e293b; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
        h2 { border-bottom: 2px solid #5b21b6; padding-bottom: 10px; margin-bottom: 30px; }

        /* Gaya Detail */
        .detail-box { background: #0f172a; padding: 25px; border-radius: 8px; margin-bottom: 20px; }
        .detail-box p { margin: 0 0 15px 0; border-bottom: 1px dashed #334155; padding-bottom: 10px; }
        .detail-box span { font-weight: 600; display: inline-block; width: 150px; color: #cbd5e1; }
        
        .status-header { text-align: center; padding: 15px; border-radius: 8px; margin-bottom: 20px; }
        
        /* Status Badges */
        .badge { padding: 8px 15px; border-radius: 20px; font-size: 1em; font-weight: 700; display: inline-block; text-transform: uppercase; }
        .badge-Pending { background-color: #ffc107; color: #333; }
        .badge-Diproses { background-color: #2196f3; color: white; }
        .badge-Selesai { background-color: #4caf50; color: white; }
        .badge-Ditolak { background-color: #f44336; color: white; }

        .btn-download { background: #4caf50; color: white; padding: 10px 15px; border-radius: 5px; text-decoration: none; display: inline-block; margin-top: 10px; transition: background 0.3s; }
        .btn-download:hover { background: #388e3c; }

        .btn-kembali { background: #64748b; color: white; padding: 10px 15px; border-radius: 5px; text-decoration: none; margin-top: 20px; display: inline-block; }
    </style>
</head>
<body>

<header class="navbar">
    <div class="logo">e-Surat Masyarakat</div>
    <nav>
        <a href="dashboard.php" class="active">Arsip Surat</a> <a href="buat-surat-masyarakat.php">Ajukan Surat</a>
        <a href="status_surat.php">Status Surat</a> 
        <a href="logout.php" style="color: #fca5a5;">Keluar <i class="fas fa-sign-out-alt"></i></a>
    </nav>
</header>

<div class="main-content">
    <h2><i class="fas fa-file-alt"></i> Detail Pengajuan Surat #<?= htmlspecialchars($data['id_surat']); ?></h2>

    <div class="status-header">
        <p style="margin: 0; color: #cbd5e1; font-size: 1.1em;">Status Pengajuan Saat Ini:</p>
        <div style="margin-top: 10px;">
             <span class="badge badge-<?= htmlspecialchars($data['status_surat']); ?>">
                <?= htmlspecialchars($data['status_surat']); ?>
            </span>
        </div>
    </div>

    <div class="detail-box">
        <h3>Informasi Surat</h3>
        <p><span>Jenis Surat:</span> <?= htmlspecialchars($data['nama_jenis']); ?></p>
        <p><span>Tanggal Ajuan:</span> <?= date('d M Y H:i', strtotime($data['tanggal_pengajuan'])); ?></p>
        <p><span>Keperluan:</span> <?= nl2br(htmlspecialchars($data['keperluan'])); ?></p>
    </div>

    <div class="detail-box">
        <h3>Data Pemohon</h3>
        <p><span>Nama Lengkap:</span> <?= htmlspecialchars($data['nama_lengkap']); ?></p>
        <p><span>NIK:</span> <?= htmlspecialchars($data['nik_user']); ?></p>
        <p style="border-bottom: none;"><span>Alamat:</span> <?= nl2br(htmlspecialchars($data['alamat'])); ?></p>
    </div>

    <div class="detail-box">
        <h3>Berkas Pendukung</h3>
        <?php if (!empty($data['berkas'])): ?>
            <p style="border-bottom: none;">
                Berkas telah diunggah: 
                <a href="uploads/<?= htmlspecialchars($data['berkas']); ?>" target="_blank" class="btn-download">
                    <i class="fas fa-download"></i> Unduh Berkas
                </a>
            </p>
            <p style="color: #94a3b8; font-size: 0.9em; margin-top: 10px;">
                *Pastikan folder 'uploads/' ada di root direktori Anda.
            </p>
        <?php else: ?>
            <p style="border-bottom: none; color: #94a3b8;"><i class="fas fa-times-circle"></i> Tidak ada berkas pendukung yang diunggah.</p>
        <?php endif; ?>
    </div>

    <a href="arsip_surat_masyarakat.php" class="btn-kembali"><i class="fas fa-arrow-left"></i> Kembali ke Arsip Surat</a>
</div>
</body>
</html>