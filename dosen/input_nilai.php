<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'dosen') {
    header("Location: ../auth/login.php");
    exit;
}

$id_mahasiswa = $_GET['id_mahasiswa'];
$id_mk = $_GET['id_mk'];
$id_dosen = $_GET['id_dosen'];

$q_mhs = mysqli_query($conn, "
    SELECT * FROM mahasiswa
    WHERE id_mahasiswa = '$id_mahasiswa'
");

$mahasiswa = mysqli_fetch_assoc($q_mhs);

$q_mk = mysqli_query($conn, "
    SELECT * FROM mata_kuliah
    WHERE id_mk = '$id_mk'
");

$mk = mysqli_fetch_assoc($q_mk);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Input Nilai - SATRIA</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="dashboard-layout">

    <?php include "../includes/sidebar_dosen.php"; ?>

    <main class="main-content">

        <div class="top-nav">
            <span>Input Nilai Mahasiswa</span>
            <span><?= $_SESSION['nama_lengkap']; ?></span>
        </div>

        <h2 class="section-title">Input Nilai</h2>

        <section class="schedule-box">
            <div class="schedule-detail">
                <p><strong>Mahasiswa:</strong> <?= $mahasiswa['nama_lengkap']; ?></p>
                <p><strong>NIM:</strong> <?= $mahasiswa['nim']; ?></p>
                <p><strong>Mata Kuliah:</strong> <?= $mk['kode_mk']; ?> - <?= $mk['nama_mk']; ?></p>
            </div>
        </section>

        <form action="simpan_nilai.php" method="POST" class="form-card">

            <input type="hidden" name="id_mahasiswa" value="<?= $id_mahasiswa; ?>">
            <input type="hidden" name="id_mk" value="<?= $id_mk; ?>">
            <input type="hidden" name="id_dosen" value="<?= $id_dosen; ?>">

            <div class="form-row">
                <div class="form-group">
                    <label>Nilai Tugas</label>
                    <input type="number" name="tugas" min="0" max="100" required>
                </div>

                <div class="form-group">
                    <label>Nilai Partisipasi</label>
                    <input type="number" name="partisipasi" min="0" max="100" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Nilai Project</label>
                    <input type="number" name="project" min="0" max="100" required>
                </div>

                <div class="form-group">
                    <label>Nilai UTS</label>
                    <input type="number" name="uts" min="0" max="100" required>
                </div>
            </div>

            <div class="form-group">
                <label>Nilai UAS</label>
                <input type="number" name="uas" min="0" max="100" required>
            </div>

            <button type="submit" class="btn-primary">Simpan Nilai</button>

        </form>

    </main>

</div>

</body>
</html>