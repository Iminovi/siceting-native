<?php
session_start();
include '../config/koneksi.php';
cek_akses('tpk');

if (isset($_POST['simpan'])) {
    $nik = $_POST['nik'];
    $nama_wanita = mysqli_real_escape_string($conn, $_POST['nama_wanita']);
    $kunjungan = $_POST['jml_kunjungan'];
    $kec = $_POST['kecamatan'];
    $kel = $_POST['kelurahan'];

    // Cek apakah NIK sudah ada untuk update kunjungan atau insert baru
    $cek = mysqli_query($conn, "SELECT * FROM catin WHERE nik='$nik'");
    if(mysqli_num_rows($cek) > 0) {
        $sql = "UPDATE catin SET jml_kunjungan = '$kunjungan', status_verifikasi='Pending' WHERE nik='$nik'";
    } else {
        $sql = "INSERT INTO catin (nik, nama_wanita, jml_kunjungan, kecamatan, kelurahan, status_verifikasi) 
                VALUES ('$nik', '$nama_wanita', '$kunjungan', '$kec', '$kel', 'Pending')";
    }

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Data Berhasil Disimpan!'); window.location='dashboard.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Input Catin - SiCeting</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 0; display: flex; background: #f4f7f6; }
        .sidebar { width: 250px; background: #2c3e50; color: white; min-height: 100vh; padding: 20px; }
        .content { flex: 1; padding: 30px; }
        .form-box { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.05); max-width: 600px; }
        label { display: block; margin-bottom: 8px; font-weight: bold; color: #34495e; }
        input, select { width: 100%; padding: 12px; margin-bottom: 20px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        button { background: #27ae60; color: white; padding: 12px; border: none; border-radius: 5px; width: 100%; cursor: pointer; font-weight: bold; }
        button:hover { background: #219150; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>SiCeting</h2><hr>
        <?php include '../includes/sidebar.php'; ?>
    </div>
    <div class="content">
        <h1>Input Data Catin</h1>
        <div class="form-box">
            <form method="POST">
                <label>NIK (16 Digit)</label>
                <input type="number" name="nik" placeholder="Masukkan NIK" required maxlength="16">
                
                <label>Nama Catin Wanita</label>
                <input type="text" name="nama_wanita" placeholder="Nama Lengkap" required>
                
                <label>Kunjungan Ke-</label>
                <select name="jml_kunjungan" required>
                    <?php for($i=1; $i<=10; $i++) echo "<option value='$i'>Kunjungan ke-$i</option>"; ?>
                </select>

                <label>Kecamatan</label>
                <select name="kecamatan" id="kecamatan" required>
                    <option value="">-- Pilih Kecamatan --</option>
                    <option value="Tegal Timur">Tegal Timur</option>
                    <option value="Tegal Barat">Tegal Barat</option>
                    </select>

                <label>Kelurahan</label>
                <select name="kelurahan" id="kelurahan" required>
                    <option value="">-- Pilih Kecamatan Terlebih Dahulu --</option>
                </select>

                <button type="submit" name="simpan">Simpan Data</button>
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
                success: function(res){ $('#kelurahan').html(res); }
            });
        });
    </script>
</body>
</html>