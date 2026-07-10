<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$id_absensi = $_POST['id_absensi'];
$status = $_POST['status'];

mysqli_query($conn, "
    UPDATE absensi
    SET status = '$status'
    WHERE id_absensi = '$id_absensi'
");

header("Location: absensi.php");
exit;
?>