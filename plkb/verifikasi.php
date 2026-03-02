<?php
session_start();
include '../config/koneksi.php';
cek_akses('plkb');

// Logika Validasi (Update Status)
if (isset($_GET['id']) && isset($_GET['aksi'])) {
    $id = $_GET['id'];
    $status = ($_GET['aksi'] == 'setuju') ? 'Valid' : 'Tidak Valid';
    mysqli_query($conn, "UPDATE balita SET status_verifikasi='$status' WHERE id_balita='$id'");
    header("location:verifikasi.php");
}

$data_pending = mysqli_query($conn, "SELECT * FROM balita WHERE status_verifikasi='Pending'");
?>
<h3>Daftar Verifikasi Data (PLKB)</h3>
<table border="1">
    <tr>
        <th>Nama</th><th>Tinggi</th><th>Aksi</th>
    </tr>
    <?php while($row = mysqli_fetch_assoc($data_pending)) : ?>
    <tr>
        <td><?= $row['nama_balita']; ?></td>
        <td><?= $row['tinggi_badan']; ?> cm</td>
        <td>
            <a href="?id=<?= $row['id_balita']; ?>&aksi=setuju">Valid</a> | 
            <a href="?id=<?= $row['id_balita']; ?>&aksi=tolak">Tidak Valid</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>