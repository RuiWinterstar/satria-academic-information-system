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

$data_penugasan = mysqli_query($conn, "
    SELECT
        dmk.id_dosen_mk,
        mk.kode_mk,
        mk.nama_mk,
        k.kode_kelas
    FROM dosen_mata_kuliah dmk
    JOIN mata_kuliah mk ON dmk.id_mk = mk.id_mk
    LEFT JOIN kelas k ON dmk.id_kelas = k.id_kelas
    WHERE dmk.id_dosen = '$id_dosen'
    ORDER BY mk.nama_mk ASC
");

$id_dosen_mk_filter = $_GET['id_dosen_mk'] ?? '';
$data_mahasiswa = null;
$data_mk_terpilih = null;
$data_nilai = null;

if (!empty($id_dosen_mk_filter)) {

    $q_mk = mysqli_query($conn, "
        SELECT 
            dmk.id_mk,
            dmk.id_kelas,
            mk.kode_mk,
            mk.nama_mk,
            k.kode_kelas
        FROM dosen_mata_kuliah dmk
        JOIN mata_kuliah mk ON dmk.id_mk = mk.id_mk
        LEFT JOIN kelas k ON dmk.id_kelas = k.id_kelas
        WHERE dmk.id_dosen_mk = '$id_dosen_mk_filter'
        AND dmk.id_dosen = '$id_dosen'
    ");

    $data_mk_terpilih = mysqli_fetch_assoc($q_mk);

    if ($data_mk_terpilih) {
        $id_kelas = $data_mk_terpilih['id_kelas'];
        $id_mk = $data_mk_terpilih['id_mk'];

        $data_mahasiswa = mysqli_query($conn, "
            SELECT *
            FROM mahasiswa
            WHERE id_kelas = '$id_kelas'
            ORDER BY nama_lengkap ASC
        ");

        $data_nilai = mysqli_query($conn, "
            SELECT
                nilai.*,
                mahasiswa.nim,
                mahasiswa.nama_lengkap
            FROM nilai
            JOIN mahasiswa ON nilai.id_mahasiswa = mahasiswa.id_mahasiswa
            WHERE nilai.id_dosen = '$id_dosen'
            AND nilai.id_mk = '$id_mk'
            ORDER BY mahasiswa.nama_lengkap ASC
        ");
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Input Nilai - SATRIA</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="dashboard-layout">

    <?php include "../includes/sidebar_dosen.php"; ?>

    <main class="main-content">

        <div class="top-nav">
            <span>Input Nilai</span>
            <span><?= $dosen['nama_lengkap']; ?></span>
        </div>

        <h2 class="section-title">Pilih Kelas dan Mata Kuliah</h2>

        <form method="GET" class="form-card">
            <div class="form-group">
                <label>Mata Kuliah / Kelas</label>

                <select name="id_dosen_mk" required>
                    <option value="">Pilih Mata Kuliah</option>

                    <?php while($p = mysqli_fetch_assoc($data_penugasan)) { ?>
                        <option value="<?= $p['id_dosen_mk']; ?>"
                            <?= ($id_dosen_mk_filter == $p['id_dosen_mk']) ? 'selected' : ''; ?>>
                            <?= $p['kode_mk']; ?> - <?= $p['nama_mk']; ?>
                            | <?= $p['kode_kelas']; ?>
                        </option>
                    <?php } ?>

                </select>
            </div>

            <button type="submit" class="btn-primary">Lihat Mahasiswa</button>
        </form>

        <?php if ($data_mahasiswa && $data_mk_terpilih) { ?>

            <h2 class="section-title">
                Daftar Mahasiswa - 
                <?= $data_mk_terpilih['kode_mk']; ?> 
                <?= $data_mk_terpilih['nama_mk']; ?> 
                (<?= $data_mk_terpilih['kode_kelas']; ?>)
            </h2>

            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIM</th>
                            <th>Nama Mahasiswa</th>
                            <th>Aksi</th>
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
                                        <a href="input_nilai.php?id_mahasiswa=<?= $mhs['id_mahasiswa']; ?>&id_mk=<?= $data_mk_terpilih['id_mk']; ?>&id_dosen=<?= $id_dosen; ?>"
                                           class="btn-edit">
                                            Input Nilai
                                        </a>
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

            <?php if ($data_nilai) { ?>

                <h2 class="section-title">Rekap Nilai</h2>

                <div class="table-wrapper">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>NIM</th>
                                <th>Nama</th>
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
                            <?php
                            $no = 1;

                            if (mysqli_num_rows($data_nilai) > 0) {
                                while ($row = mysqli_fetch_assoc($data_nilai)) {
                            ?>
                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td><?= $row['nim']; ?></td>
                                        <td><?= $row['nama_lengkap']; ?></td>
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
                            } else {
                            ?>
                                <tr>
                                    <td colspan="10">Belum ada nilai yang diinput untuk mata kuliah ini.</td>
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