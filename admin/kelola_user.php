<?php
session_start();
include '../config/koneksi.php';
cek_akses('admin');

// Hapus User
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM users WHERE id_user='$id'");
    header("location:kelola_user.php");
}

// Tambah User
if (isset($_POST['tambah'])) {
    $user = $_POST['username'];
    $pass = $_POST['password'];
    $role = $_POST['role'];
    mysqli_query($conn, "INSERT INTO users (username, password, role) VALUES ('$user', '$pass', '$role')");
    header("location:kelola_user.php");
}

$users = mysqli_query($conn, "SELECT * FROM users");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola User - SiCeting</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; display: flex; margin: 0; background: #f4f7f6; }
        .sidebar { width: 250px; background: #2c3e50; color: white; min-height: 100vh; padding: 20px; }
        .content { flex: 1; padding: 30px; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background: #34495e; color: white; }
        .btn { padding: 5px 10px; text-decoration: none; border-radius: 3px; font-size: 13px; color: white; }
        .btn-add { background: #27ae60; border: none; padding: 10px; cursor: pointer; }
        .btn-del { background: #e74c3c; }
        input, select { padding: 8px; margin-right: 5px; border: 1px solid #ddd; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>SiCeting</h2><hr>
        <?php include '../includes/sidebar.php'; ?>
    </div>

    <div class="content">
        <h1>Kelola Pengguna Sistem</h1>
        <div class="card">
            <h3>Tambah User Baru</h3>
            <form method="POST">
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>
                <select name="role">
                    <option value="tpk">TPK (Kader)</option>
                    <option value="plkb">PLKB (Penyuluh)</option>
                    <option value="admin">Admin (Dinas)</option>
                </select>
                <button type="submit" name="tambah" class="btn btn-add">Tambah User</button>
            </form>

            <table>
                <tr>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Aksi</th>
                </tr>
                <?php while($u = mysqli_fetch_assoc($users)): ?>
                <tr>
                    <td><?= $u['username']; ?></td>
                    <td><b style="text-transform: uppercase;"><?= $u['role']; ?></b></td>
                    <td>
                        <?php if($u['username'] != $_SESSION['username']): ?>
                            <a href="?hapus=<?= $u['id_user']; ?>" class="btn btn-del" onclick="return confirm('Hapus user ini?')">Hapus</a>
                        <?php else: ?>
                            <small>Akun Anda</small>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</body>
</html>