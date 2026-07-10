<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$id = $_POST['id_pengumuman'];
$judul = $_POST['judul'];
$kategori = $_POST['kategori'];
$target = $_POST['target'];
$isi = $_POST['isi'];

$query = mysqli_query($conn, "
    UPDATE pengumuman
    SET
        judul = '$judul',
        kategori = '$kategori',
        target = '$target',
        isi = '$isi'
    WHERE id_pengumuman = '$id'
");

if ($query) {
    header("Location: pengumuman.php");
} else {
    echo "Gagal mengupdate pengumuman.";
}
?>