<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'mahasiswa') {
    header("Location: ../auth/login.php");
    exit;
}

$id = $_GET['id'];

$query = mysqli_query($conn, "
    SELECT * FROM pengumuman
    WHERE id_pengumuman = '$id'
");

$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $data['judul']; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="dashboard-layout">

    <?php include "../includes/sidebar_mahasiswa.php"; ?>

    <main class="main-content">

        <div class="top-nav">
            <span>Detail Pengumuman</span>
            <span><?= $_SESSION['nama_lengkap']; ?></span>
        </div>

        <section class="content-card">
            <span class="badge"><?= $data['kategori']; ?></span>

            <h1><?= $data['judul']; ?></h1>

            <p class="muted-date">Tanggal: <?= $data['tanggal']; ?></p>

            <hr>

            <?php
            $isi = $data['isi'];

            $isi = preg_replace('/\*_(.*?)_\*/s', '<strong><em>$1</em></strong>', $isi);
            $isi = preg_replace('/_\*(.*?)\*_/s', '<strong><em>$1</em></strong>', $isi);
            $isi = preg_replace('/\*(.*?)\*/s', '<strong>$1</strong>', $isi);
            $isi = preg_replace('/_(.*?)_/s', '<em>$1</em>', $isi);
            ?>

            <div class="announcement-body">
                <?= nl2br($isi); ?>
            </div>

            <a href="dashboard_mahasiswa.php" class="btn-detail">Kembali</a>
        </section>

    </main>

</div>

</body>
</html>