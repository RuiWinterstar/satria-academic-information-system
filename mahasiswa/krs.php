<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'mahasiswa') {
    header("Location: ../auth/login.php");
    exit;
}

$id_user = $_SESSION['id_user'];

$q_mahasiswa = mysqli_query($conn, "
    SELECT mahasiswa.*, prodi.kode_prodi, prodi.nama_prodi, kelas.kode_kelas
    FROM mahasiswa
    LEFT JOIN prodi ON mahasiswa.id_prodi = prodi.id_prodi
    LEFT JOIN kelas ON mahasiswa.id_kelas = kelas.id_kelas
    WHERE mahasiswa.id_user = '$id_user'
");

$mahasiswa = mysqli_fetch_assoc($q_mahasiswa);

$id_mahasiswa = $mahasiswa['id_mahasiswa'];

$data_krs = mysqli_query($conn, "
    SELECT
        krs.*,
        mk.kode_mk,
        mk.nama_mk,
        mk.sks_teori,
        mk.sks_praktik,
        mk.semester
    FROM krs
    JOIN mata_kuliah mk ON krs.id_mk = mk.id_mk
    WHERE krs.id_mahasiswa = '$id_mahasiswa'
    ORDER BY mk.semester ASC, mk.nama_mk ASC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>KRS - SATRIA</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="dashboard-layout">

    <?php include "../includes/sidebar_mahasiswa.php"; ?>

    <main class="main-content">

        <div class="top-nav">
            <span>KRS</span>
            <span><?= $mahasiswa['nama_lengkap']; ?></span>
        </div>

        <h2 class="section-title">Kartu Rencana Studi</h2>

        <section class="schedule-box">
            <div class="schedule-detail">
                <p><strong>Nama:</strong> <?= $mahasiswa['nama_lengkap']; ?></p>
                <p><strong>NIM:</strong> <?= $mahasiswa['nim']; ?></p>
                <p><strong>Program Studi:</strong> <?= $mahasiswa['kode_prodi']; ?> - <?= $mahasiswa['nama_prodi']; ?></p>
                <p><strong>Kelas:</strong> <?= $mahasiswa['kode_kelas']; ?></p>
            </div>
        </section>

        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode MK</th>
                        <th>Mata Kuliah</th>
                        <th>Semester MK</th>
                        <th>SKS</th>
                        <th>Tahun Akademik</th>
                        <th>Semester Akademik</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $no = 1;
                    if (mysqli_num_rows($data_krs) > 0) {
                        while($row = mysqli_fetch_assoc($data_krs)) {
                            $total_sks = $row['sks_teori'] + $row['sks_praktik'];
                    ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= $row['kode_mk']; ?></td>
                                <td><?= $row['nama_mk']; ?></td>
                                <td><?= $row['semester']; ?></td>
                                <td><?= $total_sks; ?></td>
                                <td><?= $row['tahun_akademik']; ?></td>
                                <td><?= $row['semester_akademik']; ?></td>
                                <td><?= $row['status']; ?></td>
                            </tr>
                    <?php
                        }
                    } else {
                    ?>
                        <tr>
                            <td colspan="8">Belum ada data KRS.</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

    </main>

</div>

</body>
</html>