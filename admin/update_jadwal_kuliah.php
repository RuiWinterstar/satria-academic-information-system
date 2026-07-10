<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$id_jadwal = $_POST['id_jadwal'];
$id_dosen_mk = $_POST['id_dosen_mk'];
$hari = $_POST['hari'];
$jam_mulai = $_POST['jam_mulai'];
$jam_selesai = $_POST['jam_selesai'];
$ruangan = $_POST['ruangan'];

mysqli_query($conn, "
    UPDATE jadwal_kuliah
    SET
        id_dosen_mk = '$id_dosen_mk',
        hari = '$hari',
        jam_mulai = '$jam_mulai',
        jam_selesai = '$jam_selesai',
        ruangan = '$ruangan'
    WHERE id_jadwal = '$id_jadwal'
");

header("Location: jadwal_kuliah.php");
exit;
?>