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

$data_jadwal = mysqli_query($conn, "
    SELECT
        jk.id_jadwal,
        jk.hari,
        jk.jam_mulai,
        jk.jam_selesai,
        jk.ruangan,
        mk.kode_mk,
        mk.nama_mk,
        k.kode_kelas
    FROM jadwal_kuliah jk
    JOIN dosen_mata_kuliah dmk ON jk.id_dosen_mk = dmk.id_dosen_mk
    JOIN mata_kuliah mk ON dmk.id_mk = mk.id_mk
    LEFT JOIN kelas k ON dmk.id_kelas = k.id_kelas
    WHERE dmk.id_dosen = '$id_dosen'
    ORDER BY jk.hari ASC, jk.jam_mulai ASC
");

$id_jadwal_filter = $_GET['id_jadwal'] ?? '';
$data_mahasiswa = null;
$jadwal_terpilih = null;
$riwayat_absensi = null;

if (!empty($id_jadwal_filter)) {

    $q_jadwal = mysqli_query($conn, "
        SELECT
            jk.*,
            dmk.id_kelas,
            mk.kode_mk,
            mk.nama_mk,
            k.kode_kelas
        FROM jadwal_kuliah jk
        JOIN dosen_mata_kuliah dmk
            ON jk.id_dosen_mk = dmk.id_dosen_mk
        JOIN mata_kuliah mk
            ON dmk.id_mk = mk.id_mk
        LEFT JOIN kelas k
            ON dmk.id_kelas = k.id_kelas
        WHERE jk.id_jadwal = '$id_jadwal_filter'
    ");

    $jadwal_terpilih = mysqli_fetch_assoc($q_jadwal);

    if ($jadwal_terpilih) {

        $id_kelas = $jadwal_terpilih['id_kelas'];

        $data_mahasiswa = mysqli_query($conn, "
            SELECT *
            FROM mahasiswa
            WHERE id_kelas = '$id_kelas'
            ORDER BY nama_lengkap ASC
        ");

        $riwayat_absensi = mysqli_query($conn, "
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
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Absensi - SATRIA</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="dashboard-layout">

    <?php include "../includes/sidebar_dosen.php"; ?>

    <main class="main-content">

        <div class="top-nav">
            <span>Absensi</span>
            <span><?= $dosen['nama_lengkap']; ?></span>
        </div>

        <h2 class="section-title">Pilih Jadwal untuk Absensi</h2>

        <form method="GET" class="form-card">
            <div class="form-group">
                <label>Jadwal Mengajar</label>
                <select name="id_jadwal" required>
                    <option value="">Pilih Jadwal</option>

                    <?php while($j = mysqli_fetch_assoc($data_jadwal)) { ?>
                        <option value="<?= $j['id_jadwal']; ?>"
                            <?= ($id_jadwal_filter == $j['id_jadwal']) ? 'selected' : ''; ?>>
                            <?= $j['kode_mk']; ?> - <?= $j['nama_mk']; ?>
                            | <?= $j['kode_kelas']; ?>
                            | <?= $j['hari']; ?>
                            | <?= $j['jam_mulai']; ?>-<?= $j['jam_selesai']; ?>
                            | <?= $j['ruangan']; ?>
                        </option>
                    <?php } ?>

                </select>
            </div>

            <button type="submit" class="btn-primary">Lihat Mahasiswa</button>
        </form>

        <?php if ($data_mahasiswa && $jadwal_terpilih) { ?>

            <h2 class="section-title">
                Absensi -
                <?= $jadwal_terpilih['kode_mk']; ?>
                <?= $jadwal_terpilih['nama_mk']; ?>
                (<?= $jadwal_terpilih['kode_kelas']; ?>)
            </h2>

            <section class="schedule-box">
                <div class="schedule-detail">
                    <p><strong>Tanggal:</strong> <?= date('Y-m-d'); ?></p>
                    <p><strong>Jadwal:</strong> <?= $jadwal_terpilih['hari']; ?>, <?= $jadwal_terpilih['jam_mulai']; ?> - <?= $jadwal_terpilih['jam_selesai']; ?></p>
                    <p><strong>Ruangan:</strong> <?= $jadwal_terpilih['ruangan']; ?></p>
                </div>
            </section>

            <form action="simpan_absensi.php" method="POST">

                <input type="hidden" name="id_jadwal" value="<?= $id_jadwal_filter; ?>">
                <input type="hidden" name="tanggal" value="<?= date('Y-m-d'); ?>">

                <div class="table-wrapper">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>NIM</th>
                                <th>Nama Mahasiswa</th>
                                <th>Status Kehadiran</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php
                            $no = 1;

                            if (mysqli_num_rows($data_mahasiswa) > 0) {
                                while($mhs = mysqli_fetch_assoc($data_mahasiswa)) {
                            ?>
                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td><?= $mhs['nim']; ?></td>
                                        <td><?= $mhs['nama_lengkap']; ?></td>
                                        <td>
                                            <div class="absensi-radio">

                                                <label>
                                                    <input type="radio"
                                                        name="status[<?= $mhs['id_mahasiswa']; ?>]"
                                                        value="Hadir"
                                                        checked>
                                                    Hadir
                                                </label>

                                                <label>
                                                    <input type="radio"
                                                        name="status[<?= $mhs['id_mahasiswa']; ?>]"
                                                        value="Izin">
                                                    Izin
                                                </label>

                                                <label>
                                                    <input type="radio"
                                                        name="status[<?= $mhs['id_mahasiswa']; ?>]"
                                                        value="Sakit">
                                                    Sakit
                                                </label>

                                                <label>
                                                    <input type="radio"
                                                        name="status[<?= $mhs['id_mahasiswa']; ?>]"
                                                        value="Alpha">
                                                    Alpha
                                                </label>

                                            </div>
                                        </td>
                                    </tr>
                            <?php
                                }
                            } else {
                            ?>
                                <tr>
                                    <td colspan="4">Belum ada mahasiswa di kelas ini.</td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>

                <button type="submit" class="btn-primary">
                    Simpan Absensi
                </button>

            </form>

            <?php if ($riwayat_absensi && mysqli_num_rows($riwayat_absensi) > 0) { ?>

                <h2 class="section-title">Riwayat Absensi</h2>

                <div class="table-wrapper">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>NIM</th>
                                <th>Nama Mahasiswa</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php
                            $no = 1;
                            while ($row = mysqli_fetch_assoc($riwayat_absensi)) {
                            ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= $row['tanggal']; ?></td>
                                    <td><?= $row['nim']; ?></td>
                                    <td><?= $row['nama_lengkap']; ?></td>
                                    <td><?= $row['status']; ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>

            <?php } ?>

        <?php } ?>

    </main>

</div>

</body>
</html>