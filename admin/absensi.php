<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$data_jadwal = mysqli_query($conn, "
    SELECT
        jk.id_jadwal,
        jk.hari,
        jk.jam_mulai,
        jk.jam_selesai,
        jk.ruangan,
        mk.kode_mk,
        mk.nama_mk,
        d.nama_lengkap AS nama_dosen,
        k.kode_kelas
    FROM jadwal_kuliah jk
    JOIN dosen_mata_kuliah dmk ON jk.id_dosen_mk = dmk.id_dosen_mk
    JOIN mata_kuliah mk ON dmk.id_mk = mk.id_mk
    JOIN dosen d ON dmk.id_dosen = d.id_dosen
    LEFT JOIN kelas k ON dmk.id_kelas = k.id_kelas
    ORDER BY mk.nama_mk ASC
");

$id_jadwal_filter = $_GET['id_jadwal'] ?? '';
$data_absensi = null;

if (!empty($id_jadwal_filter)) {
    $data_absensi = mysqli_query($conn, "
        SELECT
            absensi.*,
            mahasiswa.nim,
            mahasiswa.nama_lengkap
        FROM absensi
        JOIN mahasiswa
            ON absensi.id_mahasiswa = mahasiswa.id_mahasiswa
        WHERE absensi.id_jadwal = '$id_jadwal_filter'
        ORDER BY absensi.tanggal DESC, mahasiswa.nama_lengkap ASC
    ");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Absensi Mahasiswa - SATRIA</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="dashboard-layout">

    <?php include "../includes/sidebar_admin.php"; ?>

    <main class="main-content">

        <div class="top-nav">
            <span>Absensi Mahasiswa</span>
            <span><?= $_SESSION['nama_lengkap']; ?></span>
        </div>

        <h2 class="section-title">Rekap Absensi Mahasiswa</h2>

        <form method="GET" class="form-card">
            <div class="form-group">
                <label>Pilih Jadwal</label>
                <select name="id_jadwal" required>
                    <option value="">Pilih Jadwal</option>

                    <?php while($j = mysqli_fetch_assoc($data_jadwal)) { ?>
                        <option value="<?= $j['id_jadwal']; ?>"
                            <?= ($id_jadwal_filter == $j['id_jadwal']) ? 'selected' : ''; ?>>
                            <?= $j['kode_mk']; ?> - <?= $j['nama_mk']; ?>
                            | <?= $j['nama_dosen']; ?>
                            | <?= $j['kode_kelas']; ?>
                            | <?= $j['hari']; ?>
                            | <?= $j['jam_mulai']; ?>-<?= $j['jam_selesai']; ?>
                            | <?= $j['ruangan']; ?>
                        </option>
                    <?php } ?>

                </select>
            </div>

            <button type="submit" class="btn-primary">Lihat Absensi</button>
        </form>

        <?php if ($data_absensi) { ?>

            <h2 class="section-title">Daftar Absensi</h2>

            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>NIM</th>
                            <th>Nama Mahasiswa</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $no = 1;

                        if (mysqli_num_rows($data_absensi) > 0) {
                            while($row = mysqli_fetch_assoc($data_absensi)) {
                        ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= $row['tanggal']; ?></td>
                                    <td><?= $row['nim']; ?></td>
                                    <td><?= $row['nama_lengkap']; ?></td>
                                    <td><?= $row['status']; ?></td>
                                    <td>
                                        <a href="edit_absensi.php?id=<?= $row['id_absensi']; ?>"
                                           class="btn-edit">
                                            Edit
                                        </a>
                                    </td>
                                </tr>
                        <?php
                            }
                        } else {
                        ?>
                            <tr>
                                <td colspan="6">Belum ada data absensi untuk jadwal ini.</td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

        <?php } ?>

    </main>

</div>

</body>
</html>