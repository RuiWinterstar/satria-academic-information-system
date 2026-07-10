<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$id_jadwal = $_GET['id'];

$query = mysqli_query($conn, "
    SELECT * FROM jadwal_kuliah
    WHERE id_jadwal = '$id_jadwal'
");

$data = mysqli_fetch_assoc($query);

$data_penugasan = mysqli_query($conn, "
    SELECT 
        dmk.id_dosen_mk,
        d.nama_lengkap AS nama_dosen,
        mk.kode_mk,
        mk.nama_mk,
        k.kode_kelas
    FROM dosen_mata_kuliah dmk
    JOIN dosen d ON dmk.id_dosen = d.id_dosen
    JOIN mata_kuliah mk ON dmk.id_mk = mk.id_mk
    LEFT JOIN kelas k ON dmk.id_kelas = k.id_kelas
    ORDER BY mk.nama_mk ASC
");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Jadwal Kuliah</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="dashboard-layout">

    <?php include "../includes/sidebar_admin.php"; ?>

    <main class="main-content">

        <h2 class="section-title">Edit Jadwal Kuliah</h2>

        <form action="update_jadwal_kuliah.php" method="POST" class="form-card">

            <input type="hidden" name="id_jadwal" value="<?= $data['id_jadwal']; ?>">

            <div class="form-group">
                <label>Penugasan Dosen</label>
                <select name="id_dosen_mk" required>
                    <?php while($p = mysqli_fetch_assoc($data_penugasan)) { ?>
                        <option value="<?= $p['id_dosen_mk']; ?>"
                            <?= ($p['id_dosen_mk'] == $data['id_dosen_mk']) ? 'selected' : ''; ?>>
                            <?= $p['kode_mk']; ?> - <?= $p['nama_mk']; ?>
                            | <?= $p['nama_dosen']; ?>
                            | <?= $p['kode_kelas']; ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-group">
                <label>Hari</label>
                <select name="hari" required>
                    <option value="Senin" <?= ($data['hari'] == 'Senin') ? 'selected' : ''; ?>>Senin</option>
                    <option value="Selasa" <?= ($data['hari'] == 'Selasa') ? 'selected' : ''; ?>>Selasa</option>
                    <option value="Rabu" <?= ($data['hari'] == 'Rabu') ? 'selected' : ''; ?>>Rabu</option>
                    <option value="Kamis" <?= ($data['hari'] == 'Kamis') ? 'selected' : ''; ?>>Kamis</option>
                    <option value="Jumat" <?= ($data['hari'] == 'Jumat') ? 'selected' : ''; ?>>Jumat</option>
                    <option value="Sabtu" <?= ($data['hari'] == 'Sabtu') ? 'selected' : ''; ?>>Sabtu</option>
                </select>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Jam Mulai</label>
                    <input type="time" name="jam_mulai" value="<?= $data['jam_mulai']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Jam Selesai</label>
                    <input type="time" name="jam_selesai" value="<?= $data['jam_selesai']; ?>" required>
                </div>
            </div>

            <div class="form-group">
                <label>Ruangan</label>
                <input type="text" name="ruangan" value="<?= $data['ruangan']; ?>" required>
            </div>

            <button type="submit" class="btn-primary">Update Jadwal</button>

        </form>

    </main>

</div>

</body>
</html>