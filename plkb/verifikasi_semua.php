<?php
session_start();
include '../config/koneksi.php';
cek_akses('plkb');

// Logika Proses Verifikasi (Gambar 4.23)
if (isset($_GET['id']) && isset($_GET['tabel']) && isset($_GET['status'])) {
    $id = $_GET['id'];
    $tabel = $_GET['tabel'];
    $status = $_GET['status'];
    $pk = ($tabel == 'catin') ? 'id_catin' : (($tabel == 'bumil') ? 'id_bumil' : (($tabel == 'pasca_salin') ? 'id_pasca' : 'id_balita'));

    $query = "UPDATE $tabel SET status_verifikasi='$status' WHERE $pk='$id'";
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Data Berhasil Diperbarui!'); window.location='verifikasi_semua.php';</script>";
    }
}

// Ambil semua data yang statusnya masih 'Pending'
$catin = mysqli_query($conn, "SELECT * FROM catin WHERE status_verifikasi='Pending'");
$bumil = mysqli_query($conn, "SELECT * FROM bumil WHERE status_verifikasi='Pending'");
$balita = mysqli_query($conn, "SELECT * FROM balita WHERE status_verifikasi='Pending'");
$pasca_salin = mysqli_query($conn, "SELECT * FROM pasca_salin WHERE status_verifikasi='Pending'"); // TAMBAHKAN INI
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Verifikasi Data - PLKB</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f7f6; display: flex; }
        .sidebar { width: 250px; background: #2c3e50; color: white; min-height: 100vh; padding: 20px; }
        .main { flex: 1; padding: 30px; }
        table { width: 100%; border-collapse: collapse; background: white; margin-bottom: 30px; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background: #34495e; color: white; }
        .btn { padding: 5px 10px; text-decoration: none; border-radius: 3px; font-size: 12px; }
        .btn-valid { background: #27ae60; color: white; }
        .btn-invalid { background: #e74c3c; color: white; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>SiCeting</h2>
    <hr>
    <?php include '../includes/sidebar.php'; ?>
</div>

<div class="main">
    <h2>Panel Verifikasi Data (PLKB)</h2>
    <p>Periksa dan validasi data lapangan dari TPK sebelum masuk ke laporan Admin.</p>

    <h3>1. Data Calon Pengantin</h3>
    <table>
        <tr><th>Nama Pria/Wanita</th><th>Tgl Periksa</th><th>Aksi</th></tr>
        <?php while($row = mysqli_fetch_assoc($catin)): ?>
        <tr>
            <td><?= $row['nama_pria'] . " & " . $row['nama_wanita']; ?></td>
            <td><?= $row['tgl_periksa']; ?></td>
            <td>
                <a href="?tabel=catin&id=<?= $row['id_catin']; ?>&status=Valid" class="btn btn-valid">Valid</a>
                <a href="?tabel=catin&id=<?= $row['id_catin']; ?>&status=Tidak Valid" class="btn btn-invalid">Tidak Valid</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <h3>2. Data Ibu Hamil</h3>
    <table>
        <tr><th>Nama Ibu</th><th>LILA (cm)</th><th>Aksi</th></tr>
        <?php while($row = mysqli_fetch_assoc($bumil)): ?>
        <tr>
            <td><?= $row['nama_ibu']; ?></td>
            <td><?= $row['lila']; ?></td>
            <td>
                <a href="?tabel=bumil&id=<?= $row['id_bumil']; ?>&status=Valid" class="btn btn-valid">Valid</a>
                <a href="?tabel=bumil&id=<?= $row['id_bumil']; ?>&status=Tidak Valid" class="btn btn-invalid">Tidak Valid</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <h3>3. Data Baduta/Balita</h3>
    <table>
        <tr><th>Nama Balita</th><th>Tinggi (cm)</th><th>Aksi</th></tr>
        <?php while($row = mysqli_fetch_assoc($balita)): ?>
        <tr>
            <td><?= $row['nama_balita']; ?></td>
            <td><?= $row['tinggi_badan']; ?></td>
            <td>
                <a href="?tabel=balita&id=<?= $row['id_balita']; ?>&status=Valid" class="btn btn-valid">Valid</a>
                <a href="?tabel=balita&id=<?= $row['id_balita']; ?>&status=Tidak Valid" class="btn btn-invalid">Tidak Valid</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
   <h3>4. Data Pasca Salin</h3>
<table>
    <tr><th>Nama Ibu</th><th>Metode KB</th><th>Aksi</th></tr>
    <?php while($row = mysqli_fetch_assoc($pasca_salin)): ?> <tr>
        <td><?= $row['nama_ibu']; ?></td>
        <td><?= $row['metode_kb']; ?></td> <td>
            <a href="?tabel=pasca_salin&id=<?= $row['id_pasca']; ?>&status=Valid" class="btn btn-valid">Valid</a>
            <a href="?tabel=pasca_salin&id=<?= $row['id_pasca']; ?>&status=Tidak Valid" class="btn btn-invalid">Tidak Valid</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
</div>

</body>
</html>