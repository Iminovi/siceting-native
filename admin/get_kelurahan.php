<?php
include '../config/koneksi.php';

if (isset($_POST['kecamatan'])) {
    $kec = $_POST['kecamatan'];
    $query = mysqli_query($conn, "SELECT kelurahan FROM wilayah WHERE kecamatan = '$kec' ORDER BY kelurahan ASC");
    
    echo '<option value="">-- Pilih Kelurahan --</option>';
    while ($row = mysqli_fetch_assoc($query)) {
        echo '<option value="'.$row['kelurahan'].'">'.$row['kelurahan'].'</option>';
    }
}
?>