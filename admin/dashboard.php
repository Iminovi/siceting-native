<?php
session_start();
include '../config/koneksi.php';
cek_akses('admin'); // Memastikan hanya Admin yang bisa akses

// 1. Mengambil Statistik Ringkas (Kartu Atas)
$jml_balita = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM balita"));
$jml_valid  = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM balita WHERE status_verifikasi='Valid'"));
$jml_pending = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM balita WHERE status_verifikasi='Pending'"));

// 2. Mengambil Data untuk Grafik (Chart.js)
$data_grafik = mysqli_query($conn, "SELECT kecamatan, COUNT(*) as jumlah FROM balita WHERE status_verifikasi='Valid' GROUP BY kecamatan");
$labels = [];
$counts = [];
while($row = mysqli_fetch_assoc($data_grafik)) {
    $labels[] = $row['kecamatan'];
    $counts[] = $row['jumlah'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - SiCeting</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; display: flex; background: #f4f7f6; }
        .sidebar { width: 250px; background: #2c3e50; color: white; min-height: 100vh; padding: 20px; }
        .content { flex: 1; padding: 30px; overflow-y: auto; }
        
        /* Style Kartu Statistik */
        .card-container { display: flex; gap: 20px; margin-bottom: 30px; }
        .card { flex: 1; padding: 20px; border-radius: 8px; color: white; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .bg-blue { background: #3498db; }
        .bg-green { background: #2ecc71; }
        .bg-orange { background: #f39c12; }
        
        /* Style Grafik & Tabel */
        .white-box { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.05); margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background: #ecf0f1; color: #2c3e50; }
        h2 { color: #2c3e50; margin-top: 0; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>SiCeting</h2>
    <hr>
    <?php include '../includes/sidebar.php'; ?>
</div>

<div class="content">
    <!-- Form Pencarian -->
<div class="white-box">
    <form method="GET" action="">
        <input type="text" name="search" placeholder="Cari berdasarkan NIK atau Nama..." 
               style="width: 70%; padding: 10px; border-radius: 5px; border: 1px solid #ddd;">
        <button type="submit" style="width: 20%; padding: 10px; background: #3498db; color: white; border: none; border-radius: 5px;">Cari</button>
    </form>
</div>

<table>
    <tr>
        <th>NIK</th>
        <th>Nama</th>
        <th>Kunjungan Ke-</th>
        <th>Status</th>
    </tr>
    <?php
    $search = isset($_GET['search']) ? $_GET['search'] : '';
    $query = "SELECT * FROM balita WHERE (nama_balita LIKE '%$search%' OR nik LIKE '%$search%') ORDER BY id_balita DESC";
    $res = mysqli_query($conn, $query);
    while($row = mysqli_fetch_assoc($res)):
    ?>
    <tr>
        <td><?= $row['nik']; ?></td>
        <td><?= $row['nama_balita']; ?></td>
        <td><span class="badge"><?= $row['jml_kunjungan']; ?>x Kunjungan</span></td>
        <td><b><?= $row['status_verifikasi']; ?></b></td>
    </tr>
    <?php endwhile; ?>
</table>
    <h1>Dashboard Utama Admin</h1>
    
    <div class="card-container">
        <div class="card bg-blue">
            <h3>Total Balita</h3>
            <p style="font-size: 28px; font-weight: bold; margin: 0;"><?php echo $jml_balita; ?></p>
        </div>
        <div class="card bg-green">
            <h3>Data Terverifikasi (Valid)</h3>
            <p style="font-size: 28px; font-weight: bold; margin: 0;"><?php echo $jml_valid; ?></p>
        </div>
        <div class="card bg-orange">
            <h3>Menunggu Verifikasi</h3>
            <p style="font-size: 28px; font-weight: bold; margin: 0;"><?php echo $jml_pending; ?></p>
        </div>
    </div>

    <div class="white-box">
        <h2>Visualisasi Sebaran Stunting (Data Valid)</h2>
        <div style="height: 300px;">
            <canvas id="stuntingChart"></canvas>
        </div>
    </div>

    <div class="white-box">
        <h2>5 Data Input Terakhir</h2>
        <table>
            <thead>
                <tr>
                    <th>Nama Balita</th>
                    <th>Tanggal Lahir</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $latest = mysqli_query($conn, "SELECT * FROM balita ORDER BY id_balita DESC LIMIT 5");
                while($row = mysqli_fetch_assoc($latest)){
                    $status_style = ($row['status_verifikasi'] == 'Valid') ? 'color: green;' : 'color: orange;';
                    echo "<tr>
                            <td>{$row['nama_balita']}</td>
                            <td>{$row['tgl_lahir']}</td>
                            <td style='$status_style font-weight: bold;'>{$row['status_verifikasi']}</td>
                          </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    const ctx = document.getElementById('stuntingChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($labels); ?>,
            datasets: [{
                label: 'Jumlah Kasus Per Kecamatan',
                data: <?php echo json_encode($counts); ?>,
                backgroundColor: 'rgba(52, 152, 219, 0.7)',
                borderColor: 'rgba(52, 152, 219, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1 } }
            }
        }
    });
</script>

</body>
</html>