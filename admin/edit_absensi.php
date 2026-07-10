<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$id_absensi = $_GET['id'];

$query = mysqli_query($conn, "
    SELECT
        absensi.*,
        mahasiswa.nim,
        mahasiswa.nama_lengkap
    FROM absensi
    JOIN mahasiswa
        ON absensi.id_mahasiswa = mahasiswa.id_mahasiswa
    WHERE absensi.id_absensi = '$id_absensi'
");

$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Absensi - SATRIA</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="dashboard-layout">

    <?php include "../includes/sidebar_admin.php"; ?>

    <main class="main-content">

        <div class="top-nav">
            <span>Edit Absensi</span>
            <span><?= $_SESSION['nama_lengkap']; ?></span>
        </div>

        <h2 class="section-title">Edit Absensi Mahasiswa</h2>

        <section class="schedule-box">
            <div class="schedule-detail">
                <p><strong>Nama:</strong> <?= $data['nama_lengkap']; ?></p>
                <p><strong>NIM:</strong> <?= $data['nim']; ?></p>
                <p><strong>Tanggal:</strong> <?= $data['tanggal']; ?></p>
            </div>
        </section>

        <form action="update_absensi.php" method="POST" class="form-card">

            <input type="hidden" name="id_absensi" value="<?= $data['id_absensi']; ?>">

            <div class="form-group">
                <label>Status Absensi</label>
                <select name="status" required>
                    <option value="Hadir" <?= ($data['status'] == 'Hadir') ? 'selected' : ''; ?>>Hadir</option>
                    <option value="Izin" <?= ($data['status'] == 'Izin') ? 'selected' : ''; ?>>Izin</option>
                    <option value="Sakit" <?= ($data['status'] == 'Sakit') ? 'selected' : ''; ?>>Sakit</option>
                    <option value="Alpha" <?= ($data['status'] == 'Alpha') ? 'selected' : ''; ?>>Alpha</option>
                </select>
            </div>

            <button type="submit" class="btn-primary">Update Absensi</button>

        </form>

    </main>

</div>

</body>
</html>