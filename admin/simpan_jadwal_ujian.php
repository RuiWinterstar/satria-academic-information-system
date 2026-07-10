<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$id_mk = $_POST['id_mk'];
$id_kelas = $_POST['id_kelas'];
$jenis_ujian = $_POST['jenis_ujian'];
$tanggal = $_POST['tanggal'];
$jam_mulai = $_POST['jam_mulai'];
$jam_selesai = $_POST['jam_selesai'];
$ruangan = $_POST['ruangan'];

mysqli_query($conn, "
    INSERT INTO jadwal_ujian
    (
        id_mk,
        id_kelas,
        jenis_ujian,
        tanggal,
        jam_mulai,
        jam_selesai,
        ruangan
    )
    VALUES
    (
        '$id_mk',
        '$id_kelas',
        '$jenis_ujian',
        '$tanggal',
        '$jam_mulai',
        '$jam_selesai',
        '$ruangan'
    )
");

header("Location: jadwal_ujian.php");
exit;
?>