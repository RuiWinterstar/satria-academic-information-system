<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$id = $_GET['id'];

$query = mysqli_query($conn, "DELETE FROM pengumuman WHERE id_pengumuman = '$id'");

if ($query) {
    header("Location: pengumuman.php");
} else {
    echo "Gagal menghapus pengumuman.";
}
?>