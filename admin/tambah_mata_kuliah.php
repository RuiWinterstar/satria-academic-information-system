<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$data_prodi = mysqli_query($conn, "
    SELECT *
    FROM prodi
    ORDER BY nama_prodi ASC
");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Tambah Mata Kuliah</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="dashboard-layout">

    <?php include "../includes/sidebar_admin.php"; ?>

    <main class="main-content">

        <h2 class="section-title">Tambah Mata Kuliah</h2>

        <form action="simpan_mata_kuliah.php" method="POST" class="form-card">

            <div class="form-row">
                <div class="form-group">
                    <label>Kode MK</label>
                    <input type="text" name="kode_mk" required>
                </div>

                <div class="form-group">
                    <label>Nama Mata Kuliah</label>
                    <input type="text" name="nama_mk" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>SKS Teori</label>
                    <input type="number" name="sks_teori" value="0" required>
                </div>

                <div class="form-group">
                    <label>SKS Praktik</label>
                    <input type="number" name="sks_praktik" value="0" required>
                </div>
            </div>

            <div class="form-group">
                <label>Semester</label>
                <input type="number" name="semester" min="1" max="14" required>
            </div>

            <div class="form-group">
                <label>Program Studi</label>

                <div class="checkbox-group">
                    <?php while($prodi = mysqli_fetch_assoc($data_prodi)) { ?>
                        <label>
                            <input type="checkbox" name="prodi[]" value="<?= $prodi['id_prodi']; ?>">
                            <?= $prodi['kode_prodi']; ?> - <?= $prodi['nama_prodi']; ?>
                        </label>
                    <?php } ?>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Jenis Mata Kuliah</label>
                    <select name="jenis_mk" required>
                        <option value="Wajib">Wajib</option>
                        <option value="Pilihan">Pilihan</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Konsentrasi</label>
                    <input type="text" name="konsentrasi" placeholder="Umum / Informatika / Bisnis / Kewirausahaan">
                </div>
            </div>

            <button type="submit" class="btn-primary">Simpan Mata Kuliah</button>

        </form>

    </main>

</div>

</body>
</html>