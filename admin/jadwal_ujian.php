<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$data_mk = mysqli_query($conn, "
    SELECT * FROM mata_kuliah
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

$data_ujian = mysqli_query($conn, "
    SELECT
        ju.*,
        mk.kode_mk,
        mk.nama_mk,
        k.kode_kelas,
        p.kode_prodi,
        p.nama_prodi
    FROM jadwal_ujian ju
    JOIN mata_kuliah mk ON ju.id_mk = mk.id_mk
    JOIN kelas k ON ju.id_kelas = k.id_kelas
    JOIN prodi p ON k.id_prodi = p.id_prodi
    ORDER BY ju.tanggal ASC, ju.jam_mulai ASC
");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Jadwal Ujian</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="dashboard-layout">

    <?php include "../includes/sidebar_admin.php"; ?>

    <main class="main-content">

        <h2 class="section-title">Tambah Jadwal Ujian</h2>

        <form action="simpan_jadwal_ujian.php" method="POST" class="form-card">

            <div class="form-row">
                <div class="form-group">
                    <label>Mata Kuliah</label>
                    <select name="id_mk" required>
                        <option value="">Pilih Mata Kuliah</option>
                        <?php while($mk = mysqli_fetch_assoc($data_mk)) { ?>
                            <option value="<?= $mk['id_mk']; ?>">
                                <?= $mk['kode_mk']; ?> - <?= $mk['nama_mk']; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Kelas</label>
                    <select name="id_kelas" required>
                        <option value="">Pilih Kelas</option>
                        <?php while($kelas = mysqli_fetch_assoc($data_kelas)) { ?>
                            <option value="<?= $kelas['id_kelas']; ?>">
                                <?= $kelas['kode_kelas']; ?> - <?= $kelas['kode_prodi']; ?> <?= $kelas['nama_prodi']; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Jenis Ujian</label>
                    <select name="jenis_ujian" required>
                        <option value="UTS">UTS</option>
                        <option value="UAS">UAS</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" required>
                </div>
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

            <button type="submit" class="btn-primary">Simpan Jadwal Ujian</button>

        </form>

        <h2 class="section-title">Daftar Jadwal Ujian</h2>

        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Jenis</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Mata Kuliah</th>
                        <th>Kelas</th>
                        <th>Ruangan</th>
                    </tr>
                </thead>

                <tbody>
                    <?php $no = 1; while($row = mysqli_fetch_assoc($data_ujian)) { ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $row['jenis_ujian']; ?></td>
                            <td><?= $row['tanggal']; ?></td>
                            <td><?= $row['jam_mulai']; ?> - <?= $row['jam_selesai']; ?></td>
                            <td><?= $row['kode_mk']; ?> - <?= $row['nama_mk']; ?></td>
                            <td><?= $row['kode_kelas']; ?></td>
                            <td><?= $row['ruangan']; ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

    </main>

</div>

</body>
</html>