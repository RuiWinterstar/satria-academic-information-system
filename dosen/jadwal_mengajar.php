<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'dosen') {
    header("Location: ../auth/login.php");
    exit;
}

$id_user = $_SESSION['id_user'];

$data_dosen = mysqli_query($conn, "
    SELECT id_dosen
    FROM dosen
    WHERE id_user = '$id_user'
");

$dosen = mysqli_fetch_assoc($data_dosen);

if (!$dosen) {
    echo "Data dosen untuk akun ini belum terdaftar.";
    exit;
}

$id_dosen = $dosen['id_dosen'];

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
    ORDER BY jk.hari ASC, jk.jam_mulai ASC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Jadwal Mengajar - SATRIA</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <div class="dashboard-layout">

        <?php include "../includes/sidebar_dosen.php"; ?>

        <main class="main-content">

            <div class="top-nav">
                <span>Jadwal Mengajar</span>
                <span><?= $_SESSION['nama_lengkap']; ?></span>
            </div>

            <h2 class="section-title">Jadwal Mengajar</h2>

            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Hari</th>
                            <th>Jam</th>
                            <th>Mata Kuliah</th>
                            <th>Kelas</th>
                            <th>Ruangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($jadwal_dosen)) {
                        ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= $row['hari']; ?></td>
                                <td><?= $row['jam_mulai']; ?> - <?= $row['jam_selesai']; ?></td>
                                <td><?= $row['kode_mk']; ?> - <?= $row['nama_mk']; ?></td>
                                <td><?= $row['kode_kelas']; ?></td>
                                <td><?= $row['ruangan']; ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

        </main>

    </div>
</body>
</html>