<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$id_mk = $_GET['id'];

// Hapus relasi prodi dulu
mysqli_query($conn, "
    DELETE FROM mata_kuliah_prodi 
    WHERE id_mk = '$id_mk'
");

// Baru hapus mata kuliahnya
mysqli_query($conn, "
    DELETE FROM mata_kuliah 
    WHERE id_mk = '$id_mk'
");

header("Location: mata_kuliah.php");
exit;
?>