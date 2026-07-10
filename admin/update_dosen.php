<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$id_dosen = $_POST['id_dosen'];
$id_user = $_POST['id_user'];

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
    UPDATE users SET
        username = '$username',
        password = '$password',
        nama_lengkap = '$nama_lengkap'
    WHERE id_user = '$id_user'
");

mysqli_query($conn, "
    UPDATE dosen SET
        nidn = '$nidn',
        nama_lengkap = '$nama_lengkap',
        id_prodi = '$id_prodi',
        status_dosen = '$status_dosen',
        pendidikan_terakhir = '$pendidikan_terakhir',
        bidang_keahlian = '$bidang_keahlian',
        no_hp = '$no_hp',
        email = '$email',
        alamat = '$alamat'
    WHERE id_dosen = '$id_dosen'
");

header("Location: dosen.php");
exit;
?>