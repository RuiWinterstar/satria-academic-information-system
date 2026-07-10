<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$data_mahasiswa = mysqli_query($conn, "
    SELECT id_mahasiswa, nim, nama_lengkap
    FROM mahasiswa
    ORDER BY nama_lengkap ASC
");

$id_mahasiswa_filter = $_GET['id_mahasiswa'] ?? '';
$data_nilai = null;
$mahasiswa_terpilih = null;

if (!empty($id_mahasiswa_filter)) {

    $q_mahasiswa = mysqli_query($conn, "
        SELECT *
        FROM mahasiswa
        WHERE id_mahasiswa = '$id_mahasiswa_filter'
    ");

    $mahasiswa_terpilih = mysqli_fetch_assoc($q_mahasiswa);

    $data_nilai = mysqli_query($conn, "
        SELECT
            nilai.*,
            mata_kuliah.kode_mk,
            mata_kuliah.nama_mk,
            mata_kuliah.semester
        FROM nilai
        JOIN mata_kuliah
            ON nilai.id_mk = mata_kuliah.id_mk
        WHERE nilai.id_mahasiswa = '$id_mahasiswa_filter'
        ORDER BY mata_kuliah.semester ASC, mata_kuliah.nama_mk ASC
    ");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>KHS / Nilai Mahasiswa - SATRIA</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="dashboard-layout">

    <?php include "../includes/sidebar_admin.php"; ?>

    <main class="main-content">

        <div class="top-nav">
            <span>KHS / Nilai Mahasiswa</span>
            <span><?= $_SESSION['nama_lengkap']; ?></span>
        </div>

        <h2 class="section-title">KHS / Nilai Mahasiswa</h2>

        <form method="GET" class="form-card">
            <div class="form-group">
                <label>Pilih Mahasiswa</label>
                <select name="id_mahasiswa" required>
                    <option value="">Pilih Mahasiswa</option>

                    <?php while($mhs = mysqli_fetch_assoc($data_mahasiswa)) { ?>
                        <option value="<?= $mhs['id_mahasiswa']; ?>"
                            <?= ($id_mahasiswa_filter == $mhs['id_mahasiswa']) ? 'selected' : ''; ?>>
                            <?= $mhs['nim']; ?> - <?= $mhs['nama_lengkap']; ?>
                        </option>
                    <?php } ?>

                </select>
            </div>

            <button type="submit" class="btn-primary">Lihat Nilai</button>
        </form>

        <?php if ($data_nilai && $mahasiswa_terpilih) { ?>

            <h2 class="section-title">
                KHS - <?= $mahasiswa_terpilih['nama_lengkap']; ?>
            </h2>

            <?php
            $group = "";

            if (mysqli_num_rows($data_nilai) > 0) {
                while ($row = mysqli_fetch_assoc($data_nilai)) {

                    $current_group = "Semester " . $row['semester'];

                    if ($group != $current_group) {

                        if ($group != "") {
                            echo "</tbody></table></div>";
                        }

                        $group = $current_group;
                        $no = 1;
            ?>

                        <h3 class="sub-section-title"><?= $group; ?></h3>

                        <div class="table-wrapper">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Kode MK</th>
                                        <th>Mata Kuliah</th>
                                        <th>Tugas</th>
                                        <th>Partisipasi</th>
                                        <th>Project</th>
                                        <th>UTS</th>
                                        <th>UAS</th>
                                        <th>Nilai Akhir</th>
                                        <th>Grade</th>
                                    </tr>
                                </thead>
                                <tbody>

                    <?php } ?>

                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $row['kode_mk']; ?></td>
                        <td><?= $row['nama_mk']; ?></td>
                        <td><?= $row['tugas']; ?></td>
                        <td><?= $row['partisipasi']; ?></td>
                        <td><?= $row['project']; ?></td>
                        <td><?= $row['uts']; ?></td>
                        <td><?= $row['uas']; ?></td>
                        <td><?= $row['nilai_akhir']; ?></td>
                        <td><?= $row['grade']; ?></td>
                    </tr>

            <?php
                }

                echo "</tbody></table></div>";

            } else {
            ?>

                <section class="schedule-box">
                    <div class="schedule-detail">
                        <p>Belum ada nilai yang tersedia.</p>
                    </div>
                </section>

            <?php } ?>

        <?php } ?>

    </main>

</div>

</body>
</html>