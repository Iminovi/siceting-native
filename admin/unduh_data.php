<?php
session_start();
include '../config/koneksi.php';
cek_akses('admin'); // Memastikan hanya Admin yang bisa akses
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Unduh Data - SiCeting</title>
    <style>
        /* Menggunakan standar desain yang sama dengan dashboard */
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; display: flex; background: #f4f7f6; }
        .sidebar { width: 250px; background: #2c3e50; color: white; min-height: 100vh; padding: 20px; }
        .content { flex: 1; padding: 30px; }
        
        /* Desain Form Filter */
        .filter-box { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.05); max-width: 600px; }
        h1 { color: #2c3e50; margin-top: 0; }
        h3 { color: #7f8c8d; margin-bottom: 20px; border-bottom: 2px solid #f4f7f6; padding-bottom: 10px; }
        
        label { display: block; margin-bottom: 8px; font-weight: bold; color: #34495e; }
        select { width: 100%; padding: 12px; margin-bottom: 20px; border: 1px solid #ddd; border-radius: 5px; font-size: 16px; background-color: #fff; }
        
        button { background: #27ae60; color: white; padding: 12px 25px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; font-weight: bold; width: 100%; transition: background 0.3s; }
        button:hover { background: #219150; }
        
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
    <h1>Unduh Laporan Pelaporan</h1>
    
    <div class="filter-box">
        <h3><i class="fas fa-filter"></i> Filter Wilayah Laporan</h3>
        
        <form method="POST" action="export_excel.php">
            <label for="kecamatan">Kecamatan:</label>
            <select name="kecamatan" id="kecamatan" required>
                <option value="">-- Pilih Kecamatan --</option>
                <option value="Tegal Timur">Tegal Timur</option>
                <option value="Tegal Barat">Tegal Barat</option>
                <option value="Tegal Selatan">Tegal Selatan</option>
                <option value="Margadana">Margadana</option>
            </select> 

            <label for="kelurahan">Kelurahan:</label>
            <select name="kelurahan" id="kelurahan">
                <option value="">-- Pilih Kecamatan Terlebih Dahulu --</option>
            </select> 

            <button type="submit">
                <i class="fas fa-file-excel"></i> Unduh Laporan Excel (Gambar 4.6)
            </button> 
        </form>
        
        <p class="info-text">Data yang diunduh adalah data yang telah divalidasi oleh PLKB.</p>
    </div>
</div>

<!-- Menggunakan jQuery untuk AJAX Lokasi Dinamis -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){
    $('#kecamatan').change(function(){
        var kec = $(this).val();
        $.ajax({
            type: 'POST',
            url: 'get_kelurahan.php',
            data: {kecamatan: kec},
            success: function(response){
                $('#kelurahan').html(response);
            }
        });
    });
});
</script>

</body>
</html>