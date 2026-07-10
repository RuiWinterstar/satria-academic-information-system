<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$kode_mk = $_POST['kode_mk'];
$nama_mk = $_POST['nama_mk'];
$sks_teori = $_POST['sks_teori'];
$sks_praktik = $_POST['sks_praktik'];
$semester = $_POST['semester'];
$jenis_mk = $_POST['jenis_mk'];
$konsentrasi = $_POST['konsentrasi'];

$prodi = $_POST['prodi'] ?? [];

mysqli_query($conn, "
    INSERT INTO mata_kuliah
    (
        kode_mk,
        nama_mk,
        sks_teori,
        sks_praktik,
        semester,
        jenis_mk,
        konsentrasi
    )
    VALUES
    (
        '$kode_mk',
        '$nama_mk',
        '$sks_teori',
        '$sks_praktik',
        '$semester',
        '$jenis_mk',
        '$konsentrasi'
    )
");

$id_mk = mysqli_insert_id($conn);

foreach ($prodi as $id_prodi) {
    mysqli_query($conn, "
        INSERT INTO mata_kuliah_prodi
        (id_mk, id_prodi)
        VALUES
        ('$id_mk', '$id_prodi')
    ");
}

header("Location: mata_kuliah.php");
exit;
?>