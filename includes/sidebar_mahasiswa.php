<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>

<aside class="sidebar">

    <div class="logo">SATRIA</div>

    <a href="../mahasiswa/dashboard_mahasiswa.php"
       class="<?= ($current_page == 'dashboard_mahasiswa.php') ? 'active' : ''; ?>">
        Dashboard
    </a>

    <a href="../mahasiswa/jadwal_kuliah.php"
       class="<?= ($current_page == 'jadwal_kuliah.php') ? 'active' : ''; ?>">
        Jadwal Kuliah
    </a>

    <a href="../mahasiswa/absensi.php"
        class="<?= ($current_page == 'absensi.php') ? 'active' : ''; ?>">
            Absensi
    </a>

    <a href="../mahasiswa/jadwal_ujian.php"
       class="<?= ($current_page == 'jadwal_ujian.php') ? 'active' : ''; ?>">
        Jadwal Ujian
    </a>

    <a href="../mahasiswa/krs.php"
       class="<?= ($current_page == 'krs.php') ? 'active' : ''; ?>">
        KRS
    </a>

    <a href="../mahasiswa/khs.php"
       class="<?= ($current_page == 'khs.php') ? 'active' : ''; ?>">
        KHS / Nilai
    </a>

    <a href="../mahasiswa/pengumuman.php"
       class="<?= ($current_page == 'pengumuman.php') ? 'active' : ''; ?>">
        Pengumuman
    </a>

    <a href="../mahasiswa/profil.php"
       class="<?= ($current_page == 'profil.php') ? 'active' : ''; ?>">
        Profil
    </a>

    <a href="../auth/logout.php" class="logout">
        Logout
    </a>

</aside>