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
        body { font-family: sans-serif; background: #f4f7f6; display: flex; }
        .sidebar { width: 250px; background: #2c3e50; color: white; min-height: 100vh; padding: 20px; }
        .main { flex: 1; padding: 40px; }
        .form-box { background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); max-width: 600px; }
        input, select, textarea { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 4px; }
        button { background: #27ae60; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #219150; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>SiCeting</h2>
    <hr>
    <?php include '../includes/sidebar.php'; ?>
</div>

<div class="main">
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