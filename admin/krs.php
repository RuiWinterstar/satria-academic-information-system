<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$data_kelas = mysqli_query($conn, "
    SELECT kelas.*, prodi.kode_prodi, prodi.nama_prodi
    FROM kelas
    JOIN prodi ON kelas.id_prodi = prodi.id_prodi
    ORDER BY kelas.kode_kelas ASC
");

$data_mk = mysqli_query($conn, "
    SELECT * FROM mata_kuliah
    ORDER BY semester ASC, nama_mk ASC
");

$data_krs = mysqli_query($conn, "
    SELECT
        krs.*,
        mahasiswa.nim,
        mahasiswa.nama_lengkap,
        mk.kode_mk,
        mk.nama_mk
    FROM krs
    JOIN mahasiswa ON krs.id_mahasiswa = mahasiswa.id_mahasiswa
    JOIN mata_kuliah mk ON krs.id_mk = mk.id_mk
    ORDER BY krs.created_at DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>KRS - SATRIA</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="dashboard-layout">

    <?php include "../includes/sidebar_admin.php"; ?>

    <main class="main-content">

        <h2 class="section-title">Atur KRS Mahasiswa</h2>

        <form action="simpan_krs.php" method="POST" class="form-card">

            <div class="form-group">
                <label>Kelas</label>
                <select name="id_kelas" required>
                    <option value="">Pilih Kelas</option>
                    <?php while($kelas = mysqli_fetch_assoc($data_kelas)) { ?>
                        <option value="<?= $kelas['id_kelas']; ?>">
                            <?= $kelas['kode_kelas']; ?> - <?= $kelas['kode_prodi']; ?> <?= $kelas['nama_prodi']; ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-group">
                <label>Mata Kuliah</label>
                <select name="id_mk" required>
                    <option value="">Pilih Mata Kuliah</option>
                    <?php while($mk = mysqli_fetch_assoc($data_mk)) { ?>
                        <option value="<?= $mk['id_mk']; ?>">
                            <?= $mk['kode_mk']; ?> - <?= $mk['nama_mk']; ?> | Semester <?= $mk['semester']; ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Tahun Akademik</label>
                    <input type="text" name="tahun_akademik" value="2025/2026" required>
                </div>

                <div class="form-group">
                    <label>Semester Akademik</label>
                    <select name="semester_akademik" required>
                        <option value="Ganjil">Ganjil</option>
                        <option value="Genap">Genap</option>
                    </select>
                </div>
            </div>

            <button type="submit" class="btn-primary">Tambahkan ke KRS</button>

        </form>

        <h2 class="section-title">Daftar KRS</h2>

        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIM</th>
                        <th>Mahasiswa</th>
                        <th>Mata Kuliah</th>
                        <th>Tahun Akademik</th>
                        <th>Semester</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    <?php $no = 1; while($row = mysqli_fetch_assoc($data_krs)) { ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $row['nim']; ?></td>
                            <td><?= $row['nama_lengkap']; ?></td>
                            <td><?= $row['kode_mk']; ?> - <?= $row['nama_mk']; ?></td>
                            <td><?= $row['tahun_akademik']; ?></td>
                            <td><?= $row['semester_akademik']; ?></td>
                            <td><?= $row['status']; ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

    </main>

</div>

</body>
</html>