<?php
session_start();
include 'config/koneksi.php';

$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = $_POST['password']; // Disarankan gunakan password_hash & verify

$query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND password='$password'");
$data = mysqli_fetch_assoc($query);

if (mysqli_num_rows($query) > 0) {
    $_SESSION['username'] = $data['username'];
    $_SESSION['role'] = $data['role'];

    // Redireksi sesuai Role
    if($data['role'] == 'admin') header("location:admin/dashboard.php");
    elseif($data['role'] == 'plkb') header("location:plkb/dashboard.php");
    else header("location:tpk/dashboard.php");
} else {
    header("location:index.php?pesan=gagal");
}
?>