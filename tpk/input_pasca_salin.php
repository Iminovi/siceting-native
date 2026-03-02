<?php
session_start();
include '../config/koneksi.php';
cek_akses('tpk');

if (isset($_POST['simpan'])) {
    $nama_ibu = mysqli_real_escape_string($conn, $_POST['nama_ibu']);
    $metode_kb = $_POST['metode_kb'];
    $kondisi_bayi = $_POST['kondisi_bayi'];

    $sql = "INSERT INTO pasca_salin (nama_ibu, metode_kb, kondisi_bayi, status_verifikasi) 
            VALUES ('$nama_ibu', '$metode_kb', '$kondisi_bayi', 'Pending')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Data Pasca Salin Berhasil Disimpan!'); window.location='dashboard.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head><title>Input Pasca Salin - SiCeting</title></head>
<body>
    <h3>Tambah Data Pasca Salin (Gambar 4.11)</h3>
    <form method="POST">
        <input type="text" name="nama_ibu" placeholder="Nama Ibu" required><br>
        <select name="metode_kb">
            <option value="">Pilih Metode KB Pasca Salin</option>
            <option value="IUD">IUD</option>
            <option value="Implan">Implan</option>
            <option value="Suntik">Suntik</option>
        </select><br>
        <textarea name="kondisi_bayi" placeholder="Keterangan Kondisi Bayi"></textarea><br>
        <button type="submit" name="simpan">Simpan Data</button>
    </form>
</body>
</html>