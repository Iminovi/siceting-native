<?php
session_start();
include '../config/koneksi.php';
cek_akses('tpk');

if (isset($_POST['simpan'])) {
    $nik = mysqli_real_escape_string($conn, $_POST['nik']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']); 
    $tgl  = $_POST['tgl_lahir']; 
    $tinggi = $_POST['tinggi_badan']; 
    $kunjungan = $_POST['jml_kunjungan'];
    $kec  = $_POST['kecamatan']; 
    $kel  = $_POST['kelurahan']; 

    // Cek NIK untuk Update atau Insert
    $cek = mysqli_query($conn, "SELECT * FROM balita WHERE nik='$nik'");
    if(mysqli_num_rows($cek) > 0) {
        $sql = "UPDATE balita SET nama_balita='$nama', tgl_lahir='$tgl', tinggi_badan='$tinggi', jml_kunjungan='$kunjungan', kecamatan='$kec', kelurahan='$kel', status_verifikasi='Pending' WHERE nik='$nik'";
    } else {
        $sql = "INSERT INTO balita (nik, nama_balita, tgl_lahir, tinggi_badan, jml_kunjungan, kecamatan, kelurahan, status_verifikasi) 
                VALUES ('$nik', '$nama', '$tgl', '$tinggi', '$kunjungan', '$kec', '$kel', 'Pending')"; 
    }

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Data Balita Berhasil Disimpan!'); window.location='dashboard.php';</script>"; 
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Input Balita - SiCeting</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; display: flex; background: #f4f7f6; }
        .sidebar { width: 250px; background: #2c3e50; color: white; min-height: 100vh; padding: 20px; box-sizing: border-box; }
        .content { flex: 1; padding: 30px; }
        .form-box { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.05); max-width: 600px; }
        h1 { color: #2c3e50; margin-top: 0; }
        label { display: block; margin-bottom: 8px; font-weight: bold; color: #34495e; }
        input, select { width: 100%; padding: 12px; margin-bottom: 20px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        button { background: #27ae60; color: white; padding: 12px; border: none; border-radius: 5px; cursor: pointer; width: 100%; font-weight: bold; }
        button:hover { background: #219150; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>SiCeting</h2><hr>
        <?php include '../includes/sidebar.php'; ?>
    </div>
    <div class="content">
        <h1>Input Data Balita</h1>
        <div class="form-box">
            <form method="POST">
                <label>NIK (16 Digit)</label>
                <input type="number" name="nik" placeholder="Masukkan NIK Balita" required maxlength="16">

                <label>Nama Balita</label>
                <input type="text" name="nama" placeholder="Nama Balita" required> 

                <label>Tanggal Lahir</label>
                <input type="date" name="tgl_lahir" required> 

                <label>Tinggi Badan (cm)</label>
                <input type="number" name="tinggi_badan" placeholder="Tinggi (cm)" required> 

                <label>Kunjungan Ke-</label>
                <select name="jml_kunjungan" required>
                    <?php for($i=1; $i<=10; $i++) echo "<option value='$i'>Kunjungan ke-$i</option>"; ?>
                </select>
                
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

                <button type="submit" name="simpan">Simpan Data Balita</button> 
            </form>
        </div>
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
                success: function(response){ $('#kelurahan').html(response); }
            });
        });
    });
    </script>
</body>
</html>