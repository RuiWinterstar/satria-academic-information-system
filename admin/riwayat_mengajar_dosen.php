<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$data_dosen = mysqli_query($conn, "
    SELECT id_dosen, nama_lengkap
    FROM dosen
    ORDER BY nama_lengkap ASC
");

$id_dosen_filter = $_GET['id_dosen'] ?? '';

$riwayat = null;

if (!empty($id_dosen_filter)) {

    $riwayat = mysqli_query($conn, "
        SELECT
            dmk.tahun_akademik,
            dmk.semester_akademik,
            mk.kode_mk,
            mk.nama_mk,
            k.kode_kelas,
            jk.hari,
            jk.jam_mulai,
            jk.jam_selesai,
            jk.ruangan
        FROM dosen_mata_kuliah dmk
        JOIN mata_kuliah mk
            ON dmk.id_mk = mk.id_mk
        LEFT JOIN kelas k
            ON dmk.id_kelas = k.id_kelas
        LEFT JOIN jadwal_kuliah jk
            ON dmk.id_dosen_mk = jk.id_dosen_mk
        WHERE dmk.id_dosen = '$id_dosen_filter'
        ORDER BY
            dmk.tahun_akademik DESC,
            dmk.semester_akademik ASC,
            mk.nama_mk ASC
    ");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Mengajar - SATRIA</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="dashboard-layout">

    <?php include "../includes/sidebar_admin.php"; ?>

    <main class="main-content">

        <div class="top-nav">
            <span>Riwayat Mengajar</span>
            <span><?= $_SESSION['nama_lengkap']; ?></span>
        </div>

        <h2 class="section-title">Riwayat Mengajar Dosen</h2>

        <form method="GET" class="form-card">
            <div class="form-group">
                <label>Pilih Dosen</label>
                <select name="id_dosen" required>
                    <option value="">Pilih Dosen</option>

                    <?php while($dosen = mysqli_fetch_assoc($data_dosen)) { ?>
                        <option value="<?= $dosen['id_dosen']; ?>"
                            <?= ($id_dosen_filter == $dosen['id_dosen']) ? 'selected' : ''; ?>>
                            <?= $dosen['nama_lengkap']; ?>
                        </option>
                    <?php } ?>

                </select>
            </div>

            <button type="submit" class="btn-primary">Lihat Riwayat</button>
        </form>

       <?php if ($riwayat) { ?>

            <h2 class="section-title">Riwayat Mengajar</h2>

            <?php
            $group = "";

            if (mysqli_num_rows($riwayat) > 0) {
                while($row = mysqli_fetch_assoc($riwayat)) {

                    $current_group = $row['tahun_akademik'] . " - " . $row['semester_akademik'];

                    if ($group != $current_group) {

                        if ($group != "") {
                            echo "</tbody></table></div>";
                        }

                        $group = $current_group;
            ?>

                        <h3 class="sub-section-title"><?= $group; ?></h3>

                        <div class="table-wrapper">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>Mata Kuliah</th>
                                        <th>Kelas</th>
                                        <th>Hari</th>
                                        <th>Jam</th>
                                        <th>Ruangan</th>
                                    </tr>
                                </thead>
                                <tbody>

                    <?php } ?>

                    <tr>
                        <td><?= $row['kode_mk']; ?> - <?= $row['nama_mk']; ?></td>
                        <td><?= $row['kode_kelas'] ?? '-'; ?></td>
                        <td><?= $row['hari'] ?? '-'; ?></td>
                        <td>
                            <?php
                            if ($row['jam_mulai']) {
                                echo $row['jam_mulai'] . " - " . $row['jam_selesai'];
                            } else {
                                echo "-";
                            }
                            ?>
                        </td>
                        <td><?= $row['ruangan'] ?? '-'; ?></td>
                    </tr>

                <?php } ?>

                </tbody>
                </table>
                </div>

            <?php } else { ?>

                <section class="schedule-box">
                    <p>Belum ada riwayat mengajar untuk dosen ini.</p>
                </section>

            <?php } ?>

        <?php } ?>

    </main>

</div>

</body>
</html>