<?php
session_start();
include '../config/koneksi.php';
cek_akses('admin');
?>

<form method="POST" action="export_excel.php">
    <h3>Filter Wilayah Laporan</h3>
    
    <label>Kecamatan:</label>
    <select name="kecamatan" id="kecamatan" required>
        <option value="">-- Pilih Kecamatan --</option>
        <option value="Tegal Timur">Tegal Timur</option>
        <option value="Tegal Barat">Tegal Barat</option>
        <option value="Tegal Selatan">Tegal Selatan</option>
        <option value="Margadana">Margadana</option>
    </select>

    <label>Kelurahan:</label>
    <select name="kelurahan" id="kelurahan">
        <option value="">-- Pilih Kecamatan Terlebih Dahulu --</option>
    </select>

    <button type="submit">Unduh Laporan Excel (Gambar 4.6)</button>
</form>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){
    $('#kecamatan').change(function(){
        var kec = $(this).val();
        $.ajax({
            type: 'POST',
            url: 'get_kelurahan.php',
            data: {kecamatan: kec},
            success: function(response){
                $('#kelurahan').html(response);
            }
        });
    });
});
</script>