<?php
session_start();
include '../config/koneksi.php';
cek_akses('plkb');

// Menghitung antrean verifikasi (Gambar 4.23)
$pending_catin = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM catin WHERE status_verifikasi='Pending'"));
$pending_balita = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM balita WHERE status_verifikasi='Pending'"));
$total_pending = $pending_catin + $pending_balita;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard PLKB - SiCeting</title>
    <style>
        body { font-family: Arial; margin: 0; display: flex; }
        .sidebar { width: 250px; background: #2c3e50; color: white; min-height: 100vh; padding: 20px; }
        .main { flex: 1; padding: 30px; background: #f4f7f6; }
        .alert-box { background: #e74c3c; color: white; padding: 20px; border-radius: 8px; margin-bottom: 20px; }
        .btn-verif { background: white; color: #e74c3c; padding: 10px 15px; text-decoration: none; border-radius: 5px; font-weight: bold; display: inline-block; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h3>Menu PLKB</h3>
        <?php include '../includes/sidebar.php'; ?>
    </div>

    <div class="main">
        <h1>Dashboard Penyuluh (PLKB)</h1>
        
        <?php if($total_pending > 0): ?>
        <div class="alert-box">
            <h2>Perhatian!</h2>
            <p>Ada <strong><?php echo $total_pending; ?></strong> data baru dari TPK yang belum diverifikasi.</p>
            <a href="verifikasi_semua.php" class="btn-verif">Mulai Verifikasi Sekarang</a>
        </div>
        <?php else: ?>
        <div style="background: #27ae60; color: white; padding: 20px; border-radius: 8px;">
            <h3>Semua Beres!</h3>
            <p>Belum ada data baru yang perlu diverifikasi.</p>
        </div>
        <?php endif; ?>

        <div style="margin-top: 30px; display: flex; gap: 20px;">
            <div style="background: white; padding: 20px; flex: 1; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                <h4>Menunggu (Catin)</h4>
                <h2 style="color: #f39c12;"><?php echo $pending_catin; ?> Data</h2>
            </div>
            <div style="background: white; padding: 20px; flex: 1; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                <h4>Menunggu (Balita)</h4>
                <h2 style="color: #f39c12;"><?php echo $pending_balita; ?> Data</h2>
            </div>
        </div>
    </div>
</body>
</html>