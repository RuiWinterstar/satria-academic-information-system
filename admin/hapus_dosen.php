<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$id_dosen = $_GET['id'];

$data = mysqli_query($conn, "
    SELECT id_user 
    FROM dosen 
    WHERE id_dosen = '$id_dosen'
");

$row = mysqli_fetch_assoc($data);
$id_user = $row['id_user'];

mysqli_query($conn, "
    DELETE FROM dosen 
    WHERE id_dosen = '$id_dosen'
");

mysqli_query($conn, "
    DELETE FROM users 
    WHERE id_user = '$id_user'
");

header("Location: dosen.php");
exit;
?>