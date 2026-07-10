<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$id_dosen = $_GET['id'];

$data_prodi = mysqli_query($conn, "
    SELECT *
    FROM prodi
    ORDER BY nama_prodi ASC
");

$query = mysqli_query($conn, "
    SELECT dosen.*, users.username, users.password
    FROM dosen
    JOIN users ON dosen.id_user = users.id_user
    WHERE dosen.id_dosen = '$id_dosen'
");

$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Dosen</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="dashboard-layout">

    <?php include "../includes/sidebar_admin.php"; ?>

    <main class="main-content">

        <h2 class="section-title">Edit Dosen</h2>

        <form action="update_dosen.php" method="POST" class="form-card">

            <input type="hidden" name="id_dosen" value="<?= $data['id_dosen']; ?>">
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
                <label>NIDN</label>
                <input type="text" name="nidn" value="<?= $data['nidn']; ?>" required>
            </div>

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama_lengkap" value="<?= $data['nama_lengkap']; ?>" required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Program Studi</label>

                    <select name="id_prodi" required>

                        <?php while($prodi = mysqli_fetch_assoc($data_prodi)) { ?>

                            <option
                                value="<?= $prodi['id_prodi']; ?>"
                                <?= ($prodi['id_prodi'] == $data['id_prodi'])
                                    ? 'selected'
                                    : ''; ?>
                            >
                                <?= $prodi['kode_prodi']; ?>
                                -
                                <?= $prodi['nama_prodi']; ?>
                            </option>

                        <?php } ?>

                    </select>

                </div>

                <div class="form-group">
                    <label>Status Dosen</label>
                    <select name="status_dosen" required>
                        <option value="DTPS" <?= ($data['status_dosen'] == 'DTPS') ? 'selected' : ''; ?>>DTPS</option>
                        <option value="Dosen Tetap" <?= ($data['status_dosen'] == 'Dosen Tetap') ? 'selected' : ''; ?>>Dosen Tetap</option>
                        <option value="Dosen Tidak Tetap" <?= ($data['status_dosen'] == 'Dosen Tidak Tetap') ? 'selected' : ''; ?>>Dosen Tidak Tetap</option>
                        <option value="Praktisi" <?= ($data['status_dosen'] == 'Praktisi') ? 'selected' : ''; ?>>Praktisi</option>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Pendidikan Terakhir</label>
                    <select name="pendidikan_terakhir" required>
                        <option value="S2" <?= ($data['pendidikan_terakhir'] == 'S2') ? 'selected' : ''; ?>>S2</option>
                        <option value="S3" <?= ($data['pendidikan_terakhir'] == 'S3') ? 'selected' : ''; ?>>S3</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Bidang Keahlian</label>
                    <input type="text" name="bidang_keahlian" value="<?= $data['bidang_keahlian']; ?>" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>No HP</label>
                    <input type="text" name="no_hp" value="<?= $data['no_hp']; ?>">
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="<?= $data['email']; ?>">
                </div>
            </div>

            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat" rows="4"><?= $data['alamat']; ?></textarea>
            </div>

            <button type="submit" class="btn-primary">Update Dosen</button>

        </form>

    </main>

</div>

</body>
</html>