<?php
session_start();
// Jika sudah login, langsung lempar ke dashboard sesuai role
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'admin') header("location:admin/dashboard.php");
    elseif ($_SESSION['role'] == 'plkb') header("location:plkb/dashboard.php");
    elseif ($_SESSION['role'] == 'tpk') header("location:tpk/dashboard.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SiCeting (Sistem Informasi Cegah Stunting)</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f7f6; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-container { background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 350px; }
        .login-container h2 { text-align: center; color: #2c3e50; margin-bottom: 20px; }
        .login-container input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        .login-container button { width: 100%; padding: 12px; background-color: #27ae60; border: none; color: white; border-radius: 5px; cursor: pointer; font-size: 16px; transition: 0.3s; }
        .login-container button:hover { background-color: #219150; }
        .error-msg { color: #e74c3c; text-align: center; font-size: 14px; margin-bottom: 10px; }
        .info { text-align: center; font-size: 12px; color: #7f8c8d; margin-top: 15px; }
    </style>
</head>
<body>

<div class="login-container">
    <h2>SiCeting Login</h2>
    
    <?php 
    if(isset($_GET['pesan']) && $_GET['pesan'] == 'gagal'){
        echo "<div class='error-msg'>Username atau Password Salah!</div>";
    }
    ?>

    <form action="login_proses.php" method="POST">
        <label for="username">Username</label>
        <input type="text" name="username" id="username" placeholder="Masukkan Username" required>
        
        <label for="password">Password</label>
        <input type="password" name="password" id="password" placeholder="Masukkan Password" required>
        
        <button type="submit">Masuk ke Sistem</button>
    </form>

    <div class="info">
        &copy; 2026 DPPKBP2PA Kota Tegal
    </div>
</div>

</body>
</html>