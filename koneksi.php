<?php
session_start();

$host = "localhost";
$user = "root";
$pass = "";
$db   = "eduspace_db";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Otomatis ubah password demo plain-text di seed awal menjadi password_hash()
$cek_demo = mysqli_query($conn, "SELECT id, password_hash FROM users WHERE password_hash IN ('admin123', 'student123')");
if ($cek_demo) {
    while ($u = mysqli_fetch_assoc($cek_demo)) {
        $hashed = password_hash($u['password_hash'], PASSWORD_DEFAULT);
        $uid = (int)$u['id'];
        mysqli_query($conn, "UPDATE users SET password_hash='$hashed' WHERE id=$uid");
    }
}
?>
