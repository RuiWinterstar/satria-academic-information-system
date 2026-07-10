<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'dosen') {
    header("Location: ../auth/login.php");
    exit;
}

$id_jadwal = $_POST['id_jadwal'];
$tanggal = $_POST['tanggal'];

foreach ($_POST['status'] as $id_mahasiswa => $status) {

    $cek = mysqli_query($conn, "
        SELECT *
        FROM absensi
        WHERE id_mahasiswa = '$id_mahasiswa'
        AND id_jadwal = '$id_jadwal'
        AND tanggal = '$tanggal'
    ");

    if (mysqli_num_rows($cek) > 0) {

        mysqli_query($conn, "
            UPDATE absensi
            SET status = '$status'
            WHERE id_mahasiswa = '$id_mahasiswa'
            AND id_jadwal = '$id_jadwal'
            AND tanggal = '$tanggal'
        ");

    } else {

        mysqli_query($conn, "
            INSERT INTO absensi
            (
                id_mahasiswa,
                id_jadwal,
                tanggal,
                status
            )
            VALUES
            (
                '$id_mahasiswa',
                '$id_jadwal',
                '$tanggal',
                '$status'
            )
        ");

    }
}

header("Location: absensi.php?id_jadwal=$id_jadwal");
exit;
?>