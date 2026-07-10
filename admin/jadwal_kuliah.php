<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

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

$data_jadwal = mysqli_query($conn, "
    SELECT
        jk.*,
        d.nama_lengkap AS nama_dosen,
        mk.kode_mk,
        mk.nama_mk,
        k.kode_kelas
    FROM jadwal_kuliah jk
    JOIN dosen_mata_kuliah dmk ON jk.id_dosen_mk = dmk.id_dosen_mk
    JOIN dosen d ON dmk.id_dosen = d.id_dosen
    JOIN mata_kuliah mk ON dmk.id_mk = mk.id_mk
    LEFT JOIN kelas k ON dmk.id_kelas = k.id_kelas
    ORDER BY jk.hari ASC, jk.jam_mulai ASC
");

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Jadwal Kuliah</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="dashboard-layout">

    <?php include "../includes/sidebar_admin.php"; ?>

    <main class="main-content">

        <h2 class="section-title">Tambah Jadwal Kuliah</h2>

        <form action="simpan_jadwal_kuliah.php" method="POST" class="form-card">

            <div class="form-group">
                <label>Penugasan Dosen</label>
                <select name="id_dosen_mk" required>
                    <option value="">Pilih Penugasan</option>

                    <?php while($p = mysqli_fetch_assoc($data_penugasan)) { ?>
                        <option value="<?= $p['id_dosen_mk']; ?>">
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
                    <option value="Senin">Senin</option>
                    <option value="Selasa">Selasa</option>
                    <option value="Rabu">Rabu</option>
                    <option value="Kamis">Kamis</option>
                    <option value="Jumat">Jumat</option>
                    <option value="Sabtu">Sabtu</option>
                </select>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Jam Mulai</label>
                    <input type="time" name="jam_mulai" required>
                </div>

                <div class="form-group">
                    <label>Jam Selesai</label>
                    <input type="time" name="jam_selesai" required>
                </div>
            </div>

            <div class="form-group">
                <label>Ruangan</label>
                <input type="text" name="ruangan" placeholder="Contoh: C103" required>
            </div>

            <button type="submit" class="btn-primary">Simpan Jadwal</button>

        </form>

        <h2 class="section-title">Daftar Jadwal Kuliah</h2>

        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Hari</th>
                        <th>Jam</th>
                        <th>Mata Kuliah</th>
                        <th>Dosen</th>
                        <th>Kelas</th>
                        <th>Ruangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $no = 1;
                    while ($row = mysqli_fetch_assoc($data_jadwal)) {
                    ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $row['hari']; ?></td>
                            <td><?= $row['jam_mulai']; ?> - <?= $row['jam_selesai']; ?></td>
                            <td><?= $row['kode_mk']; ?> - <?= $row['nama_mk']; ?></td>
                            <td><?= $row['nama_dosen']; ?></td>
                            <td><?= $row['kode_kelas']; ?></td>
                            <td><?= $row['ruangan']; ?></td>
                            <td>
                                <a href="edit_jadwal_kuliah.php?id=<?= $row['id_jadwal']; ?>" class="btn-edit">Edit</a>

                                <a href="hapus_jadwal_kuliah.php?id=<?= $row['id_jadwal']; ?>"
                                class="btn-delete"
                                onclick="return confirm('Yakin mau hapus jadwal ini?')">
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