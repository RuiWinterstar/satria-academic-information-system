<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>

<aside class="sidebar">

    <div class="logo">SATRIA</div>

    <a href="../dosen/dashboard_dosen.php"
       class="<?= ($current_page == 'dashboard_dosen.php') ? 'active' : ''; ?>">
        Dashboard
    </a>

    <a href="../dosen/jadwal_mengajar.php"
       class="<?= ($current_page == 'jadwal_mengajar.php') ? 'active' : ''; ?>">
        Jadwal Mengajar
    </a>

    <a href="../dosen/riwayat_mengajar.php"
        class="<?= ($current_page == 'riwayat_mengajar.php') ? 'active' : ''; ?>">
        Riwayat Mengajar
    </a>

    <a href="../dosen/absensi.php"
       class="<?= ($current_page == 'absensi.php') ? 'active' : ''; ?>">
        Absensi
    </a>

    <a href="../dosen/nilai.php"
       class="<?= ($current_page == 'nilai.php') ? 'active' : ''; ?>">
        Input Nilai
    </a>

    <a href="../dosen/pengumuman.php"
       class="<?= ($current_page == 'pengumuman.php') ? 'active' : ''; ?>">
        Pengumuman
    </a>

    <a href="../dosen/profil_dosen.php"
       class="<?= ($current_page == 'profil_dosen.php') ? 'active' : ''; ?>">
        Profil
    </a>

    <a href="../auth/logout.php" class="logout">
        Logout
    </a>

</aside>