<?php
session_start();
include '../config/koneksi.php';
cek_akses('admin');

$search = isset($_GET['q']) ? mysqli_real_escape_string($conn, $_GET['q']) : '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pencarian Terpadu - SiCeting</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; display: flex; margin: 0; background: #f4f7f6; }
        .sidebar { width: 250px; background: #2c3e50; color: white; min-height: 100vh; padding: 20px; }
        .content { flex: 1; padding: 30px; }
        .search-box { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); margin-bottom: 20px; }
        input[type="text"] { width: 80%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; }
        button { padding: 12px 20px; background: #3498db; color: white; border: none; border-radius: 5px; cursor: pointer; }
        
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 10px; overflow: hidden; }
        th, td { padding: 15px; border-bottom: 1px solid #eee; text-align: left; }
        th { background: #34495e; color: white; }
        .badge { padding: 5px 10px; border-radius: 15px; font-size: 11px; font-weight: bold; color: white; }
        .bg-balita { background: #3498db; }
        .bg-catin { background: #9b59b6; }
        .bg-bumil { background: #e67e22; }
        .bg-pasca { background: #2ecc71; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>SiCeting</h2><hr>
    <?php include '../includes/sidebar.php'; ?>
</div>

<div class="content">
    <h1>Pencarian Data Terpadu</h1>
    
    <div class="search-box">
        <form method="GET" action="">
            <input type="text" name="q" placeholder="Masukkan NIK atau Nama..." value="<?= $search; ?>">
            <button type="submit">Cari Data</button>
        </form>
    </div>

    <?php if ($search != ''): ?>
    <table>
        <thead>
            <tr>
                <th>NIK</th>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Wilayah</th>
                <th>Kunjungan</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Query UNION untuk mencari di 4 tabel sekaligus
            $query = "
                (SELECT nik, nama_balita AS nama, 'Balita' AS tipe, kecamatan, jml_kunjungan, status_verifikasi FROM balita WHERE nik LIKE '%$search%' OR nama_balita LIKE '%$search%')
                UNION
                (SELECT nik, nama_wanita AS nama, 'Catin' AS tipe, kecamatan, jml_kunjungan, status_verifikasi FROM catin WHERE nik LIKE '%$search%' OR nama_wanita LIKE '%$search%')
                UNION
                (SELECT nik, nama_ibu AS nama, 'Bumil' AS tipe, kecamatan, jml_kunjungan, status_verifikasi FROM bumil WHERE nik LIKE '%$search%' OR nama_ibu LIKE '%$search%')
                UNION
                (SELECT nik, nama_ibu AS nama, 'Pasca Salin' AS tipe, kecamatan, jml_kunjungan, status_verifikasi FROM pasca_salin WHERE nik LIKE '%$search%' OR nama_ibu LIKE '%$search%')
                LIMIT 20";
            
            $result = mysqli_query($conn, $query);
            
            if (mysqli_num_rows($result) > 0):
                while($row = mysqli_fetch_assoc($result)):
                    $color = '';
                    if($row['tipe'] == 'Balita') $color = 'bg-balita';
                    elseif($row['tipe'] == 'Catin') $color = 'bg-catin';
                    elseif($row['tipe'] == 'Bumil') $color = 'bg-bumil';
                    else $color = 'bg-pasca';
            ?>
            <tr>
                <td><strong><?= $row['nik']; ?></strong></td>
                <td><?= $row['nama']; ?></td>
                <td><span class="badge <?= $color; ?>"><?= $row['tipe']; ?></span></td>
                <td><?= $row['kecamatan']; ?></td>
                <td>Kunjungan ke-<?= $row['jml_kunjungan']; ?></td>
                <td><?= $row['status_verifikasi']; ?></td>
            </tr>
            <?php endwhile; ?>
            <?php else: ?>
            <tr>
                <td colspan="6" style="text-align:center;">Data tidak ditemukan.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p>Silakan masukkan NIK atau Nama pada kolom pencarian di atas.</p>
    <?php endif; ?>
</div>

</body>
</html>