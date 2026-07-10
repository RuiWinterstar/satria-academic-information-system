<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'dosen') {
    header("Location: ../auth/login.php");
    exit;
}

$id_mahasiswa = $_POST['id_mahasiswa'];
$id_mk = $_POST['id_mk'];
$id_dosen = $_POST['id_dosen'];

$tugas = $_POST['tugas'];
$partisipasi = $_POST['partisipasi'];
$project = $_POST['project'];
$uts = $_POST['uts'];
$uas = $_POST['uas'];

$bobot_partisipasi = 0.20;
$bobot_tugas = 0.20;
$bobot_uts = 0.15;
$bobot_uas = 0.15;
$bobot_project = 0.30;

$nilai_akhir =
    ($partisipasi * $bobot_partisipasi) +
    ($tugas * $bobot_tugas) +
    ($uts * $bobot_uts) +
    ($uas * $bobot_uas) +
    ($project * $bobot_project);

$nilai_akhir = round($nilai_akhir, 2);

if ($nilai_akhir >= 90) {
    $grade = "A+";
}elseif ($nilai_akhir >= 85) {
    $grade = "A";
} elseif ($nilai_akhir >= 80) {
    $grade = "B+";
} elseif ($nilai_akhir >= 75) {
    $grade = "B";
} elseif ($nilai_akhir >= 70) {
    $grade = "C+";
} elseif ($nilai_akhir >= 60) {
    $grade = "C";
} elseif ($nilai_akhir >= 50) {
    $grade = "D";
} else {
    $grade = "E";
}

$cek = mysqli_query($conn, "
    SELECT id_nilai
    FROM nilai
    WHERE id_mahasiswa = '$id_mahasiswa'
    AND id_mk = '$id_mk'
    AND id_dosen = '$id_dosen'
");

if (mysqli_num_rows($cek) > 0) {
    mysqli_query($conn, "
        UPDATE nilai SET
            tugas = '$tugas',
            partisipasi = '$partisipasi',
            project = '$project',
            uts = '$uts',
            uas = '$uas',
            nilai_akhir = '$nilai_akhir',
            grade = '$grade'
        WHERE id_mahasiswa = '$id_mahasiswa'
        AND id_mk = '$id_mk'
        AND id_dosen = '$id_dosen'
    ");
} else {
    mysqli_query($conn, "
        INSERT INTO nilai
        (
            id_mahasiswa,
            id_mk,
            id_dosen,
            tugas,
            partisipasi,
            project,
            uts,
            uas,
            nilai_akhir,
            grade
        )
        VALUES
        (
            '$id_mahasiswa',
            '$id_mk',
            '$id_dosen',
            '$tugas',
            '$partisipasi',
            '$project',
            '$uts',
            '$uas',
            '$nilai_akhir',
            '$grade'
        )
    ");
}

header("Location: nilai.php");
exit;
?>