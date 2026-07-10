<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$id_kelas = $_POST['id_kelas'];
$id_mk = $_POST['id_mk'];
$tahun_akademik = $_POST['tahun_akademik'];
$semester_akademik = $_POST['semester_akademik'];

$data_mahasiswa = mysqli_query($conn, "
    SELECT id_mahasiswa
    FROM mahasiswa
    WHERE id_kelas = '$id_kelas'
");

while($mhs = mysqli_fetch_assoc($data_mahasiswa)) {
    $id_mahasiswa = $mhs['id_mahasiswa'];

    $cek = mysqli_query($conn, "
        SELECT *
        FROM krs
        WHERE id_mahasiswa = '$id_mahasiswa'
        AND id_mk = '$id_mk'
        AND tahun_akademik = '$tahun_akademik'
        AND semester_akademik = '$semester_akademik'
    ");

    if (mysqli_num_rows($cek) == 0) {
        mysqli_query($conn, "
            INSERT INTO krs
            (
                id_mahasiswa,
                id_mk,
                tahun_akademik,
                semester_akademik,
                status
            )
            VALUES
            (
                '$id_mahasiswa',
                '$id_mk',
                '$tahun_akademik',
                '$semester_akademik',
                'Aktif'
            )
        ");
    }
}

header("Location: krs.php");
exit;
?>