<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$id = $_GET['id'];

$query = mysqli_query($conn, "
    SELECT * FROM dosen_mata_kuliah
    WHERE id_dosen_mk = '$id'
");

$data = mysqli_fetch_assoc($query);

$data_dosen = mysqli_query($conn, "
    SELECT * 
    FROM dosen 
    ORDER BY nama_lengkap ASC
");

$data_mk = mysqli_query($conn, "
    SELECT * 
    FROM mata_kuliah 
    ORDER BY nama_mk ASC
");

$data_kelas = mysqli_query($conn, "
    SELECT
        kelas.*,
        prodi.kode_prodi,
        prodi.nama_prodi
    FROM kelas
    JOIN prodi ON kelas.id_prodi = prodi.id_prodi
    ORDER BY kelas.kode_kelas ASC
");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Penugasan Dosen</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="dashboard-layout">

    <?php include "../includes/sidebar_admin.php"; ?>

    <main class="main-content">

        <h2 class="section-title">Edit Penugasan Dosen</h2>

        <form action="update_penugasan_dosen.php" method="POST" class="form-card">

            <input type="hidden" name="id_dosen_mk" value="<?= $data['id_dosen_mk']; ?>">

            <div class="form-group">
                <label>Dosen</label>
                <select name="id_dosen" required>
                    <?php while($dosen = mysqli_fetch_assoc($data_dosen)) { ?>
                        <option value="<?= $dosen['id_dosen']; ?>"
                            <?= ($dosen['id_dosen'] == $data['id_dosen']) ? 'selected' : ''; ?>>
                            <?= $dosen['nama_lengkap']; ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-group">
                <label>Mata Kuliah</label>
                <select name="id_mk" required>
                    <?php while($mk = mysqli_fetch_assoc($data_mk)) { ?>
                        <option value="<?= $mk['id_mk']; ?>"
                            <?= ($mk['id_mk'] == $data['id_mk']) ? 'selected' : ''; ?>>
                            <?= $mk['kode_mk']; ?> - <?= $mk['nama_mk']; ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Tahun Akademik</label>
                    <input type="text" name="tahun_akademik" value="<?= $data['tahun_akademik']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Semester Akademik</label>
                    <select name="semester_akademik" required>
                        <option value="Ganjil" <?= ($data['semester_akademik'] == 'Ganjil') ? 'selected' : ''; ?>>Ganjil</option>
                        <option value="Genap" <?= ($data['semester_akademik'] == 'Genap') ? 'selected' : ''; ?>>Genap</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Kelas</label>
                <select name="id_kelas" required>
                    <option value="">Pilih Kelas</option>

                    <?php while($kelas = mysqli_fetch_assoc($data_kelas)) { ?>
                        <option value="<?= $kelas['id_kelas']; ?>"
                            <?= ($kelas['id_kelas'] == $data['id_kelas']) ? 'selected' : ''; ?>>
                            <?= $kelas['kode_kelas']; ?> - <?= $kelas['kode_prodi']; ?> <?= $kelas['nama_prodi']; ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <button type="submit" class="btn-primary">Update Penugasan</button>

        </form>

    </main>

</div>

</body>
</html>