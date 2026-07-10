<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$data_prodi = mysqli_query($conn,"
    SELECT *
    FROM prodi
    ORDER BY nama_prodi ASC
");

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Tambah Mahasiswa</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="dashboard-layout">

    <?php include "../includes/sidebar_admin.php"; ?>

    <main class="main-content">

        <h2 class="section-title">Tambah Mahasiswa</h2>

        <form action="simpan_mahasiswa.php" method="POST" class="form-card">

            <div class="form-row">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="text" name="password" required>
                </div>
            </div>

            <div class="form-group">
                <label>NIM</label>
                <input type="text" name="nim" required>
            </div>

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama_lengkap" required>
            </div>

            <div class="form-row">
               <div class="form-group">
                    <label>Program Studi</label>

    
                    <select name="id_prodi" required>

                        <option value="">
                            Pilih Program Studi
                        </option>

                        <?php while($prodi = mysqli_fetch_assoc($data_prodi)) { ?>

                            <option value="<?= $prodi['id_prodi']; ?>">

                                <?= $prodi['kode_prodi']; ?>
                                -
                                <?= $prodi['nama_prodi']; ?>

                            </option>

                        <?php } ?>

                    </select>
                </div>

                <div class="form-group">
                    <label>Kelas</label>
                    <select name="id_kelas" required>
                        <option value="">Pilih Kelas</option>
                        <?php
                        $data_kelas = mysqli_query($conn, "
                            SELECT 
                                kelas.*,
                                prodi.nama_prodi,
                                prodi.kode_prodi
                            FROM kelas
                            JOIN prodi ON kelas.id_prodi = prodi.id_prodi
                            ORDER BY kelas.kode_kelas ASC
                        ");
                        while ($kelas = mysqli_fetch_assoc($data_kelas)) { ?>
                            <option value="<?= $kelas['id_kelas']; ?>">
                               <?= $kelas['kode_kelas']; ?> - <?= $kelas['kode_prodi']; ?> <?= $kelas['nama_prodi']; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Semester</label>
                <input type="number" name="semester" min="1" max="14" required>
            </div>

            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat" rows="4"></textarea>
            </div>

            <div class="form-group">
                <label>No HP</label>
                <input type="text" name="no_hp">
            </div>

            <button type="submit" class="btn-primary">Simpan Mahasiswa</button>

        </form>

    </main>

</div>

</body>
</html>