<?php
session_start();
include '../config/koneksi.php';
cek_akses('admin'); // Proteksi hak akses Admin

// Mengambil data wilayah untuk filter sesuai Gambar 4.5
$kecamatan = mysqli_query($conn, "SELECT DISTINCT kecamatan FROM wilayah"); 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan PDF - SiCeting</title>
    <style>
        /* Desain standar konsisten dengan Dashboard dan Unduh Data */
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; display: flex; background: #f4f7f6; }
        .sidebar { width: 250px; background: #2c3e50; color: white; min-height: 100vh; padding: 20px; }
        .content { flex: 1; padding: 30px; }
        
        /* Desain Form Box */
        .filter-box { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.05); max-width: 600px; }
        h1 { color: #2c3e50; margin-top: 0; }
        h3 { color: #7f8c8d; margin-bottom: 20px; border-bottom: 2px solid #f4f7f6; padding-bottom: 10px; }
        
        label { display: block; margin-bottom: 8px; font-weight: bold; color: #34495e; }
        select { width: 100%; padding: 12px; margin-bottom: 20px; border: 1px solid #ddd; border-radius: 5px; font-size: 16px; background-color: #fff; }
        
        .flex-row { display: flex; gap: 15px; }
        .flex-row select { flex: 1; }
        
        button { background: #e74c3c; color: white; padding: 12px 25px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; font-weight: bold; width: 100%; transition: background 0.3s; }
        button:hover { background: #c0392b; }
        
        .info-text { font-size: 14px; color: #7f8c8d; margin-top: 15px; text-align: center; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>SiCeting</h2>
    <hr>
    <?php include '../includes/sidebar.php'; ?>
</div>

<div class="content">
    <h1>Menu Cetak Laporan</h1> 
    
    <div class="filter-box">
        <h3>🖨️ Pengaturan Cetak PDF</h3>
        
        <form action="proses_cetak.php" method="POST" target="_blank"> 
            <label>Pilih Periode Laporan:</label> 
            <div class="flex-row">
                <select name="bulan" required>
                    <option value="01">Januari</option>
                    <option value="02">Februari</option>
                    <option value="03">Maret</option>
                    <option value="04">April</option>
                    <option value="05">Mei</option>
                    <option value="06">Juni</option>
                    <option value="07">Juli</option>
                    <option value="08">Agustus</option>
                    <option value="09">September</option>
                    <option value="10">Oktober</option>
                    <option value="11">November</option>
                    <option value="12">Desember</option>
                </select> 
                
                <select name="tahun" required>
                    <option value="2025">2025</option>
                    <option value="2026">2026</option>
                </select> 
            </div>
            
            <label>Filter Wilayah :</label> 
            <select name="kecamatan">
                <option value="">Semua Kecamatan</option>
                <?php while($k = mysqli_fetch_assoc($kecamatan)): ?>
                    <option value="<?= $k['kecamatan']; ?>"><?= $k['kecamatan']; ?></option>
                <?php endwhile; ?>
            </select> 
            
            <button type="submit" name="cetak">
                🚀 Klik Tombol Laporan (Cetak PDF)
            </button>
        </form>
        
        <p class="info-text">Laporan akan dibuka di tab baru dalam format PDF yang siap cetak.</p>
    </div>
</div>

</body>
</html>