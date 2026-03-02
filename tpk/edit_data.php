<?php
session_start();
include '../config/koneksi.php';
cek_akses('tpk');

// Menentukan tabel dan ID yang akan diedit
$tabel = $_GET['tabel'];
$id    = $_GET['id'];
$pk    = ($tabel == 'catin') ? 'id_catin' : (($tabel == 'bumil') ? 'id_bumil' : 'id_balita');

// Ambil data lama dari database (Gambar 4.13 - 4.16)
$query = mysqli_query($conn, "SELECT * FROM $tabel WHERE $pk = '$id'");
$d     = mysqli_fetch_assoc($query);

// Proses Update Data
if (isset($_POST['update'])) {
    if ($tabel == 'balita') {
        $nama = $_POST['nama'];
        $tinggi = $_POST['tinggi'];
        $sql = "UPDATE balita SET nama_balita='$nama', tinggi_badan='$tinggi', status_verifikasi='Pending' WHERE id_balita='$id'";
    } elseif ($tabel == 'catin') {
        $pria = $_POST['pria'];
        $wanita = $_POST['wanita'];
        $sql = "UPDATE catin SET nama_pria='$pria', nama_wanita='$wanita', status_verifikasi='Pending' WHERE id_catin='$id'";
    }

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Data Berhasil Diperbarui!'); window.location='dashboard.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head><title>Edit Data - SiCeting</title></head>
<body>
    <h3>Edit Data (Gambar 4.13 - 4.16)</h3>
    <form method="POST">
        <?php if($tabel == 'balita'): ?>
            <label>Nama Balita</label>
            <input type="text" name="nama" value="<?= $d['nama_balita']; ?>" required><br>
            <label>Tinggi Badan</label>
            <input type="number" name="tinggi" value="<?= $d['tinggi_badan']; ?>" required><br>
        <?php elseif($tabel == 'catin'): ?>
            <label>Nama Pria</label>
            <input type="text" name="pria" value="<?= $d['nama_pria']; ?>" required><br>
            <label>Nama Wanita</label>
            <input type="text" name="wanita" value="<?= $d['nama_wanita']; ?>" required><br>
        <?php endif; ?>
        
        <button type="submit" name="update">Simpan Perubahan</button>
        <a href="dashboard.php">Batal</a>
    </form>
</body>
</html>