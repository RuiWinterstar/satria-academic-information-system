<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$data_mahasiswa = mysqli_query($conn, "
    SELECT 
        mahasiswa.*,
        prodi.kode_prodi,
        prodi.nama_prodi,
        kelas.kode_kelas
    FROM mahasiswa
    LEFT JOIN prodi ON mahasiswa.id_prodi = prodi.id_prodi
    LEFT JOIN kelas ON mahasiswa.id_kelas = kelas.id_kelas
    ORDER BY mahasiswa.nama_lengkap ASC
");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Data Mahasiswa</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="dashboard-layout">

    <?php include "../includes/sidebar_admin.php"; ?>

    <main class="main-content">

        <div class="page-header">
            <h2 class="section-title">Data Mahasiswa</h2>
        </div>

        <div class="page-actions">
            <a href="tambah_mahasiswa.php" class="btn-primary">Tambah Mahasiswa</a>
        </div>

        <div class="table-wrapper">

            <table class="data-table">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th>Program Studi</th>
                        <th>Semester</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                <?php
                $no = 1;

                while($row = mysqli_fetch_assoc($data_mahasiswa)){
                ?>

                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $row['nim']; ?></td>
                        <td><?= $row['nama_lengkap']; ?></td>
                        <td><?= $row['kode_kelas'] ?? '-'; ?></td>
                        <td><?= $row['kode_prodi']; ?> - <?= $row['nama_prodi']; ?></td>
                        <td><?= $row['semester']; ?></td>
                        <td>
                            <a href="edit_mahasiswa.php?id=<?= $row['id_mahasiswa']; ?>" class="btn-edit">Edit</a>
                            <a href="hapus_mahasiswa.php?id=<?= $row['id_mahasiswa']; ?>" 
                            class="btn-delete"
                            onclick="return confirm('Yakin mau hapus data mahasiswa ini?')">
                            Hapus
                            </a>
                        </td>
                    </tr>

                <?php } ?>

                </tbody>

            </table>
        </div>
    </main>

</div>

</body>
</html>