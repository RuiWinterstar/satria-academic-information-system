<?php
session_start();
include "../config/database.php";

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND password='$password'");
$data = mysqli_fetch_assoc($query);

if ($data) {
    $_SESSION['id_user'] = $data['id_user'];
    $_SESSION['username'] = $data['username'];
    $_SESSION['role'] = $data['role'];
    $_SESSION['nama_lengkap'] = $data['nama_lengkap'];

    if ($data['role'] == 'admin') {
        header("Location: ../admin/dashboard_admin.php");
    } elseif ($data['role'] == 'dosen') {
        header("Location: ../dosen/dashboard_dosen.php");
    } elseif ($data['role'] == 'mahasiswa') {
        header("Location: ../mahasiswa/dashboard_mahasiswa.php");
    }
} else {
    echo "Username atau password salah.";
}
?>