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

$id_mahasiswa = $mahasiswa['id_mahasiswa'];

$data_absensi = mysqli_query($conn, "
    SELECT
        absensi.*,
        jk.hari,
        jk.jam_mulai,
        jk.jam_selesai,
        mk.kode_mk,
        mk.nama_mk,
        d.nama_lengkap AS nama_dosen
    FROM absensi
    JOIN jadwal_kuliah jk
        ON absensi.id_jadwal = jk.id_jadwal
    JOIN dosen_mata_kuliah dmk
        ON jk.id_dosen_mk = dmk.id_dosen_mk
    JOIN mata_kuliah mk
        ON dmk.id_mk = mk.id_mk
    JOIN dosen d
        ON dmk.id_dosen = d.id_dosen
    WHERE absensi.id_mahasiswa = '$id_mahasiswa'
    ORDER BY absensi.tanggal DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Absensi - SATRIA</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="dashboard-layout">

    <?php include "../includes/sidebar_mahasiswa.php"; ?>

    <main class="main-content">

        <div class="top-nav">
            <span>Absensi</span>
            <span><?= $mahasiswa['nama_lengkap']; ?></span>
        </div>

        <h2 class="section-title">Riwayat Absensi Saya</h2>

        <section class="schedule-box">
            <div class="schedule-detail">
                <p><strong>Nama:</strong> <?= $mahasiswa['nama_lengkap']; ?></p>
                <p><strong>NIM:</strong> <?= $mahasiswa['nim']; ?></p>
                <p><strong>Program Studi:</strong> <?= $mahasiswa['program_studi']; ?></p>
            </div>
        </section>

        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Mata Kuliah</th>
                        <th>Dosen</th>
                        <th>Jadwal</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $no = 1;

                    if (mysqli_num_rows($data_absensi) > 0) {
                        while ($row = mysqli_fetch_assoc($data_absensi)) {
                    ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= $row['tanggal']; ?></td>
                                <td><?= $row['kode_mk']; ?> - <?= $row['nama_mk']; ?></td>
                                <td><?= $row['nama_dosen']; ?></td>
                                <td><?= $row['hari']; ?>, <?= $row['jam_mulai']; ?> - <?= $row['jam_selesai']; ?></td>
                                <td><?= $row['status']; ?></td>
                            </tr>
                    <?php
                        }
                    } else {
                    ?>
                        <tr>
                            <td colspan="6">Belum ada data absensi.</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

    </main>

</div>

</body>
</html>