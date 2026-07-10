<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$id = $_GET['id'];

$query = mysqli_query($conn, "SELECT * FROM pengumuman WHERE id_pengumuman = '$id'");
$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Pengumuman</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="dashboard-layout">

    <?php include "../includes/sidebar_admin.php"; ?>

    <main class="main-content">

        <h2 class="section-title">Edit Pengumuman</h2>

        <form action="update_pengumuman.php" method="POST" class="form-card">

            <input type="hidden" name="id_pengumuman" value="<?= $data['id_pengumuman']; ?>">

            <div class="form-group">
                <label>Judul</label>
                <input type="text" name="judul" value="<?= $data['judul']; ?>" required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Kategori</label>
                    <select name="kategori">
                        <option <?= ($data['kategori'] == 'Umum') ? 'selected' : ''; ?>>Umum</option>
                        <option <?= ($data['kategori'] == 'Akademik') ? 'selected' : ''; ?>>Akademik</option>
                        <option <?= ($data['kategori'] == 'Ujian') ? 'selected' : ''; ?>>Ujian</option>
                        <option <?= ($data['kategori'] == 'Libur') ? 'selected' : ''; ?>>Libur</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Target</label>
                    <select name="target">
                        <option value="semua" <?= ($data['target'] == 'semua') ? 'selected' : ''; ?>>Semua</option>
                        <option value="mahasiswa" <?= ($data['target'] == 'mahasiswa') ? 'selected' : ''; ?>>Mahasiswa</option>
                        <option value="dosen" <?= ($data['target'] == 'dosen') ? 'selected' : ''; ?>>Dosen</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Isi Pengumuman</label>
                <textarea name="isi" rows="6" required><?= $data['isi']; ?></textarea>
            </div>

            <button type="submit" class="btn-primary">Update Pengumuman</button>

        </form>

    </main>

</div>

</body>
</html>