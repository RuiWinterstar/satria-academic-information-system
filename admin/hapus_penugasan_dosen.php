<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$id = $_GET['id'];

mysqli_query($conn, "
    DELETE FROM dosen_mata_kuliah
    WHERE id_dosen_mk = '$id'
");

header("Location: penugasan_dosen.php");
exit;
?>