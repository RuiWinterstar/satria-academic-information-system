<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$id_mahasiswa = $_GET['id'];

$query = mysqli_query($conn, "
    SELECT mahasiswa.*, users.username, users.password
    FROM mahasiswa
    JOIN users ON mahasiswa.id_user = users.id_user
    WHERE mahasiswa.id_mahasiswa = '$id_mahasiswa'
");

$data = mysqli_fetch_assoc($query);

$data_prodi = mysqli_query($conn, "
    SELECT *
    FROM prodi
    ORDER BY nama_prodi ASC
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
    <title>Edit Mahasiswa</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="dashboard-layout">

    <?php include "../includes/sidebar_admin.php"; ?>

    <main class="main-content">

        <h2 class="section-title">Edit Mahasiswa</h2>

        <form action="update_mahasiswa.php" method="POST" class="form-card">

            <input type="hidden" name="id_mahasiswa" value="<?= $data['id_mahasiswa']; ?>">
            <input type="hidden" name="id_user" value="<?= $data['id_user']; ?>">

            <div class="form-row">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" value="<?= $data['username']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="text" name="password" value="<?= $data['password']; ?>" required>
                </div>
            </div>

            <div class="form-group">
                <label>NIM</label>
                <input type="text" name="nim" value="<?= $data['nim']; ?>" required>
            </div>

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama_lengkap" value="<?= $data['nama_lengkap']; ?>" required>
            </div>

            <div class="form-row">

                <div class="form-group">
                    <label>Program Studi</label>

                    <select name="id_prodi" required>
                        <option value="">Pilih Program Studi</option>

                        <?php while($prodi = mysqli_fetch_assoc($data_prodi)) { ?>
                            <option value="<?= $prodi['id_prodi']; ?>"
                                <?= ($prodi['id_prodi'] == $data['id_prodi']) ? 'selected' : ''; ?>>
                                <?= $prodi['kode_prodi']; ?> - <?= $prodi['nama_prodi']; ?>
                            </option>
                        <?php } ?>
                    </select>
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

                <div class="form-group">
                    <label>Semester</label>
                    <input type="number" name="semester" value="<?= $data['semester']; ?>" min="1" max="14" required>
                </div>

            </div>

            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat" rows="4"><?= $data['alamat']; ?></textarea>
            </div>

            <div class="form-group">
                <label>No HP</label>
                <input type="text" name="no_hp" value="<?= $data['no_hp']; ?>">
            </div>

            <button type="submit" class="btn-primary">Update Mahasiswa</button>

        </form>

    </main>

</div>

</body>
</html>