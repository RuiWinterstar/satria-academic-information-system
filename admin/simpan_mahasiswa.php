<?php
include "../config/database.php";

$username = $_POST['username'];
$password = $_POST['password'];

$nim = $_POST['nim'];
$nama_lengkap = $_POST['nama_lengkap'];
$id_prodi = $_POST['id_prodi'];
$semester = $_POST['semester'];
$id_kelas = $_POST['id_kelas'];
$alamat = $_POST['alamat'];
$no_hp = $_POST['no_hp'];

mysqli_query($conn, "
    INSERT INTO users
    (username, password, role)
    VALUES
    ('$username', '$password', 'mahasiswa')
");

$id_user = mysqli_insert_id($conn);

mysqli_query($conn, "
    INSERT INTO mahasiswa
    (
        id_user,
        nim,
        nama_lengkap,
        id_prodi,
        semester,
        id_kelas,
        alamat,
        no_hp
    )
    VALUES
    (
        '$id_user',
        '$nim',
        '$nama_lengkap',
        '$id_prodi',
        '$semester',
        '$id_kelas',
        '$alamat',
        '$no_hp'
    )
");

header("Location: mahasiswa.php");
exit;
?>