<?php
session_start();
include '../config/koneksi.php';
cek_akses('tpk');

if (isset($_POST['simpan'])) {
    $nama_ibu = mysqli_real_escape_string($conn, $_POST['nama_ibu']); 
    $metode_kb = $_POST['metode_kb']; 
    $kondisi_bayi = $_POST['kondisi_bayi']; 
    $kec = $_POST['kecamatan'];
    $kel = $_POST['kelurahan'];

    $sql = "INSERT INTO pasca_salin (nama_ibu, metode_kb, kondisi_bayi, kecamatan, kelurahan, status_verifikasi) 
            VALUES ('$nama_ibu', '$metode_kb', '$kondisi_bayi', '$kec', '$kel', 'Pending')"; 

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Data Pasca Salin Berhasil Disimpan!'); window.location='dashboard.php';</script>"; 
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Input Pasca Salin - SiCeting</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 0; display: flex; background: #f4f7f6; }
        .sidebar { width: 250px; background: #2c3e50; color: white; min-height: 100vh; padding: 20px; box-sizing: border-box; }
        .content { flex: 1; padding: 30px; }
        .form-box { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.05); max-width: 600px; }
        h1 { color: #2c3e50; margin-top: 0; }
        label { display: block; margin-bottom: 8px; font-weight: bold; }
        input, select, textarea { width: 100%; padding: 12px; margin-bottom: 20px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; font-family: inherit; }
        button { background: #27ae60; color: white; padding: 12px; border: none; border-radius: 5px; cursor: pointer; width: 100%; font-weight: bold; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>SiCeting</h2><hr>
        <?php include '../includes/sidebar.php'; ?>
    </div>
    <div class="content">
        <h1>Input Pasca Salin</h1>
        <div class="form-box">
            <form method="POST">
                <label>Nama Ibu</label>
                <input type="text" name="nama_ibu" placeholder="Nama Ibu" required> 
                <label>Metode KB Pasca Salin</label>
                <select name="metode_kb" required> 
                    <option value="">Pilih Metode KB Pasca Salin</option> 
                    <option value="IUD">IUD</option> 
                    <option value="Implan">Implan</option> 
                    <option value="Suntik">Suntik</option> 
                </select>
                <label>Kondisi Bayi</label>
                <textarea name="kondisi_bayi" placeholder="Keterangan Kondisi Bayi" rows="3"></textarea> 
                
                <label>Kecamatan</label>
                <select name="kecamatan" id="kecamatan" required>
                    <option value="">-- Pilih Kecamatan --</option>
                    <option value="Tegal Timur">Tegal Timur</option>
                    <option value="Tegal Barat">Tegal Barat</option>
                    <option value="Tegal Selatan">Tegal Selatan</option>
                    <option value="Margadana">Margadana</option>
                </select>

                <label>Kelurahan</label>
                <select name="kelurahan" id="kelurahan" required>
                    <option value="">-- Pilih Kecamatan Terlebih Dahulu --</option>
                </select>

                <button type="submit" name="simpan">Simpan Data Pasca Salin</button>
            </form>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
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
</body>
</html>