<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<div class="sidebar d-flex flex-column flex-shrink-0 p-3 h-100">

    <!-- MENU UTAMA -->
    <ul class="nav nav-pills flex-column mb-auto">

        <li class="nav-item mb-1">
            <a href="index.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
                <i class="bi bi-speedometer2 me-2"></i>Beranda
            </a>
        </li>

        <li class="nav-item mb-1">
            <a href="anggota.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'anggota.php' ? 'active' : ''; ?>">
                <i class="bi bi-folder me-2"></i>Daftar Anggota
            </a>
        </li>

        <li class="nav-item mb-1">
            <a href="pengurus.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'pengurus.php' ? 'active' : ''; ?>">
                <i class="bi bi-person-badge me-2"></i>Daftar Pengurus
            </a>
        </li>

        <li class="nav-item mb-1">
            <a href="pengawas.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'pengawas.php' ? 'active' : ''; ?>">
                <i class="bi bi-eye me-2"></i>Daftar Pengawas
            </a>
        </li>

        <li class="nav-item mb-1">
            <a href="karyawan.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'karyawan.php' ? 'active' : ''; ?>">
                <i class="bi bi-people me-2"></i>Manager & Karyawan
            </a>
        </li>

        <li class="nav-item mb-1">
            <a href="simpanan.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'simpanan.php' ? 'active' : ''; ?>">
                <i class="bi bi-cash-stack me-2"></i>Simpanan Anggota
            </a>
        </li>

        <li class="nav-item mb-1">
            <a href="inventaris.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'inventaris.php' ? 'active' : ''; ?>">
                <i class="bi bi-box-seam me-2"></i>Inventaris Koperasi
            </a>
        </li>

        <li class="nav-item mb-1">
            <a href="surat.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'surat.php' ? 'active' : ''; ?>">
                <i class="bi bi-envelope me-2"></i>Surat Keluar / Masuk
            </a>
        </li>

        <li class="nav-item mb-1">
            <a href="tamu.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'tamu.php' ? 'active' : ''; ?>">
                <i class="bi bi-journal-bookmark me-2"></i>Buku Tamu
            </a>
        </li>

        <li class="nav-item mb-1">
            <a href="rapat_anggota.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'rapat_anggota.php' ? 'active' : ''; ?>">
                <i class="bi bi-file-earmark-text me-2"></i>Rapat Anggota
            </a>
        </li>

        <li class="nav-item mb-1">
            <a href="rapat_pengurus.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'rapat_pengurus.php' ? 'active' : ''; ?>">
                <i class="bi bi-file-earmark-text me-2"></i>Rapat Pengurus
            </a>
        </li>

        <hr>

        <li class="nav-item mb-1">
            <a href="kejadian.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'kejadian.php' ? 'active' : ''; ?>">
                <i class="bi bi-exclamation-triangle me-2"></i>Kejadian Penting
            </a>
        </li>

        <li class="nav-item mb-1">
            <a href="catatan_pengawas.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'catatan_pengawas.php' ? 'active' : ''; ?>">
                <i class="bi bi-question-circle me-2"></i>Pertanyaan Pengawas
            </a>
        </li>

        <li class="nav-item mb-1">
            <a href="saran.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'saran.php' ? 'active' : ''; ?>">
                <i class="bi bi-chat-square-text me-2"></i>Saran Anggota
            </a>
        </li>

        <li class="nav-item mb-1">
            <a href="rapat_pengawas.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'rapat_pengawas.php' ? 'active' : ''; ?>">
                <i class="bi bi-file-earmark-text me-2"></i>Rapat Pengawas
            </a>
        </li>

        <li class="nav-item mb-1">
            <a href="anjuran_pejabat.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'anjuran_pejabat.php' ? 'active' : ''; ?>">
                <i class="bi bi-file-earmark-text me-2"></i>Anjuran Pejabat
            </a>
        </li>

        <li class="nav-item mb-1">
            <a href="agenda_surat.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'agenda_surat.php' ? 'active' : ''; ?>">
                <i class="bi bi-journal-bookmark-fill me-2"></i> Agenda & Ekspedisi Surat
            </a>
        </li>

        <li class="nav-item mb-1">
            <a href="anjuran_instansi.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'anjuran_instansi.php' ? 'active' : ''; ?>">
                <i class="bi bi-file-earmark-text me-2"></i>Anjuran Instansi Lain
            </a>
        </li>

        <li class="nav-item mb-1">
            <a href="profil.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'profil.php' ? 'active' : ''; ?>">
                <i class="bi bi-gear me-2"></i>Pengaturan Profil
            </a>
        </li>

    </ul>

    <hr>

    <!-- KELUAR SISTEM -->
    <div>
        <a href="logout.php"
           class="nav-link logout-link fw-bold rounded-2">
            <i class="bi bi-box-arrow-right me-2"></i>
            Keluar Sistem
        </a>
    </div>

</div>