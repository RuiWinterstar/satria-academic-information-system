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
    <title>Tambah Dosen</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="dashboard-layout">

    <?php include "../includes/sidebar_admin.php"; ?>

    <main class="main-content">

        <h2 class="section-title">Tambah Dosen</h2>

        <form action="simpan_dosen.php" method="POST" class="form-card">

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
                <label>NIDN</label>
                <input type="text" name="nidn" required>
            </div>

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama_lengkap" required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Program Studi</label>
                    <select name="id_prodi" required>
                        <option value="">Pilih Program Studi</option>

                        <?php while($prodi = mysqli_fetch_assoc($data_prodi)) { ?>
                            <option value="<?= $prodi['id_prodi']; ?>">
                                <?= $prodi['kode_prodi']; ?> - <?= $prodi['nama_prodi']; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Status Dosen</label>
                    <select name="status_dosen" required>
                        <option value="DTPS">DTPS</option>
                        <option value="Dosen Tetap">Dosen Tetap</option>
                        <option value="Dosen Tidak Tetap">Dosen Tidak Tetap</option>
                        <option value="Praktisi">Praktisi</option>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Pendidikan Terakhir</label>
                    <select name="pendidikan_terakhir" required>
                        <option value="S2">S2</option>
                        <option value="S3">S3</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Bidang Keahlian</label>
                    <input type="text" name="bidang_keahlian" placeholder="Contoh: Web Development" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>No HP</label>
                    <input type="text" name="no_hp">
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email">
                </div>
            </div>

            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat" rows="4"></textarea>
            </div>

            <button type="submit" class="btn-primary">
                Simpan Dosen
            </button>

        </form>

    </main>

</div>

</body>
</html>