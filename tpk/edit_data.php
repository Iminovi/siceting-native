<?php
session_start();
include '../config/koneksi.php';
cek_akses('tpk');

// Menentukan tabel dan ID yang akan diedit
$tabel = $_GET['tabel'];
$id    = $_GET['id'];
$pk    = ($tabel == 'catin') ? 'id_catin' : (($tabel == 'bumil') ? 'id_bumil' : (($tabel == 'pasca_salin') ? 'id_pasca' : 'id_balita'));

// Ambil data lama dari database (Gambar 4.13 - 4.16)
$query = mysqli_query($conn, "SELECT * FROM $tabel WHERE $pk = '$id'");
$d     = mysqli_fetch_assoc($query);

// Proses Update Data
if (isset($_POST['update'])) {
    $kec = $_POST['kecamatan'];
    $kel = $_POST['kelurahan'];
    
    // Status otomatis kembali 'Pending' agar diverifikasi ulang oleh PLKB (Gambar 4.23)
    if ($tabel == 'balita') {
        $nama = $_POST['nama'];
        $tinggi = $_POST['tinggi'];
        $sql = "UPDATE balita SET nama_balita='$nama', tinggi_badan='$tinggi', kecamatan='$kec', kelurahan='$kel', status_verifikasi='Pending' WHERE id_balita='$id'";
    } elseif ($tabel == 'catin') {
        $pria = $_POST['pria'];
        $wanita = $_POST['wanita'];
        $sql = "UPDATE catin SET nama_pria='$pria', nama_wanita='$wanita', kecamatan='$kec', kelurahan='$kel', status_verifikasi='Pending' WHERE id_catin='$id'";
    } elseif ($tabel == 'bumil') {
        $nama_ibu = $_POST['nama_ibu'];
        $sql = "UPDATE bumil SET nama_ibu='$nama_ibu', kecamatan='$kec', kelurahan='$kel', status_verifikasi='Pending' WHERE id_bumil='$id'";
    }

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Data Berhasil Diperbarui!'); window.location='dashboard.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data - SiCeting</title>
    <style>
        body { font-family: sans-serif; background: #f4f7f6; padding: 40px; }
        .form-container { background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); max-width: 500px; margin: auto; }
        input, select { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        button { background: #3498db; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; width: 100%; }
    </style>
</head>
<body>

<div class="form-container">
    <h3>Edit Data (Gambar 4.13 - 4.16)</h3>
    <form method="POST">
        <?php if($tabel == 'balita'): ?>
            <label>Nama Balita</label>
            <input type="text" name="nama" value="<?= $d['nama_balita']; ?>" required>
            <label>Tinggi Badan (cm)</label>
            <input type="number" name="tinggi" value="<?= $d['tinggi_badan']; ?>" required>
        <?php elseif($tabel == 'catin'): ?>
            <label>Nama Pria</label>
            <input type="text" name="pria" value="<?= $d['nama_pria']; ?>" required>
            <label>Nama Wanita</label>
            <input type="text" name="wanita" value="<?= $d['nama_wanita']; ?>" required>
        <?php endif; ?>

        <hr>
        <label>Kecamatan</label>
        <select name="kecamatan" id="kecamatan" required>
            <option value="">-- Pilih Kecamatan --</option>
            <?php
            $list_kec = ['Tegal Timur', 'Tegal Barat', 'Tegal Selatan', 'Margadana'];
            foreach($list_kec as $lk):
                $sel = ($d['kecamatan'] == $lk) ? 'selected' : '';
                echo "<option value='$lk' $sel>$lk</option>";
            endforeach;
            ?>
        </select>

        <label>Kelurahan</label>
        <select name="kelurahan" id="kelurahan" required>
            <option value="<?= $d['kelurahan']; ?>"><?= $d['kelurahan']; ?></option>
        </select>
        
        <button type="submit" name="update">Simpan Perubahan</button>
        <p style="text-align: center;"><a href="dashboard.php">Batal</a></p>
    </form>
</div>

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

</body>
</html>