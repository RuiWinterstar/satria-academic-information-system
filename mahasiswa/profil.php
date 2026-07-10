<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'mahasiswa') {
    header("Location: ../auth/login.php");
    exit;
}

$id_user = $_SESSION['id_user'];

$q = mysqli_query($conn, "
    SELECT 
        m.*,
        u.username,
        p.kode_prodi,
        p.nama_prodi,
        k.kode_kelas
    FROM mahasiswa m
    JOIN users u ON m.id_user = u.id_user
    LEFT JOIN prodi p ON m.id_prodi = p.id_prodi
    LEFT JOIN kelas k ON m.id_kelas = k.id_kelas
    WHERE m.id_user = '$id_user'
");

$data = mysqli_fetch_assoc($q);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Mahasiswa - SATRIA</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="dashboard-layout">
    <?php include "../includes/sidebar_mahasiswa.php"; ?>

    <main class="main-content">

        <div class="top-nav">
            <span>Profil</span>
            <span><?= $data['nama_lengkap']; ?></span>
        </div>

        <h2 class="section-title">Profil Mahasiswa</h2>

        <section class="profile-card">

            <div class="profile-header">
                <div class="profile-avatar">
                    <?= strtoupper(substr($data['nama_lengkap'], 0, 1)); ?>
                </div>

                <div>
                    <h3><?= $data['nama_lengkap']; ?></h3>
                    <p>Mahasiswa SATRIA</p>
                </div>
            </div>

            <div class="profile-grid">

                <div class="profile-item">
                    <span>NIM</span>
                    <strong><?= $data['nim']; ?></strong>
                </div>

                <div class="profile-item">
                    <span>Program Studi</span>
                    <strong><?= $data['nama_prodi']; ?></strong>
                </div>

                <div class="profile-item">
                    <span>Semester</span>
                    <strong><?= $data['semester']; ?></strong>
                </div>

                <div class="profile-item">
                    <span>Kelas</span>
                    <strong><?= $data['kode_kelas']; ?></strong>
                </div>

                <div class="profile-item">
                    <span>No HP</span>
                    <strong><?= $data['no_hp']; ?></strong>
                </div>

                <div class="profile-item">
                    <span>Username</span>
                    <strong><?= $data['username']; ?></strong>
                </div>

            </div>

        </section>

    </main>
</div>

</body>
</html>