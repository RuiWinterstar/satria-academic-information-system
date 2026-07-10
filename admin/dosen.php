<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$data_dosen = mysqli_query($conn, "
    SELECT
        dosen.*,
        prodi.kode_prodi,
        prodi.nama_prodi
    FROM dosen
    LEFT JOIN prodi ON dosen.id_prodi = prodi.id_prodi
    ORDER BY dosen.nama_lengkap ASC
");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Data Dosen</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="dashboard-layout">

    <?php include "../includes/sidebar_admin.php"; ?>

    <main class="main-content">

        <div class="page-header">
            <h2 class="section-title">Data Dosen</h2>
        </div>

        <div class="page-actions">
            <a href="tambah_dosen.php" class="btn-primary">Tambah Dosen</a>
        </div>

        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIDN</th>
                        <th>Nama</th>
                        <th>Program Studi</th>
                        <th>No HP</th>
                        <th>Email</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $no = 1;
                    while($row = mysqli_fetch_assoc($data_dosen)){
                    ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $row['nidn']; ?></td>
                            <td><?= $row['nama_lengkap']; ?></td>
                            <td><?= $row['kode_prodi']; ?> - <?= $row['nama_prodi']; ?></td>
                            <td><?= $row['no_hp']; ?></td>
                            <td><?= $row['email']; ?></td>
                            <td>
                                <a href="edit_dosen.php?id=<?= $row['id_dosen']; ?>" class="btn-edit">Edit</a>
                                <a href="hapus_dosen.php?id=<?= $row['id_dosen']; ?>" 
                                class="btn-delete"
                                onclick="return confirm('Yakin mau hapus data dosen ini?')">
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