<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'mahasiswa') {
    header("Location: ../auth/login.php");
    exit;
}

$id_user = $_SESSION['id_user'];

$data_mahasiswa = mysqli_query($conn, "
    SELECT 
        mahasiswa.*,
        kelas.kode_kelas
    FROM mahasiswa
    LEFT JOIN kelas ON mahasiswa.id_kelas = kelas.id_kelas
    WHERE mahasiswa.id_user = '$id_user'
");

$mahasiswa = mysqli_fetch_assoc($data_mahasiswa);

if (!$mahasiswa) {
    echo "Data mahasiswa untuk akun ini belum terdaftar.";
    exit;
}

$id_kelas = $mahasiswa['id_kelas'];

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

$jadwal_mahasiswa = mysqli_query($conn, "
    SELECT
        jk.*,
        mk.kode_mk,
        mk.nama_mk,
        d.nama_lengkap AS nama_dosen,
        k.kode_kelas
    FROM jadwal_kuliah jk
    JOIN dosen_mata_kuliah dmk ON jk.id_dosen_mk = dmk.id_dosen_mk
    JOIN mata_kuliah mk ON dmk.id_mk = mk.id_mk
    JOIN dosen d ON dmk.id_dosen = d.id_dosen
    LEFT JOIN kelas k ON dmk.id_kelas = k.id_kelas
    WHERE dmk.id_kelas = '$id_kelas'
    AND jk.hari = '$hari_ini'
    ORDER BY jk.jam_mulai ASC
");

$pengumuman = mysqli_query($conn, "
    SELECT * FROM pengumuman 
    WHERE target = 'semua' OR target = 'mahasiswa'
    ORDER BY tanggal DESC
    LIMIT 4
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Mahasiswa - SATRIA</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="dashboard-layout">

    <?php include "../includes/sidebar_mahasiswa.php"; ?>

    <main class="main-content">

        <div class="top-nav">
            <span>Dashboard</span>
            <span><?= $mahasiswa['nama_lengkap']; ?></span>
        </div>

        <section class="welcome-banner">
            <h2>Hai, <?= $mahasiswa['nama_lengkap']; ?></h2>
            <p>Hari ini kamu memiliki jadwal perkuliahan. Tetap semangat dan pastikan hadir tepat waktu.</p>
        </section>

        <h2 class="section-title">Jadwal Perkuliahan Hari Ini (<?= $hari_ini; ?>)</h2>

        <?php if (mysqli_num_rows($jadwal_mahasiswa) > 0) { ?>

            <?php while ($row = mysqli_fetch_assoc($jadwal_mahasiswa)) { ?>
                <section class="schedule-box">
                    <div class="schedule-detail">
                        <p><strong>Mata Kuliah:</strong> <?= $row['kode_mk']; ?> - <?= $row['nama_mk']; ?></p>
                        <p><strong>Jam:</strong> <?= $row['jam_mulai']; ?> s/d <?= $row['jam_selesai']; ?></p>
                        <p><strong>Ruang:</strong> <?= $row['ruangan']; ?></p>
                        <p><strong>Dosen:</strong> <?= $row['nama_dosen']; ?></p>
                        <p><strong>Kelas:</strong> <?= $row['kode_kelas']; ?></p>
                        <p><strong>Hari:</strong> <?= $row['hari']; ?></p>
                    </div>
                </section>
            <?php } ?>

        <?php } else { ?>

            <section class="schedule-box">
                <div class="schedule-detail">
                    <p>Belum ada jadwal perkuliahan hari ini.</p>
                </div>
            </section>

        <?php } ?>

        <h2 class="section-title">Pengumuman Terbaru</h2>

        <div class="news-grid">
            <?php if (mysqli_num_rows($pengumuman) > 0) { ?>

                <?php while ($row = mysqli_fetch_assoc($pengumuman)) { ?>
                    <div class="news-card">
                        <span class="badge"><?= $row['kategori']; ?></span>
                        <h3><?= $row['judul']; ?></h3>
                        <p><?= substr(strip_tags($row['isi']), 0, 120); ?>...</p>

                        <a href="detail_pengumuman.php?id=<?= $row['id_pengumuman']; ?>" class="btn-primary">
                            Baca Selengkapnya
                        </a>
                    </div>
                <?php } ?>

            <?php } else { ?>

                <div class="news-card">
                    <h3>Belum ada pengumuman.</h3>
                    <p>Belum ada pengumuman terbaru untuk saat ini.</p>
                </div>

            <?php } ?>
        </div>

    </main>

</div>

</body>
</html>