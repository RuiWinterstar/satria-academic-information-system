<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'mahasiswa') {
    header("Location: ../auth/login.php");
    exit;
}

$id_user = $_SESSION['id_user'];

$q_mahasiswa = mysqli_query($conn, "
    SELECT *
    FROM mahasiswa
    WHERE id_user = '$id_user'
");

$mahasiswa = mysqli_fetch_assoc($q_mahasiswa);

if (!$mahasiswa) {
    echo "Data mahasiswa untuk akun ini belum terdaftar.";
    exit;
}

$id_kelas = $mahasiswa['id_kelas'];

$data_ujian = mysqli_query($conn, "
    SELECT
        ju.*,
        mk.kode_mk,
        mk.nama_mk,
        k.kode_kelas
    FROM jadwal_ujian ju
    JOIN mata_kuliah mk ON ju.id_mk = mk.id_mk
    JOIN kelas k ON ju.id_kelas = k.id_kelas
    WHERE ju.id_kelas = '$id_kelas'
    ORDER BY ju.tanggal ASC, ju.jam_mulai ASC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Jadwal Ujian - SATRIA</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="dashboard-layout">

    <?php include "../includes/sidebar_mahasiswa.php"; ?>

    <main class="main-content">

        <div class="top-nav">
            <span>Jadwal Ujian</span>
            <span><?= $mahasiswa['nama_lengkap']; ?></span>
        </div>

        <h2 class="section-title">Jadwal Ujian Saya</h2>

        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Jenis</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Mata Kuliah</th>
                        <th>Kelas</th>
                        <th>Ruangan</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $no = 1;

                    if (mysqli_num_rows($data_ujian) > 0) {
                        while($row = mysqli_fetch_assoc($data_ujian)) {
                    ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= $row['jenis_ujian']; ?></td>
                                <td><?= $row['tanggal']; ?></td>
                                <td><?= $row['jam_mulai']; ?> - <?= $row['jam_selesai']; ?></td>
                                <td><?= $row['kode_mk']; ?> - <?= $row['nama_mk']; ?></td>
                                <td><?= $row['kode_kelas']; ?></td>
                                <td><?= $row['ruangan']; ?></td>
                            </tr>
                    <?php
                        }
                    } else {
                    ?>
                        <tr>
                            <td colspan="7">Belum ada jadwal ujian.</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

    </main>

</div>

</body>
</html>