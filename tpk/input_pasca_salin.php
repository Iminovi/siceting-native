<?php
session_start();
include '../config/koneksi.php';
cek_akses('tpk');

if (isset($_POST['simpan'])) {
    $nik = mysqli_real_escape_string($conn, $_POST['nik']);
    $nama_ibu = mysqli_real_escape_string($conn, $_POST['nama_ibu']); 
    $metode_kb = $_POST['metode_kb']; 
    $kondisi_bayi = $_POST['kondisi_bayi']; 
    $kunjungan = $_POST['jml_kunjungan'];
    $kec = $_POST['kecamatan'];
    $kel = $_POST['kelurahan'];

    $cek = mysqli_query($conn, "SELECT * FROM pasca_salin WHERE nik='$nik'");
    if(mysqli_num_rows($cek) > 0) {
        $sql = "UPDATE pasca_salin SET nama_ibu='$nama_ibu', metode_kb='$metode_kb', kondisi_bayi='$kondisi_bayi', jml_kunjungan='$kunjungan', kecamatan='$kec', kelurahan='$kel', status_verifikasi='Pending' WHERE nik='$nik'";
    } else {
        $sql = "INSERT INTO pasca_salin (nik, nama_ibu, metode_kb, kondisi_bayi, jml_kunjungan, kecamatan, kelurahan, status_verifikasi) 
                VALUES ('$nik', '$nama_ibu', '$metode_kb', '$kondisi_bayi', '$kunjungan', '$kec', '$kel', 'Pending')"; 
    }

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
        /* CSS Tetap Sama */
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
                <label>NIK (16 Digit)</label>
                <input type="number" name="nik" placeholder="Masukkan NIK Ibu" required maxlength="16">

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

                <button type="submit" name="simpan">Simpan Data Pasca Salin</button>
            </form>
        </div>
    </div>
    <!-- Script AJAX Tetap Sama -->
</body>
</html>