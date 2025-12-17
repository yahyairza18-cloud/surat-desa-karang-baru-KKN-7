<?php
session_start();
include 'koneksi.php'; 

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'masyarakat') {
    header("Location: index.html"); 
    exit;
}

$id_user_masyarakat = $_SESSION['id'];

// --- QUERY: Mengambil semua data yang dibutuhkan termasuk berkas upload dan berkas selesai ---
$query_riwayat = mysqli_query($conn, "
    SELECT 
        s.id_surat, 
        s.tanggal_pengajuan, 
        s.status_surat, 
        s.keperluan,
        s.nama_pemohon,
        s.berkas,           /* Foto bukti dari masyarakat */
        s.berkas_selesai,   /* File surat jadi dari admin */
        j.nama_jenis
    FROM surat s
    JOIN jenis_surat j ON s.id_jenis = j.id_jenis
    WHERE s.id_user = '$id_user_masyarakat'
    ORDER BY s.tanggal_pengajuan DESC
") or die("Error Query Riwayat Surat: " . mysqli_error($conn));
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Status Surat | e-Surat Masyarakat</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap');
    body { font-family: 'Poppins', sans-serif; background-color: #020617; color: white; margin: 0; }
    .navbar { background-color: #1e293b; padding: 15px 40px; display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; z-index: 1000; }
    .logo { font-weight: bold; font-size: 1.5em; }
    .navbar nav { display: flex; gap: 15px; }
    .navbar a { color: white; text-decoration: none; padding: 5px 10px; border-radius: 5px; transition: background 0.3s; }
    .navbar a:hover, .navbar a.active { background-color: #334155; }
    
    .main-content { padding: 40px; max-width: 1150px; margin: 50px auto; background: #1e293b; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
    h2 { border-bottom: 2px solid #5b21b6; padding-bottom: 10px; margin-bottom: 30px; }
    
    table { width: 100%; border-collapse: separate; border-spacing: 0 10px; }
    th { background-color: #334155; color: #94a3b8; padding: 15px; text-align: left; font-size: 0.9em; text-transform: uppercase; }
    td { background-color: #0f172a; padding: 15px; border-bottom: 1px solid #475569; vertical-align: middle; }
    
    .status-badge { padding: 6px 15px; border-radius: 20px; font-size: 0.8em; font-weight: 700; display: inline-block; text-transform: uppercase; }
    .status-Pending { background-color: #78350f; color: #facc15; }
    .status-Diproses { background-color: #0c4a6e; color: #38bdf8; }
    .status-Selesai { background-color: #166534; color: #4ade80; }
    .status-Ditolak { background-color: #7f1d1d; color: #f87171; }

    .btn-action { padding: 8px 12px; border-radius: 6px; text-decoration: none; font-size: 0.85em; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; transition: 0.3s; }
    .btn-detail { background-color: #5b21b6; color: white; }
    .btn-pdf { background-color: #ef4444; color: white; } /* Merah untuk PDF */
    .btn-download { background-color: #10b981; color: white; } /* Hijau untuk File Admin */
    
    .btn-action:hover { transform: translateY(-2px); filter: brightness(1.2); }
    
    .img-preview { width: 45px; height: 45px; object-fit: cover; border-radius: 6px; border: 1px solid #475569; cursor: pointer; }
  </style>
</head>
<body>

<header class="navbar">
    <div class="logo">e-Surat Masyarakat</div>
    <nav>
        <a href="arsip_surat_masyarakat.php">Arsip Surat</a> 
        <a href="buat-surat-masyarakat.php">Ajukan Surat</a>
        <a href="status_surat.php" class="active">Status Surat</a> 
        <a href="logout.php" style="color: #fca5a5;">Keluar <i class="fas fa-sign-out-alt"></i></a>
    </nav>
</header>

<div class="main-content">
    <h2><i class="fas fa-history"></i> Status Pengajuan Surat</h2>

    <?php if (mysqli_num_rows($query_riwayat) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Data Pemohon</th>
                    <th>Jenis Surat</th>
                    <th>Bukti Foto</th>
                    <th>Tgl Pengajuan</th>
                    <th>Status</th>
                    <th>Aksi & Unduh</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($query_riwayat)): ?>
                <tr>
                    <td>
                        <strong style="color: #fff;"><?php echo htmlspecialchars($row['nama_pemohon'] ?? 'N/A'); ?></strong><br>
                        <small style="color: #64748b;">ID: #<?php echo $row['id_surat']; ?></small>
                    </td>
                    <td><?php echo htmlspecialchars($row['nama_jenis']); ?></td>
                    <td>
                        <?php if (!empty($row['berkas'])): ?>
                            <a href="uploads/<?php echo $row['berkas']; ?>" target="_blank">
                                <img src="uploads/<?php echo $row['berkas']; ?>" class="img-preview" title="Lihat Foto Bukti">
                            </a>
                        <?php else: ?>
                            <span style="color: #475569; font-size: 0.8em;">Tidak ada foto</span>
                        <?php endif; ?>
                    </td>
                    <td><small><?php echo date('d/m/Y', strtotime($row['tanggal_pengajuan'])); ?></small></td>
                    <td>
                        <span class="status-badge status-<?php echo htmlspecialchars($row['status_surat']); ?>">
                            <?php echo htmlspecialchars($row['status_surat']); ?>
                        </span>
                    </td>
                    <td>
                        <div style="display: flex; gap: 8px;">
                            <a href="detail_surat.php?id=<?php echo $row['id_surat']; ?>" class="btn-action btn-detail" title="Detail">
                                <i class="fas fa-search"></i>
                            </a>

                            <?php if ($row['status_surat'] == 'Selesai'): ?>
                                <a href="unduh_pdf.php?id=<?php echo $row['id_surat']; ?>" class="btn-action btn-pdf" target="_blank">
                                    <i class="fas fa-file-pdf"></i> PDF
                                </a>

                                <?php if (!empty($row['berkas_selesai'])): ?>
                                    <a href="uploads_selesai/<?php echo $row['berkas_selesai']; ?>" class="btn-action btn-download" target="_blank">
                                        <i class="fas fa-download"></i> Surat Jadi
                                    </a>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div style="padding: 30px; text-align: center; background: #0f172a; border-radius: 10px;">
            <i class="fas fa-folder-open" style="font-size: 3em; color: #334155; margin-bottom: 15px;"></i>
            <p style="color: #94a3b8;">Belum ada riwayat pengajuan surat.</p>
            <br>
            <a href="buat-surat-masyarakat.php" class="btn-action btn-detail" style="padding: 10px 25px;">Mulai Ajukan Surat</a>
        </div>
    <?php endif; ?>

</div>
</body>
</html>