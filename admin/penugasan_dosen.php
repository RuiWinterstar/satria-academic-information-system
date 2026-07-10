<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$data_dosen = mysqli_query($conn, "SELECT * FROM dosen ORDER BY nama_lengkap ASC");
$data_mk = mysqli_query($conn, "SELECT * FROM mata_kuliah ORDER BY nama_mk ASC");
$data_kelas = mysqli_query($conn, "
    SELECT 
        kelas.*,
        prodi.kode_prodi,
        prodi.nama_prodi
    FROM kelas
    JOIN prodi ON kelas.id_prodi = prodi.id_prodi
    ORDER BY kelas.kode_kelas ASC
");
$data_penugasan = mysqli_query($conn, "
    SELECT 
        dmk.id_dosen_mk,
        d.nama_lengkap AS nama_dosen,
        mk.kode_mk,
        mk.nama_mk,
        dmk.tahun_akademik,
        dmk.semester_akademik,
        k.kode_kelas
    FROM dosen_mata_kuliah dmk
    JOIN dosen d ON dmk.id_dosen = d.id_dosen
    JOIN mata_kuliah mk ON dmk.id_mk = mk.id_mk
    LEFT JOIN kelas k ON dmk.id_kelas = k.id_kelas
    ORDER BY dmk.created_at DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Penugasan Dosen</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="dashboard-layout">

    <?php include "../includes/sidebar_admin.php"; ?>

    <main class="main-content">

        <h2 class="section-title">Penugasan Dosen</h2>

        <form action="simpan_penugasan_dosen.php" method="POST" class="form-card">

            <div class="form-group">
                <label>Dosen</label>
                <select name="id_dosen" required>
                    <option value="">Pilih Dosen</option>
                    <?php while($dosen = mysqli_fetch_assoc($data_dosen)) { ?>
                        <option value="<?= $dosen['id_dosen']; ?>">
                            <?= $dosen['nama_lengkap']; ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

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

            <div class="form-row">
                <div class="form-group">
                    <label>Tahun Akademik</label>
                    <input type="text" name="tahun_akademik" placeholder="Contoh: 2025/2026" required>
                </div>

                <div class="form-group">
                    <label>Semester Akademik</label>
                    <select name="semester_akademik" required>
                        <option value="Ganjil">Ganjil</option>
                        <option value="Genap">Genap</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Kelas</label>

                <select name="id_kelas" required>

                    <option value="">Pilih Kelas</option>

                    <?php while($kelas = mysqli_fetch_assoc($data_kelas)) { ?>

                        <option value="<?= $kelas['id_kelas']; ?>">
                            <?= $kelas['kode_kelas']; ?>
                            - <?= $kelas['kode_prodi']; ?> <?= $kelas['nama_prodi']; ?>
                        </option>

                    <?php } ?>

                </select>

            </div>

            <button type="submit" class="btn-primary">Simpan Penugasan</button>

        </form>

        <h2 class="section-title">Daftar Penugasan Dosen</h2>

        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Dosen</th>
                        <th>Mata Kuliah</th>
                        <th>Tahun Akademik</th>
                        <th>Semester</th>
                        <th>Kelas</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $no = 1;
                    while ($row = mysqli_fetch_assoc($data_penugasan)) {
                    ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $row['nama_dosen']; ?></td>
                            <td><?= $row['kode_mk']; ?> - <?= $row['nama_mk']; ?></td>
                            <td><?= $row['tahun_akademik']; ?></td>
                            <td><?= $row['semester_akademik']; ?></td>
                            <td><?= $row['kode_kelas'] ?? '-'; ?></td>
                            <td>
                                <a href="edit_penugasan_dosen.php?id=<?= $row['id_dosen_mk']; ?>" class="btn-edit">Edit</a>

                                <a href="hapus_penugasan_dosen.php?id=<?= $row['id_dosen_mk']; ?>"
                                class="btn-delete"
                                onclick="return confirm('Yakin mau hapus penugasan dosen ini?')">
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