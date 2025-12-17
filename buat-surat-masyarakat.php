<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengajuan Surat | e-Surat Desa</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap');
        body { font-family: 'Poppins', sans-serif; background-color: #020617; color: white; margin: 0; }
        
        /* CSS Navbar yang hilang tadi */
        .navbar { background-color: #1e293b; padding: 15px 40px; display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; z-index: 1000; }
        .logo { font-weight: bold; font-size: 1.5em; }
        .navbar nav { display: flex; gap: 15px; }
        .navbar a { color: white; text-decoration: none; padding: 8px 15px; border-radius: 5px; transition: background 0.3s; font-size: 0.9em; }
        .navbar a:hover, .navbar a.active { background-color: #334155; }

        .main-content { padding: 40px; max-width: 800px; margin: 50px auto; background: #1e293b; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; color: #94a3b8; font-weight: 600; }
        input, select, textarea { width: 100%; padding: 12px; border-radius: 8px; border: 1px solid #475569; background: #0f172a; color: #fff; box-sizing: border-box; font-family: inherit; }
        input[type="file"] { padding: 8px; background: #1e293b; border: 2px dashed #475569; cursor: pointer; }
        .btn-submit { background-color: #5b21b6; color: white; padding: 14px; border: none; border-radius: 8px; cursor: pointer; width: 100%; font-weight: bold; font-size: 1.1em; transition: 0.3s; margin-top: 10px; }
        .btn-submit:hover { background-color: #7c3aed; }
        .khusus { background: #1a233a; padding: 20px; border-radius: 8px; border-left: 5px solid #5b21b6; margin-bottom: 20px; display: none; }
    </style>
</head>
<body>

<header class="navbar">
    <div class="logo">e-Surat Masyarakat</div>
    <nav>
        <a href="arsip_surat_masyarakat.php">Arsip Surat</a> 
        <a href="buat-surat-masyarakat.php" class="active">Ajukan Surat</a>
        <a href="status_surat.php">Status Surat</a> 
        <a href="logout.php" style="color: #fca5a5;">Keluar <i class="fas fa-sign-out-alt"></i></a>
    </nav>
</header>

<div class="main-content">
    <h2><i class="fas fa-file-signature"></i> Formulir Pengajuan Surat</h2>
    
    <form method="POST" action="" enctype="multipart/form-data">
        <div class="form-group">
            <label>Nama Pemohon (Sesuai KTP)</label>
            <input type="text" name="nama_pemohon" required placeholder="Nama Lengkap">
        </div>

        <div class="form-group">
            <label>NIK</label>
            <input type="text" name="nik" required placeholder="16 Digit Nomor Induk Kependudukan">
        </div>

        <div class="form-group">
            <label>Nomor HP / WhatsApp Aktif</label>
            <input type="text" name="no_hp_aktif" required placeholder="Contoh: 081234567xxx">
        </div>

        <div class="form-group">
            <label>Alamat Lengkap (Sesuai Keperluan)</label>
            <textarea name="alamat_tujuan" rows="2" required placeholder="Tuliskan alamat lengkap Anda saat ini"></textarea>
        </div>

        <div class="form-group">
            <label>Jenis Surat</label>
            <select name="jenis_surat" id="jenis_surat" required onchange="toggleFormKhusus()">
                <option value="">-- Pilih Jenis Surat --</option>
                <option value="domisili">Surat Keterangan Domisili</option>
                <option value="usaha">Surat Keterangan Usaha</option>
                <option value="sktm">Surat Keterangan Tidak Mampu (SKTM)</option>
            </select>
        </div>

        <div id="form_usaha" class="khusus">
            <h4 style="margin:0 0 15px 0;"><i class="fas fa-store"></i> Detail Usaha</h4>
            <div class="form-group">
                <label>Nama Usaha</label>
                <input type="text" name="nama_usaha" placeholder="Contoh: Warung Berkah">
            </div>
            <div class="form-group">
                <label>Bidang/Jenis Usaha</label>
                <input type="text" name="bidang_usaha" placeholder="Contoh: Kuliner / Sembako">
            </div>
        </div>

        <div id="form_sktm" class="khusus">
            <h4 style="margin:0 0 15px 0;"><i class="fas fa-users"></i> Detail Keluarga</h4>
            <div class="form-group">
                <label>Nama Orang Tua / Wali</label>
                <input type="text" name="nama_ortu" placeholder="Nama Bapak/Ibu">
            </div>
            <div class="form-group">
                <label>Pekerjaan Orang Tua</label>
                <input type="text" name="pekerjaan_ortu" placeholder="Contoh: Buruh Harian Lepas">
            </div>
        </div>

        <div class="form-group">
            <label>Alasan / Keperluan Surat</label>
            <textarea name="keperluan" rows="2" required placeholder="Contoh: Syarat daftar beasiswa / Melamar Pekerjaan"></textarea>
        </div>

        <div class="form-group">
            <label><i class="fas fa-image"></i> Upload Foto KTP / Berkas Pendukung (JPG/PNG)</label>
            <input type="file" name="foto_berkas" accept="image/*" required id="imgInp">
            <img id="preview" src="#" alt="Pratinjau Foto" style="display:none; width: 100%; margin-top: 15px; border-radius: 8px; border: 2px solid #5b21b6;"/>
        </div>

        <button type="submit" class="btn-submit"><i class="fas fa-paper-plane"></i> Kirim Pengajuan</button>
    </form>
</div>

<script>
function toggleFormKhusus() {
    const jenis = document.getElementById('jenis_surat').value;
    document.getElementById('form_usaha').style.display = (jenis === 'usaha') ? 'block' : 'none';
    document.getElementById('form_sktm').style.display = (jenis === 'sktm') ? 'block' : 'none';
}

imgInp.onchange = evt => {
    const [file] = imgInp.files
    if (file) {
        preview.src = URL.createObjectURL(file)
        preview.style.display = "block";
    }
}
</script>

</body>
</html>