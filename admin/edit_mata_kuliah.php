<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$id_mk = $_GET['id'];

$query = mysqli_query($conn, "
    SELECT * FROM mata_kuliah
    WHERE id_mk = '$id_mk'
");

$data = mysqli_fetch_assoc($query);

$prodi_terpilih = [];

$q_prodi_terpilih = mysqli_query($conn, "
    SELECT id_prodi 
    FROM mata_kuliah_prodi
    WHERE id_mk = '$id_mk'
");

while ($p = mysqli_fetch_assoc($q_prodi_terpilih)) {
    $prodi_terpilih[] = $p['id_prodi'];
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
    <title>Edit Mata Kuliah</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="dashboard-layout">

    <?php include "../includes/sidebar_admin.php"; ?>

    <main class="main-content">

        <h2 class="section-title">Edit Mata Kuliah</h2>

        <form action="update_mata_kuliah.php" method="POST" class="form-card">

            <input type="hidden" name="id_mk" value="<?= $data['id_mk']; ?>">

            <div class="form-row">
                <div class="form-group">
                    <label>Kode MK</label>
                    <input type="text" name="kode_mk" value="<?= $data['kode_mk']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Nama Mata Kuliah</label>
                    <input type="text" name="nama_mk" value="<?= $data['nama_mk']; ?>" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>SKS Teori</label>
                    <input type="number" name="sks_teori" value="<?= $data['sks_teori']; ?>" required>
                </div>

                <div class="form-group">
                    <label>SKS Praktik</label>
                    <input type="number" name="sks_praktik" value="<?= $data['sks_praktik']; ?>" required>
                </div>
            </div>

            <div class="form-group">
                <label>Semester</label>
                <input type="number" name="semester" value="<?= $data['semester']; ?>" min="1" max="14" required>
            </div>

            <div class="form-group">
                <label>Program Studi</label>

                <div class="checkbox-group">
                    <?php while($prodi = mysqli_fetch_assoc($data_prodi)) { ?>
                        <label>
                            <input type="checkbox"
                                   name="prodi[]"
                                   value="<?= $prodi['id_prodi']; ?>"
                                   <?= in_array($prodi['id_prodi'], $prodi_terpilih) ? 'checked' : ''; ?>>
                            <?= $prodi['kode_prodi']; ?> - <?= $prodi['nama_prodi']; ?>
                        </label>
                    <?php } ?>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Jenis Mata Kuliah</label>
                    <select name="jenis_mk" required>
                        <option value="Wajib" <?= ($data['jenis_mk'] == 'Wajib') ? 'selected' : ''; ?>>Wajib</option>
                        <option value="Pilihan" <?= ($data['jenis_mk'] == 'Pilihan') ? 'selected' : ''; ?>>Pilihan</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Konsentrasi</label>
                    <input type="text" name="konsentrasi" value="<?= $data['konsentrasi']; ?>">
                </div>
            </div>

            <button type="submit" class="btn-primary">Update Mata Kuliah</button>

        </form>

    </main>

</div>

</body>
</html>