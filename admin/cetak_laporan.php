<?php
session_start();
include '../config/koneksi.php';
cek_akses('admin'); // Proteksi hak akses Admin

// Mengambil data wilayah untuk filter sesuai Gambar 4.5
$kecamatan = mysqli_query($conn, "SELECT DISTINCT kecamatan FROM wilayah");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cetak Laporan PDF - SiCeting</title>
</head>
<body>
    <h2>Menu Cetak Laporan </h2>
    <form action="proses_cetak.php" method="POST" target="_blank">
        <label>Pilih Periode Laporan:</label><br>
        <select name="bulan" required>
            <option value="01">Januari</option>
            <option value="02">Februari</option>
            <option value="12">Desember</option>
        </select>
        
        <select name="tahun" required>
            <option value="2025">2025</option>
            <option value="2026">2026</option>
        </select>
        
        <br><br>
        <label>Filter Wilayah :</label><br>
        <select name="kecamatan">
            <option value="">Semua Kecamatan</option>
            <?php while($k = mysqli_fetch_assoc($kecamatan)): ?>
                <option value="<?= $k['kecamatan']; ?>"><?= $k['kecamatan']; ?></option>
            <?php endwhile; ?>
        </select>
        
        <br><br>
        <button type="submit" name="cetak">Klik Tombol Laporan (Cetak PDF)</button>
    </form>
</body>
</html>