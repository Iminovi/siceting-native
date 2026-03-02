<?php
session_start();
include '../config/koneksi.php';
cek_akses('admin');

$kec = $_POST['kecamatan'];
$kel = $_POST['kelurahan'];

header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Laporan_Stunting_".$kec.".xls");

// Query Filter Dinamis
$sql = "SELECT * FROM balita WHERE status_verifikasi='Valid' AND kecamatan='$kec'";
if(!empty($kel)) {
    $sql .= " AND kelurahan='$kel'";
}
$query = mysqli_query($conn, $sql);


?>

<h2>LAPORAN DATA BALITA TERVERIFIKASI (SiCeting)</h2>
<table border="1">
    <thead>
        <tr style="background-color: #f2f2f2;">
            <th>No</th>
            <th>Nama Balita</th>
            <th>Tanggal Lahir</th>
            <th>Tinggi Badan (cm)</th>
            <th>Status Verifikasi</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        $no = 1;
        while($d = mysqli_fetch_assoc($query)){
        ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $d['nama_balita']; ?></td>
            <td><?php echo $d['tgl_lahir']; ?></td>
            <td><?php echo $d['tinggi_badan']; ?></td>
            <td><?php echo $d['status_verifikasi']; ?></td>
        </tr>
        <?php } ?>
    </tbody>
</table>

<br>
<p>Dicetak pada: <?php echo date('d-m-Y H:i:s'); ?></p>