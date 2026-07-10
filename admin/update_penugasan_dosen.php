<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$id_dosen_mk = $_POST['id_dosen_mk'];

$id_dosen = $_POST['id_dosen'];
$id_mk = $_POST['id_mk'];
$tahun_akademik = $_POST['tahun_akademik'];
$semester_akademik = $_POST['semester_akademik'];
$id_kelas = $_POST['id_kelas'];

mysqli_query($conn, "
    UPDATE dosen_mata_kuliah
    SET
        id_dosen = '$id_dosen',
        id_mk = '$id_mk',
        tahun_akademik = '$tahun_akademik',
        semester_akademik = '$semester_akademik',
        id_kelas = '$id_kelas'
    WHERE id_dosen_mk = '$id_dosen_mk'
");

header("Location: penugasan_dosen.php");
exit;
?>