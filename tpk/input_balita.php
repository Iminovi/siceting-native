<?php
session_start();
include '../config/koneksi.php';
cek_akses('tpk');

if (isset($_POST['simpan'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $tgl  = $_POST['tgl_lahir'];
    $tinggi = $_POST['tinggi_badan'];
    $kec  = $_POST['kecamatan'];
    $kel  = $_POST['kelurahan'];

    $sql = "INSERT INTO balita (nama_balita, tgl_lahir, tinggi_badan, kecamatan, kelurahan, status_verifikasi) 
            VALUES ('$nama', '$tgl', '$tinggi', '$kec', '$kel', 'Pending')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Data Berhasil Disimpan!'); window.location='dashboard.php';</script>";
    }
}
?>

<form method="POST">
    <input type="text" name="nama" placeholder="Nama Balita" required>
    <input type="date" name="tgl_lahir" required>
    <input type="number" name="tinggi_badan" placeholder="Tinggi (cm)" required>
    
    <select name="kecamatan" id="kecamatan" required>
        <option value="">-- Pilih Kecamatan --</option>
        <option value="Tegal Timur">Tegal Timur</option>
        <option value="Tegal Barat">Tegal Barat</option>
        <option value="Tegal Selatan">Tegal Selatan</option>
        <option value="Margadana">Margadana</option>
    </select>

    <select name="kelurahan" id="kelurahan" required>
        <option value="">-- Pilih Kecamatan Terlebih Dahulu --</option>
    </select>

    <button type="submit" name="simpan">Simpan Data Balita</button>
</form>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){
    $('#kecamatan').change(function(){
        var kec = $(this).val();
        $.ajax({
            type: 'POST',
            url: '../admin/get_kelurahan.php',
            data: {kecamatan: kec},
            success: function(response){
                $('#kelurahan').html(response);
            }
        });
    });
});
</script>