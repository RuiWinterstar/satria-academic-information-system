<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$data_mk = mysqli_query($conn, "
    SELECT 
        mk.*,
        GROUP_CONCAT(CONCAT(p.kode_prodi, ' - ', p.nama_prodi) SEPARATOR ', ') AS daftar_prodi
    FROM mata_kuliah mk
    LEFT JOIN mata_kuliah_prodi mkp ON mk.id_mk = mkp.id_mk
    LEFT JOIN prodi p ON mkp.id_prodi = p.id_prodi
    GROUP BY mk.id_mk
    ORDER BY mk.semester ASC, mk.nama_mk ASC
");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Data Mata Kuliah</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="dashboard-layout">

    <?php include "../includes/sidebar_admin.php"; ?>

    <main class="main-content">

        <div class="page-header">
            <h2 class="section-title">Data Mata Kuliah</h2>
        </div>

        <div class="page-actions">
            <a href="tambah_mata_kuliah.php" class="btn-primary">Tambah Mata Kuliah</a>
        </div>

        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode MK</th>
                        <th>Nama MK</th>
                        <th>Program Studi</th>
                        <th>SKS Teori</th>
                        <th>SKS Praktik</th>
                        <th>Total SKS</th>
                        <th>Semester</th>
                        <th>Jenis</th>
                        <th>Konsentrasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $no = 1;
                    while($row = mysqli_fetch_assoc($data_mk)){
                    ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $row['kode_mk']; ?></td>
                            <td><?= $row['nama_mk']; ?></td>
                            <td><?= $row['daftar_prodi'] ?? '-'; ?></td>
                            <td><?= $row['sks_teori']; ?></td>
                            <td><?= $row['sks_praktik']; ?></td>
                            <td><?= $row['sks_teori'] + $row['sks_praktik']; ?></td>
                            <td><?= $row['semester']; ?></td>
                            <td><?= $row['jenis_mk']; ?></td>
                            <td><?= $row['konsentrasi']; ?></td>
                            <td>
                                <a href="edit_mata_kuliah.php?id=<?= $row['id_mk']; ?>" class="btn-edit">Edit</a>
                                <a href="hapus_mata_kuliah.php?id=<?= $row['id_mk']; ?>" class="btn-delete" onclick="return confirm('Apakah Anda yakin ingin menghapus mata kuliah ini?')">Hapus</a>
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