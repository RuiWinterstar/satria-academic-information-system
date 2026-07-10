<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$username = $_POST['username'];
$password = $_POST['password'];

$nidn = $_POST['nidn'];
$nama_lengkap = $_POST['nama_lengkap'];
$id_prodi = $_POST['id_prodi'];
$status_dosen = $_POST['status_dosen'];
$pendidikan_terakhir = $_POST['pendidikan_terakhir'];
$bidang_keahlian = $_POST['bidang_keahlian'];
$no_hp = $_POST['no_hp'];
$email = $_POST['email'];
$alamat = $_POST['alamat'];

mysqli_query($conn, "
    INSERT INTO users
    (username, password, role, nama_lengkap)
    VALUES
    ('$username', '$password', 'dosen', '$nama_lengkap')
");

$id_user = mysqli_insert_id($conn);

mysqli_query($conn, "
    INSERT INTO dosen
    (
        id_user,
        nidn,
        nama_lengkap,
        id_prodi,
        status_dosen,
        pendidikan_terakhir,
        bidang_keahlian,
        no_hp,
        email,
        alamat
    )
    VALUES
    (
        '$id_user',
        '$nidn',
        '$nama_lengkap',
        '$id_prodi',
        '$status_dosen',
        '$pendidikan_terakhir',
        '$bidang_keahlian',
        '$no_hp',
        '$email',
        '$alamat'
    )
");

header("Location: dosen.php");
exit;
?>