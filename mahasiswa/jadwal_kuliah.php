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
        mahasiswa.id_kelas,
        mahasiswa.nama_lengkap,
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
    ORDER BY jk.hari ASC, jk.jam_mulai ASC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Jadwal Kuliah - SATRIA</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="dashboard-layout">

    <?php include "../includes/sidebar_mahasiswa.php"; ?>

    <main class="main-content">

        <div class="top-nav">
            <span>Jadwal Kuliah</span>
            <span><?= $mahasiswa['nama_lengkap']; ?></span>
        </div>

        <h2 class="section-title">Jadwal Kuliah</h2>

        <section class="schedule-box">
            <div class="schedule-detail">
                <p><strong>Nama:</strong> <?= $mahasiswa['nama_lengkap']; ?></p>
                <p><strong>Kelas:</strong> <?= $mahasiswa['kode_kelas'] ?? '-'; ?></p>
            </div>
        </section>

        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Hari</th>
                        <th>Jam</th>
                        <th>Mata Kuliah</th>
                        <th>Dosen</th>
                        <th>Kelas</th>
                        <th>Ruangan</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $no = 1;

                    if (mysqli_num_rows($jadwal_mahasiswa) > 0) {
                        while ($row = mysqli_fetch_assoc($jadwal_mahasiswa)) {
                    ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= $row['hari']; ?></td>
                                <td><?= $row['jam_mulai']; ?> - <?= $row['jam_selesai']; ?></td>
                                <td><?= $row['kode_mk']; ?> - <?= $row['nama_mk']; ?></td>
                                <td><?= $row['nama_dosen']; ?></td>
                                <td><?= $row['kode_kelas']; ?></td>
                                <td><?= $row['ruangan']; ?></td>
                            </tr>
                    <?php
                        }
                    } else {
                    ?>
                        <tr>
                            <td colspan="7">Belum ada jadwal kuliah untuk kelas ini.</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

    </main>

</div>

</body>
</html>