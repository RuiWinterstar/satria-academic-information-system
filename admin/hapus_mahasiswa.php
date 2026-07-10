<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$id_mahasiswa = $_GET['id'];

$data = mysqli_query($conn, "
    SELECT id_user 
    FROM mahasiswa 
    WHERE id_mahasiswa = '$id_mahasiswa'
");

$row = mysqli_fetch_assoc($data);
$id_user = $row['id_user'];

mysqli_query($conn, "
    DELETE FROM mahasiswa 
    WHERE id_mahasiswa = '$id_mahasiswa'
");

mysqli_query($conn, "
    DELETE FROM users 
    WHERE id_user = '$id_user'
");

header("Location: mahasiswa.php");
exit;
?>