<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$id_dosen_mk = $_POST['id_dosen_mk'];
$hari = $_POST['hari'];
$jam_mulai = $_POST['jam_mulai'];
$jam_selesai = $_POST['jam_selesai'];
$ruangan = $_POST['ruangan'];

mysqli_query($conn, "
    INSERT INTO jadwal_kuliah
    (
        id_dosen_mk,
        hari,
        jam_mulai,
        jam_selesai,
        ruangan
    )
    VALUES
    (
        '$id_dosen_mk',
        '$hari',
        '$jam_mulai',
        '$jam_selesai',
        '$ruangan'
    )
");

header("Location: jadwal_kuliah.php");
exit;
?>