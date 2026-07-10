<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$id_jadwal = $_GET['id'];

mysqli_query($conn, "
    DELETE FROM jadwal_kuliah
    WHERE id_jadwal = '$id_jadwal'
");

header("Location: jadwal_kuliah.php");
exit;
?>