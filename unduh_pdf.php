<?php
session_start();
include 'koneksi.php';

// 1. Cek Login
if (!isset($_SESSION['id'])) { 
    die("Akses ditolak. Silakan login terlebih dahulu."); 
}

$id_surat = mysqli_real_escape_string($conn, $_GET['id']);
$id_user = $_SESSION['id'];

// 2. Query yang diperbaiki (Pastikan nama tabel 'masyarakat' benar, jika salah ganti ke 'user')
// Kita hapus JOIN ke tabel user sementara untuk memastikan data surat muncul dulu
$sql = "SELECT s.*, j.nama_jenis 
        FROM surat s 
        JOIN jenis_surat j ON s.id_jenis = j.id_jenis 
        WHERE s.id_surat = '$id_surat' AND s.id_user = '$id_user'";

$query = mysqli_query($conn, $sql);

// 3. Cek apakah query gagal
if (!$query) {
    die("Kesalahan Query: " . mysqli_error($conn));
}

$data = mysqli_fetch_assoc($query);

// 4. Cek apakah data ditemukan
if (!$data) {
    die("Data surat tidak ditemukan atau Anda tidak memiliki akses ke surat ini.");
}

// 5. Tampilan HTML untuk PDF (Simple & Clean)
?>
<!DOCTYPE html>
<html>
<head>
    <title>Cetak Surat #<?php echo $data['id_surat']; ?></title>
    <style>
        body { font-family: Arial, sans-serif; color: #000; background: #fff; padding: 20px; }
        .kop-surat { text-align: center; border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 20px; }
        .isi-surat { line-height: 1.8; margin-top: 30px; }
        table { width: 100%; margin-top: 20px; }
        .ttd { margin-top: 50px; float: right; text-align: center; width: 250px; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>

<div class="no-print" style="background: #ffecb3; padding: 10px; margin-bottom: 20px; border-radius: 5px; text-align: center;">
    <button onclick="window.print()" style="padding: 10px 20px; cursor: pointer; background: #5b21b6; color: white; border: none; border-radius: 5px;">
        <i class="fas fa-print"></i> Klik untuk Simpan sebagai PDF / Cetak
    </button>
</div>

<div class="kop-surat">
    <h2 style="margin: 0;">PEMERINTAH KABUPATEN LOMBOK TIMUR</h2>
    <h1 style="margin: 0;">KANTOR KEPALA DESA KARANG BARU</h1>
    <p style="margin: 5px 0;">Jl. Segara anak,Karang Baru, Kec. Wanasaba, Kabupaten Lombok Timur, Nusa Tenggara Bar. 83653</p>
</div>

<div style="text-align: center;">
    <h3 style="text-decoration: underline; margin-bottom: 0;"><?php echo strtoupper($data['nama_jenis']); ?></h3>
    <p style="margin-top: 5px;">Nomor: <?php echo $data['id_surat']; ?>/DESA/<?php echo date('Y'); ?></p>
</div>

<div class="isi-surat">
    <p>Yang bertanda tangan di bawah ini Kepala Desa Karang Baru menerangkan bahwa:</p>
    
    <table style="margin-left: 40px;">
        <tr><td width="150">Nama</td><td>: <?php echo htmlspecialchars($data['nama_pemohon']); ?></td></tr>
        <tr><td>NIK</td><td>: <?php echo htmlspecialchars($data['nik']); ?></td></tr>
        <tr><td>Keperluan</td><td>: <?php echo htmlspecialchars($data['keperluan']); ?></td></tr>
        <tr><td>Keterangan</td><td>: <?php echo htmlspecialchars($data['data_tambahan']); ?></td></tr>
    </table>

    <p style="margin-top: 20px;">Demikian surat keterangan ini diberikan kepada yang bersangkutan untuk dipergunakan sebagaimana mestinya.</p>
</div>

<div class="ttd">
    <p>Desa Karang Baru, <?php echo date('d F Y'); ?></p>
    <p>Kepala Desa,</p>
    <br><br><br><br>
    <strong>( ..................................... )</strong>
</div>

<script>
    // Otomatis membuka jendela print saat halaman dimuat
    window.onload = function() { window.print(); }
</script>

</body>
</html>