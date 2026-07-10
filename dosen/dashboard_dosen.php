<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'dosen') {
    header("Location: ../auth/login.php");
    exit;
}

include "../config/database.php";

$id_user = $_SESSION['id_user'];

$data_dosen = mysqli_query($conn, "
    SELECT id_dosen
    FROM dosen
    WHERE id_user = '$id_user'
");

$dosen = mysqli_fetch_assoc($data_dosen);
$id_dosen = $dosen['id_dosen'];

$hari_inggris = date('l');

$daftar_hari = [
    'Monday' => 'Senin',
    'Tuesday' => 'Selasa',
    'Wednesday' => 'Rabu',
    'Thursday' => 'Kamis',
    'Friday' => 'Jumat',
    'Saturday' => 'Sabtu',
    'Sunday' => 'Minggu'
];

$hari_ini = $daftar_hari[$hari_inggris];

$jadwal_dosen = mysqli_query($conn, "
    SELECT
        jk.*,
        mk.kode_mk,
        mk.nama_mk,
        k.kode_kelas
    FROM jadwal_kuliah jk
    JOIN dosen_mata_kuliah dmk ON jk.id_dosen_mk = dmk.id_dosen_mk
    JOIN mata_kuliah mk ON dmk.id_mk = mk.id_mk
    LEFT JOIN kelas k ON dmk.id_kelas = k.id_kelas
    WHERE dmk.id_dosen = '$id_dosen'
    AND jk.hari = '$hari_ini'
    ORDER BY jk.jam_mulai ASC
");

$pengumuman = mysqli_query($conn, "
    SELECT * FROM pengumuman 
    WHERE target = 'semua' OR target = 'dosen'
    ORDER BY tanggal DESC
    LIMIT 4
");

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Dosen - SATRIA</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="dashboard-layout">

    <?php include "../includes/sidebar_dosen.php"; ?>

    <main class="main-content">

        <div class="top-nav">
            <span>Dashboard</span>
            <span><?php echo $_SESSION['nama_lengkap']; ?></span>
        </div>

        <section class="welcome-banner">
            <h2>Hai, <?php echo $_SESSION['nama_lengkap']; ?></h2>
            <p>Kelola jadwal mengajar, absensi, dan nilai mahasiswa melalui dashboard dosen.</p>
        </section>

        <h2 class="section-title">Jadwal Mengajar Hari Ini (<?= $hari_ini; ?>)</h2>

        <?php if (mysqli_num_rows($jadwal_dosen) > 0) { ?>

        <?php while ($row = mysqli_fetch_assoc($jadwal_dosen)) { ?>
            <section class="schedule-box">
                <div class="schedule-detail">
                    <p><strong>Mata Kuliah:</strong> <?= $row['kode_mk']; ?> - <?= $row['nama_mk']; ?></p>
                    <p><strong>Jam:</strong> <?= $row['jam_mulai']; ?> s/d <?= $row['jam_selesai']; ?></p>
                    <p><strong>Ruang:</strong> <?= $row['ruangan']; ?></p>
                    <p><strong>Kelas:</strong> <?= $row['kode_kelas']; ?></p>
                    <p><strong>Hari:</strong> <?= $row['hari']; ?></p>
                </div>
            </section>
        <?php } ?>

        <?php } else { ?>

            <section class="schedule-box">
                <div class="schedule-detail">
                    <p>Belum ada jadwal mengajar.</p>
                </div>
            </section>

        <?php } ?>

        <h2 class="section-title">Menu Dosen</h2>

        <div class="news-grid">
            <div class="news-card">
                <span class="badge">Absensi</span>
                <h3>Input Absensi</h3>
                <p>Catat kehadiran mahasiswa pada perkuliahan hari ini.</p>
            </div>

            <div class="news-card">
                <span class="badge">Nilai</span>
                <h3>Input Nilai</h3>
                <p>Masukkan nilai tugas, UTS, UAS, dan komponen penilaian lainnya.</p>
            </div>
        </div>

    </main>

</div>

</body>
</html>