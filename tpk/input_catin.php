<?php
session_start();
include '../config/koneksi.php';
cek_akses('tpk'); // Proteksi agar hanya TPK yang bisa akses

// Logika Simpan Data Catin (Gambar 4.9)
if (isset($_POST['simpan'])) {
    $nama_pria   = mysqli_real_escape_string($conn, $_POST['nama_pria']);
    $nama_wanita = mysqli_real_escape_string($conn, $_POST['nama_wanita']);
    $tgl_periksa = $_POST['tgl_periksa'];
    $hasil_lab   = $_POST['hasil_lab']; // Misal: Hb, Lingkar Lengan, dll.

    // Status otomatis 'Pending' untuk diverifikasi PLKB (Gambar 4.23)
    $sql = "INSERT INTO catin (nama_pria, nama_wanita, tgl_periksa, hasil_lab, status_verifikasi) 
            VALUES ('$nama_pria', '$nama_wanita', '$tgl_periksa', '$hasil_lab', 'Pending')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Data Catin Berhasil Disimpan!'); window.location='dashboard.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Input Data Catin - SiCeting</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 0; display: flex; background: #f4f7f6; }
        .sidebar { width: 250px; background: #2c3e50; color: white; min-height: 100vh; padding: 20px; box-sizing: border-box; }
        .content { flex: 1; padding: 30px; }
        .form-box { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.05); max-width: 600px; }
        h1 { color: #2c3e50; margin-top: 0; }
        label { display: block; margin-bottom: 8px; font-weight: bold; }
        input, select, textarea { width: 100%; padding: 12px; margin-bottom: 20px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; font-family: inherit; }
        button { background: #27ae60; color: white; padding: 12px; border: none; border-radius: 5px; cursor: pointer; width: 100%; font-weight: bold; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>SiCeting</h2>
    <hr>
    <?php include '../includes/sidebar.php'; ?>
</div>

<div class="content">
    <h2>Tambah Data Calon Pengantin (Catin)</h2>
    <p>Gunakan form ini untuk pendaftaran awal pemeriksaan stunting pra-nikah.</p>

    <div class="form-box">
        <form method="POST">
            <label>Nama Calon Pengantin Pria</label>
            <input type="text" name="nama_pria" required>

            <label>Nama Calon Pengantin Wanita</label>
            <input type="text" name="nama_wanita" required>

            <label>Tanggal Pemeriksaan</label>
            <input type="date" name="tgl_periksa" required>

            <label>Catatan Hasil Lab / Kesehatan</label>
            <textarea name="hasil_lab" rows="3" placeholder="Contoh: Hb 12.5, LILA 24cm"></textarea>

            <button type="submit" name="simpan">Simpan Data Catin</button>
        </form>
    </div>
</div>

</body>
</html>