<?php
session_start();
include 'config/koneksi.php';

// Pastikan sudah login
if (!isset($_SESSION['username'])) {
    header("location:login.php");
    exit;
}

$username = $_SESSION['username'];
$role = $_SESSION['role'];

// Proses Ganti Password
if (isset($_POST['update_pass'])) {
    $pass_baru = $_POST['pass_baru'];
    $konfirmasi = $_POST['konfirmasi'];

    if ($pass_baru === $konfirmasi) {
        // Update password ke database
        $query = "UPDATE users SET password = '$pass_baru' WHERE username = '$username'";
        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Password berhasil diperbarui!'); window.location='profil.php';</script>";
        }
    } else {
        echo "<script>alert('Konfirmasi password tidak cocok!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Saya - SiCeting</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; display: flex; margin: 0; background: #f4f7f6; }
        .sidebar { width: 250px; background: #2c3e50; color: white; min-height: 100vh; padding: 20px; }
        .content { flex: 1; padding: 40px; }
        .profile-card { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); max-width: 500px; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        button { background: #3498db; color: white; padding: 12px; border: none; border-radius: 5px; width: 100%; cursor: pointer; font-weight: bold; }
        button:hover { background: #2980b9; }
        .info { margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid #eee; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>SiCeting</h2>
        <hr>
        <!-- Navigasi sesuai folder masing-masing -->
        <a href="<?= $role; ?>/dashboard.php" style="color: #bdc3c7; text-decoration: none;">← Kembali ke Dashboard</a>
    </div>

    <div class="content">
        <h1>Pengaturan Profil</h1>
        <div class="profile-card">
            <div class="info">
                <p><strong>Username:</strong> <?= $username; ?></p>
                <p><strong>Hak Akses:</strong> <span style="text-transform: uppercase; color: #27ae60;"><?= $role; ?></span></p>
            </div>

            <h3>Ganti Password</h3>
            <form method="POST">
                <label>Password Baru:</label>
                <input type="password" name="pass_baru" placeholder="Masukkan password baru" required>
                
                <label>Konfirmasi Password:</label>
                <input type="password" name="konfirmasi" placeholder="Ulangi password baru" required>
                
                <button type="submit" name="update_pass">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</body>
</html>