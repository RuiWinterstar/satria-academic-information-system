<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$id_mahasiswa = $_POST['id_mahasiswa'];
$id_user = $_POST['id_user'];

$username = $_POST['username'];
$password = $_POST['password'];

$nim = $_POST['nim'];
$nama_lengkap = $_POST['nama_lengkap'];
$id_prodi = $_POST['id_prodi'];
$semester = $_POST['semester'];
$id_kelas = $_POST['id_kelas'];
$alamat = $_POST['alamat'];
$no_hp = $_POST['no_hp'];

mysqli_query($conn, "
    UPDATE users SET
        username = '$username',
        password = '$password'
    WHERE id_user = '$id_user'
");

mysqli_query($conn, "
    UPDATE mahasiswa SET
        nim = '$nim',
        nama_lengkap = '$nama_lengkap',
        id_prodi = '$id_prodi',
        semester = '$semester',
        id_kelas = '$id_kelas',
        alamat = '$alamat',
        no_hp = '$no_hp'
    WHERE id_mahasiswa = '$id_mahasiswa'
");

header("Location: mahasiswa.php");
exit;
?>