<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$id_user = $_SESSION['id_user'];

$q = mysqli_query($conn, "
    SELECT *
    FROM users
    WHERE id_user = '$id_user'
");

$data = mysqli_fetch_assoc($q);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Admin - SATRIA</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="dashboard-layout">
    <?php include "../includes/sidebar_admin.php"; ?>

    <main class="main-content">

        <div class="top-nav">
            <span>Profil</span>
            <span><?= $_SESSION['nama_lengkap']; ?></span>
        </div>

        <h2 class="section-title">Profil Admin</h2>

        <section class="profile-card">

            <div class="profile-header">
                <div class="profile-avatar">
                    <?= strtoupper(substr($data['nama_lengkap'], 0, 1)); ?>
                </div>

                <div>
                    <h3><?= $data['nama_lengkap']; ?></h3>
                    <p>Admin Akademik SATRIA</p>
                </div>
            </div>

            <div class="profile-grid">

                <div class="profile-item">
                    <span>Username</span>
                    <strong><?= $data['username']; ?></strong>
                </div>

                <div class="profile-item">
                    <span>Nama Lengkap</span>
                    <strong><?= $data['nama_lengkap']; ?></strong>
                </div>

                <div class="profile-item">
                    <span>Role</span>
                    <strong><?= ucfirst($data['role']); ?></strong>
                </div>

            </div>

        </section>

    </main>
</div>

</body>
</html>