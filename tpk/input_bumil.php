<?php
session_start();
include '../config/koneksi.php';
cek_akses('tpk');

if (isset($_POST['simpan'])) {
    $nama_bumil  = mysqli_real_escape_string($conn, $_POST['nama_bumil']);
    $usia_kehamilan = $_POST['usia_kehamilan'];
    $lingkar_lengan = $_POST['lila'];
    $kec = $_POST['kecamatan'];
    $kel = $_POST['kelurahan'];
    
    $sql = "INSERT INTO bumil (nama_ibu, usia_kehamilan, lila, kecamatan, kelurahan, status_verifikasi) 
            VALUES ('$nama_bumil', '$usia_kehamilan', '$lingkar_lengan', '$kec', '$kel', 'Pending')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Data Ibu Hamil Berhasil Disimpan!'); window.location='dashboard.php';</script>";
    }
}
?>

<form method="POST">
    <h3>Tambah Data Ibu Hamil</h3>
    <input type="text" name="nama_bumil" placeholder="Nama Ibu Hamil" required><br>
    <input type="number" name="usia_kehamilan" placeholder="Usia Kehamilan (Minggu)" required><br>
    <input type="number" step="0.1" name="lila" placeholder="LILA (cm)" required><br>
    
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

    <button type="submit" name="simpan">Simpan Data</button>
</form>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
// (Gunakan script AJAX yang sama seperti di input_balita.php)
$('#kecamatan').change(function(){
    var kec = $(this).val();
    $.ajax({
        type: 'POST',
        url: '../admin/get_kelurahan.php',
        data: {kecamatan: kec},
        success: function(response){ $('#kelurahan').html(response); }
    });
});
</script>