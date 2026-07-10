<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'dosen') {
    header("Location: ../auth/login.php");
    exit;
}

$id_user = $_SESSION['id_user'];

$q = mysqli_query($conn, "
    SELECT 
        d.*,
        u.username,
        p.kode_prodi,
        p.nama_prodi
    FROM dosen d
    JOIN users u ON d.id_user = u.id_user
    LEFT JOIN prodi p ON d.id_prodi = p.id_prodi
    WHERE d.id_user = '$id_user'
");

$data = mysqli_fetch_assoc($q);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Dosen - SATRIA</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="dashboard-layout">
    <?php include "../includes/sidebar_dosen.php"; ?>

    <main class="main-content">

        <div class="top-nav">
            <span>Profil</span>
            <span><?= $data['nama_lengkap']; ?></span>
        </div>

        <h2 class="section-title">Profil Dosen</h2>

        <section class="profile-card">

            <div class="profile-header">
                <div class="profile-avatar">
                    <?= strtoupper(substr($data['nama_lengkap'], 0, 1)); ?>
                </div>

                <div>
                    <h3><?= $data['nama_lengkap']; ?></h3>
                    <p>Dosen SATRIA</p>
                </div>
            </div>

            <div class="profile-grid">

                <div class="profile-item">
                    <span>NIDN</span>
                    <strong><?= $data['nidn']; ?></strong>
                </div>

                <div class="profile-item">
                    <span>Program Studi</span>
                    <strong><?= $data['nama_prodi']; ?></strong>
                </div>

                <div class="profile-item">
                    <span>Status Dosen</span>
                    <strong><?= $data['status_dosen']; ?></strong>
                </div>

                <div class="profile-item">
                    <span>Pendidikan</span>
                    <strong><?= $data['pendidikan_terakhir']; ?></strong>
                </div>

                <div class="profile-item">
                    <span>Bidang Keahlian</span>
                    <strong><?= $data['bidang_keahlian']; ?></strong>
                </div>

                <div class="profile-item">
                    <span>Email</span>
                    <strong><?= $data['email']; ?></strong>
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