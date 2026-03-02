<?php
session_start();
include '../config/koneksi.php';
cek_akses('tpk'); // Proteksi hak akses TPK

$username = $_SESSION['username'];

// Mengambil data terbaru dari berbagai kategori untuk dipantau TPK
// Menggunakan UNION untuk menggabungkan riwayat singkat
$query_riwayat = "
    (SELECT nama_balita AS nama, 'Balita' AS kategori, status_verifikasi, id_balita AS id FROM balita)
    UNION
    (SELECT nama_wanita AS nama, 'Catin' AS kategori, status_verifikasi, id_catin AS id FROM catin)
    UNION
    (SELECT nama_ibu AS nama, 'Bumil' AS kategori, status_verifikasi, id_bumil AS id FROM bumil)
    ORDER BY id DESC LIMIT 10";

$riwayat = mysqli_query($conn, $query_riwayat);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard TPK - SiCeting</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 0; display: flex; background: #f4f7f6; }
        .sidebar { width: 250px; background: #2c3e50; color: white; min-height: 100vh; padding: 20px; }
        .main { flex: 1; padding: 30px; }
        .grid-menu { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .card-menu { background: white; padding: 20px; border-radius: 10px; text-align: center; text-decoration: none; color: #333; box-shadow: 0 4px 6px rgba(0,0,0,0.1); transition: 0.3s; border-top: 5px solid #27ae60; }
        .card-menu:hover { transform: translateY(-5px); }
        .status { padding: 5px 10px; border-radius: 15px; font-size: 12px; font-weight: bold; }
        .status-pending { background: #f39c12; color: white; }
        .status-valid { background: #2ecc71; color: white; }
        .status-tidak { background: #e74c3c; color: white; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 10px; overflow: hidden; }
        th, td { padding: 15px; border-bottom: 1px solid #eee; text-align: left; }
        th { background: #ecf0f1; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>SiCeting</h2>
    <p>Role: TPK (Kader)</p>
    <hr>
    <?php include '../includes/sidebar.php'; ?>
</div>

<div class="main">
    <h1>Selamat Datang, <?php echo $username; ?></h1>
    <p>Silakan pilih menu di bawah ini untuk menginput data baru:</p>

    <div class="grid-menu">
        <a href="input_catin.php" class="card-menu">
            <h3>Input Catin</h3>
            <p>Calon Pengantin</p>
        </a>
        <a href="input_bumil.php" class="card-menu">
            <h3>Input Bumil</h3>
            <p>Ibu Hamil</p>
        </a>
        <a href="input_balita.php" class="card-menu">
            <h3>Input Balita</h3>
            <p>Bayi & Balita</p>
        </a>
        <a href="input_pasca_salin.php" class="card-menu">
            <h3>Input Pasca Salin</h3>
            <p>Ibu Pasca Melahirkan</p>
        </a>
    </div>

    <div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
        <h2>Riwayat Penginputan Terakhir</h2>
        <table>
            <thead>
                <tr>
                    <th>Nama Objek</th>
                    <th>Kategori</th>
                    <th>Status Verifikasi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($riwayat)): 
                    $class = '';
                    if($row['status_verifikasi'] == 'Pending') $class = 'status-pending';
                    elseif($row['status_verifikasi'] == 'Valid') $class = 'status-valid';
                    else $class = 'status-tidak';
                ?>
                <tr>
                    <td><?php echo $row['nama']; ?></td>
                    <td><?php echo $row['kategori']; ?></td>
                    <td><span class="status <?php echo $class; ?>"><?php echo $row['status_verifikasi']; ?></span></td>
                    <td>
                        <a href="edit_data.php?tabel=<?php echo strtolower($row['kategori']); ?>&id=<?php echo $row['id']; ?>" style="color: #3498db; text-decoration: none; font-weight: bold;">Edit</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>