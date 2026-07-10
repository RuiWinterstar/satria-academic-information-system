<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Kelola Pengumuman</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="dashboard-layout">

    <?php include "../includes/sidebar_admin.php"; 

    $data_pengumuman = mysqli_query($conn, "
        SELECT * FROM pengumuman
        ORDER BY created_at DESC
    ");
    
    ?>

    <main class="main-content">

        <h2 class="section-title">Tambah Pengumuman</h2>

        <form action="simpan_pengumuman.php" method="POST" class="form-card">

            <div class="form-group">
                <label>Judul</label>
                <input type="text" name="judul" required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Kategori</label>
                    <select name="kategori">
                        <option>Umum</option>
                        <option>Akademik</option>
                        <option>Ujian</option>
                        <option>Libur</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Target</label>
                    <select name="target">
                        <option value="semua">Semua</option>
                        <option value="mahasiswa">Mahasiswa</option>
                        <option value="dosen">Dosen</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Isi Pengumuman</label>
                <textarea name="isi" rows="6" required></textarea>
            </div>

            <button type="submit" class="btn-primary">Simpan Pengumuman</button>

        </form>

        <h2 class="section-title">Daftar Pengumuman</h2>

        <table class="data-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Target</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

            <?php
            $no = 1;
            while($row = mysqli_fetch_assoc($data_pengumuman)){
            ?>

                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $row['judul']; ?></td>
                    <td><?= $row['kategori']; ?></td>
                    <td><?= $row['target']; ?></td>
                    <td><?= $row['tanggal']; ?></td>

                    <td>
                        <a href="edit_pengumuman.php?id=<?= $row['id_pengumuman']; ?>" class="btn-edit">Edit</a>

                        <a href="hapus_pengumuman.php?id=<?= $row['id_pengumuman']; ?>"
                        class="btn-delete"
                        onclick="return confirm('Yakin mau hapus?')">
                            Hapus
                        </a>
                    </td>
                </tr>

            <?php } ?>

            </tbody>
        </table>
    </main>

</div>

</body>
</html>