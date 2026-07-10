<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>

<aside class="sidebar">

    <div class="logo">SATRIA</div>

    <a href="../admin/dashboard_admin.php"
       class="<?= ($current_page == 'dashboard_admin.php') ? 'active' : ''; ?>">
        Dashboard
    </a>

    <details class="sidebar-dropdown"
        <?= ($current_page == 'mahasiswa.php' || $current_page == 'krs.php' || $current_page == 'khs.php') ? 'open' : ''; ?>>

        <summary>Mahasiswa</summary>

        <a href="../admin/mahasiswa.php"
        class="<?= ($current_page == 'mahasiswa.php') ? 'active' : ''; ?>">
            Data Mahasiswa
        </a>

        <a href="../admin/krs.php"
        class="<?= ($current_page == 'krs.php') ? 'active' : ''; ?>">
            KRS
        </a>

        <a href="../admin/khs.php"
        class="<?= ($current_page == 'khs.php') ? 'active' : ''; ?>">
            KHS / Nilai
        </a>

        <a href="../admin/absensi.php"
            class="<?= ($current_page == 'absensi.php') ? 'active' : ''; ?>">
            Absensi
        </a>

    </details>

    <details class="sidebar-dropdown"
        <?= (
            $current_page == 'dosen.php' ||
            $current_page == 'penugasan_dosen.php' ||
            $current_page == 'jadwal_mengajar.php' ||
            $current_page == 'riwayat_mengajar_dosen.php'
        ) ? 'open' : ''; ?>>

        <summary>Dosen</summary>

        <a href="../admin/dosen.php"
        class="<?= ($current_page == 'dosen.php') ? 'active' : ''; ?>">
            Data Dosen
        </a>

        <a href="../admin/penugasan_dosen.php"
        class="<?= ($current_page == 'penugasan_dosen.php') ? 'active' : ''; ?>">
            Penugasan Dosen
        </a>

        <a href="../admin/jadwal_kuliah.php"
        class="<?= ($current_page == 'jadwal_kuliah.php') ? 'active' : ''; ?>">
            Jadwal Mengajar
        </a>

        <a href="../admin/riwayat_mengajar_dosen.php"
            class="<?= ($current_page == 'riwayat_mengajar_dosen.php') ? 'active' : ''; ?>">
                Riwayat Mengajar
        </a>

    </details>

    <a href="../admin/mata_kuliah.php"
       class="<?= ($current_page == 'mata_kuliah.php') ? 'active' : ''; ?>">
        Mata Kuliah
    </a>

    <details class="sidebar-dropdown" 
        <?= ($current_page == 'jadwal_kuliah.php' || $current_page == 'jadwal_ujian.php') ? 'open' : ''; ?>>

        <summary>Jadwal</summary>

        <a href="../admin/jadwal_kuliah.php"
        class="<?= ($current_page == 'jadwal_kuliah.php') ? 'active' : ''; ?>">
            Jadwal Kuliah
        </a>

        <a href="../admin/jadwal_ujian.php"
        class="<?= ($current_page == 'jadwal_ujian.php') ? 'active' : ''; ?>">
            Jadwal Ujian
        </a>

    </details>

    <a href="../admin/pengumuman.php"
       class="<?= ($current_page == 'pengumuman.php') ? 'active' : ''; ?>">
        Pengumuman
    </a>

    <a href="../admin/profil.php"
       class="<?= ($current_page == 'profil.php') ? 'active' : ''; ?>">
        Profil
    </a>

    <a href="../auth/logout.php" class="logout">
        Logout
    </a>

</aside>