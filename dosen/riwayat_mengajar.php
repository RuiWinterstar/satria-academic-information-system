<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'dosen') {
    header("Location: ../auth/login.php");
    exit;
}

$id_user = $_SESSION['id_user'];

$q_dosen = mysqli_query($conn, "
    SELECT id_dosen, nama_lengkap
    FROM dosen
    WHERE id_user = '$id_user'
");

$dosen = mysqli_fetch_assoc($q_dosen);

if (!$dosen) {
    echo "Data dosen untuk akun ini belum terdaftar.";
    exit;
}

$id_dosen = $dosen['id_dosen'];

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
    JOIN mata_kuliah mk ON dmk.id_mk = mk.id_mk
    LEFT JOIN kelas k ON dmk.id_kelas = k.id_kelas
    LEFT JOIN jadwal_kuliah jk ON dmk.id_dosen_mk = jk.id_dosen_mk
    WHERE dmk.id_dosen = '$id_dosen'
    ORDER BY
        dmk.tahun_akademik DESC,
        dmk.semester_akademik ASC,
        mk.nama_mk ASC
");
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

    <?php include "../includes/sidebar_dosen.php"; ?>

    <main class="main-content">

        <div class="top-nav">
            <span>Riwayat Mengajar</span>
            <span><?= $dosen['nama_lengkap']; ?></span>
        </div>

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
                <p>Belum ada riwayat mengajar.</p>
            </section>

        <?php } ?>

    </main>

</div>

</body>
</html>