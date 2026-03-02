<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "kb";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Tambahkan fungsi ini agar tidak "Undefined Function"
if (!function_exists('cek_akses')) {
    function cek_akses($role_target) {
        // Pastikan session sudah dimulai sebelum mengecek role
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== $role_target) {
            echo "<script>alert('Akses Ditolak! Anda tidak memiliki izin.'); window.location='../index.php';</script>";
            exit;
        }
    }
}
?>