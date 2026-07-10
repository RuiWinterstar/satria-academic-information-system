<?php
session_start();
include "../config/database.php";

$id_dosen = $_POST['id_dosen'];
$id_mk = $_POST['id_mk'];
$tahun_akademik = $_POST['tahun_akademik'];
$semester_akademik = $_POST['semester_akademik'];
$id_kelas = $_POST['id_kelas'];

mysqli_query($conn, "
    INSERT INTO dosen_mata_kuliah
    (
        id_dosen,
        id_mk,
        tahun_akademik,
        semester_akademik,
        id_kelas
    )
    VALUES
    (
        '$id_dosen',
        '$id_mk',
        '$tahun_akademik',
        '$semester_akademik',
        '$id_kelas'
    )
");

header("Location: penugasan_dosen.php");
exit;