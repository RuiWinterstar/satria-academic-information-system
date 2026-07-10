<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

include "../config/database.php";

$pengumuman = mysqli_query($conn, "
    SELECT * FROM pengumuman 
    WHERE target = 'semua'
    ORDER BY tanggal DESC
    LIMIT 4
");

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - SATRIA</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="dashboard-layout">

    <?php include "../includes/sidebar_admin.php"; ?>

    <main class="main-content">

        <div class="top-nav">
            <span>Dashboard</span>
            <span><?php echo $_SESSION['nama_lengkap']; ?></span>
        </div>

        <section class="welcome-banner">
            <h2>Hai, <?php echo $_SESSION['nama_lengkap']; ?></h2>
            <p>Kelola data akademik kampus seperti mahasiswa, dosen, mata kuliah, jadwal, dan pengumuman.</p>
        </section>

        <h2 class="section-title">Ringkasan Data Akademik</h2>

        <div class="news-grid">
            <div class="news-card">
                <span class="badge">Mahasiswa</span>
                <h3>Data Mahasiswa</h3>
                <p>Kelola data mahasiswa yang terdaftar dalam sistem.</p>
            </div>

            <div class="news-card">
                <span class="badge">Dosen</span>
                <h3>Data Dosen</h3>
                <p>Kelola data dosen dan informasi pengajar.</p>
            </div>

            <div class="news-card">
                <span class="badge">Akademik</span>
                <h3>Mata Kuliah</h3>
                <p>Kelola daftar mata kuliah dan informasi SKS.</p>
            </div>

            <div class="news-card">
                <span class="badge">Jadwal</span>
                <h3>Jadwal Kuliah</h3>
                <p>Atur jadwal perkuliahan berdasarkan kelas, ruang, dan dosen.</p>
            </div>
        </div>

        <h2 class="section-title">Informasi Admin</h2>

        <section class="schedule-box">
            <div class="schedule-detail">
                <p><strong>Status Sistem:</strong> Aktif</p>
                <p><strong>Jumlah Role:</strong> Admin, Dosen, Mahasiswa</p>
                <p><strong>Fitur Utama:</strong> Login multi-role, jadwal, nilai, absensi, KRS, KHS, dan pengumuman.</p>
            </div>
        </section>

    </main>

</div>

</body>
</html>