<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koperasi Kejati Sumut</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/datatables.net-bs5@1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <style>
        :root {
            --green: #0F4C33;
            --green-dark: #07291B;
            --green-light: #1C6B4B;
            --gold: #D4AF37;
            --gold-soft: #E5C76B;
            --cream: #F6F5F0;
            --white: #FFFFFF;
            --text: #1E2923;
            --muted: #6C7771;
            --border: #E4DFD0;
            --table: #EFEAD8;
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        html, body {
            height: 100vh;
            margin: 0;
            overflow: hidden;
            background: var(--cream);
            font-family: 'Plus Jakarta Sans', 'Segoe UI', Tahoma, sans-serif;
            color: var(--text);
            -webkit-font-smoothing: antialiased;
        }

        /* SIDEBAR - DEEP OBSIDIAN EMERALD & CHAMPAGNE GOLD */
        .sidebar-container {
            height: 100vh;
            overflow-y: auto;
            background: var(--green-dark) !important;
            border-right: 1px solid rgba(212, 175, 55, 0.22);
            box-shadow: 4px 0 20px rgba(7, 41, 27, 0.18);
        }

        .sidebar {
            min-height: 100%;
            background: var(--green-dark) !important;
        }

        .sidebar .nav-link {
            color: rgba(240, 245, 242, 0.78) !important;
            padding: 10px 15px;
            margin-bottom: 4px;
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 500;
            letter-spacing: 0.01em;
            border-left: 3px solid transparent;
            transition: all 0.2s ease;
        }

        .sidebar .nav-link i {
            color: rgba(229, 199, 107, 0.75);
            transition: color 0.2s ease;
        }

        .sidebar .nav-link:hover {
            background: rgba(255, 255, 255, 0.06);
            color: #FFFFFF !important;
            transform: translateX(3px);
        }

        .sidebar .nav-link:hover i {
            color: var(--gold-soft);
        }

        .sidebar .nav-link.active {
            background: linear-gradient(90deg, rgba(212, 175, 55, 0.20) 0%, rgba(212, 175, 55, 0.05) 100%) !important;
            color: #FFFFFF !important;
            font-weight: 700;
            border-left: 3px solid var(--gold);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.08);
        }

        .sidebar .nav-link.active i {
            color: var(--gold-soft) !important;
        }

        .sidebar hr {
            border-color: rgba(212, 175, 55, 0.18) !important;
            opacity: 1;
        }

        .sidebar .logout-link {
            color: #F3D9D2 !important;
            background: rgba(220, 53, 69, 0.12);
            border: 1px solid rgba(220, 53, 69, 0.22);
        }

        .sidebar .logout-link i {
            color: #F3A69E !important;
        }

        .sidebar .logout-link:hover {
            background: rgba(220, 53, 69, 0.24);
            color: #FFFFFF !important;
        }

        /* KONTEN */
        .main-content-scroll {
            height: 100vh;
            overflow-y: auto;
            background: var(--cream);
        }

        /* NAVBAR */
        .top-navbar {
            background: #FFFFFF;
            border-bottom: 2px solid var(--gold);
            padding: 15px 30px;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 4px 16px rgba(7, 41, 27, 0.05);
        }

        .top-navbar h5 {
            color: var(--green-dark);
            letter-spacing: 0.02em;
        }

        .top-navbar small {
            color: var(--muted);
            font-variant-numeric: tabular-nums;
        }

        /* TULISAN */
        body, p, label, td, li {
            color: var(--text);
        }

        h1, h2, h3, h4, h5, h6 {
            color: var(--green-dark);
        }

        .fw-bold, .display-1, .display-2, .display-3, .display-4, .display-5, .display-6, .table td, .table th {
            font-variant-numeric: tabular-nums;
        }

        .text-muted {
            color: var(--muted) !important;
        }

        /* KARTU */
        .card {
            background: #FFFFFF;
            border: 1px solid var(--border);
            border-radius: 14px;
            box-shadow: 0 5px 18px rgba(7, 41, 27, 0.05);
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }

        .card:hover {
            border-color: rgba(212, 175, 55, 0.5);
            box-shadow: 0 8px 24px rgba(7, 41, 27, 0.08);
        }

        .card-title {
            color: var(--green-dark);
        }

        /* TOMBOL */
        .btn {
            border-radius: 9px;
            font-weight: 600;
            transition: all 0.18s ease;
        }

        .btn-success,
        .btn-primary {
            background: linear-gradient(135deg, var(--green-light) 0%, var(--green) 100%);
            border-color: var(--green);
            color: #FFFFFF;
        }

        .btn-success:hover,
        .btn-primary:hover {
            background: linear-gradient(135deg, var(--green) 0%, var(--green-dark) 100%);
            border-color: var(--green-dark);
            color: #FFFFFF;
        }

        /* TOMBOL AKSEN EMAS */
        .btn-warning {
            background: var(--gold);
            border-color: var(--gold);
            color: #1E2923;
        }

        /* TABEL */
        .table {
            color: var(--text);
            vertical-align: middle;
        }

        .table thead th,
        .table-dark th {
            background: var(--table) !important;
            color: var(--green-dark) !important;
            border-color: var(--border) !important;
            padding: 13px;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .table tbody td {
            color: var(--text);
        }

        .table tbody tr:hover {
            background: #F8F6F0;
        }

        /* FORM */
        .form-control,
        .form-select {
            background: #FFFFFF;
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--text);
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--gold);
            box-shadow: 0 0 0 .2rem rgba(212, 175, 55, 0.2);
        }

        /* BADGE */
        .badge.bg-success {
            background: var(--green) !important;
        }

        /* MODAL */
        .modal-header.bg-success {
            background: var(--green-dark) !important;
            border-bottom: 3px solid var(--gold);
        }

        .modal-content {
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
        }

        /* GARIS */
        hr {
            border-color: var(--border);
            opacity: 1;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .top-navbar {
                padding: 12px 15px;
            }

            .top-navbar .input-group {
                display: none;
            }
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
        <div class="col-md-4 col-lg-3 p-0 sidebar-container">
            <!-- BRAND / LOGO & TEKS -->
            <div class="text-center p-3 text-white">
                <div class="d-inline-block rounded-circle bg-white p-1 mb-2 shadow" style="width: 88px; height: 88px; overflow: hidden; border: 2px solid var(--gold);">
                    <img src="logo/logo.png" alt="Logo Koperasi" class="rounded-circle" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                
                <h6 class="fw-bold m-0" style="font-size: 0.85rem; letter-spacing: 0.6px; color: #FFFFFF;">KOPERASI PEMASARAN</h6>
                <small class="d-block fw-semibold mt-1" style="font-size: 0.68rem; line-height: 1.25; color: var(--gold-soft); letter-spacing: 0.3px;">ADHYAKSA MANDIRI BERSAMA</small>
                <small class="d-block fw-semibold" style="font-size: 0.68rem; line-height: 1.25; color: var(--gold-soft); letter-spacing: 0.3px;">SEJAHTERA BERSAMA</small>
                <span class="d-block mt-1 fw-semibold" style="font-size: 0.74rem; letter-spacing: 0.8px; color: rgba(255, 255, 255, 0.85);">SUMATERA UTARA</span>
                
                <div class="mt-3" style="border-bottom: 1px solid rgba(212, 175, 55, 0.25); margin-left: 15px; margin-right: 15px;"></div>
            </div>

            <?php include 'sidebar.php'; ?>
        </div>

        <!-- KONTEN KANAN -->
        <div class="col-md-8 col-lg-9 p-0 main-content-scroll">

            <!-- NAVBAR ATAS -->
            <div class="top-navbar d-flex justify-content-between align-items-center">

                <div>
                    <h5 class="fw-bold m-0">
                        KOPERASI KEJATISUMUT SYSTEM
                    </h5>

                    <small>
                        <i class="bi bi-calendar-event me-1"></i>
                        <?php echo date('l, d F Y'); ?>
                        |
                        <i class="bi bi-clock me-1"></i>
                        <span id="clock">00:00:00</span> WIB
                    </small>
                </div>

                <div class="d-flex align-items-center gap-3">

                    <div class="input-group input-group-sm" style="width:220px;">
                        <input type="text"
                               id="globalSearchInput"
                               class="form-control"
                               placeholder="Cari data global..."
                               value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>">

                        <button class="btn btn-success" id="globalSearchBtn" type="button" title="Cari data">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>

                    <div class="dropdown">
                        <a href="#"
                           class="d-flex align-items-center text-decoration-none dropdown-toggle text-dark fw-semibold"
                           id="dropdownUser1"
                           data-bs-toggle="dropdown"
                           aria-expanded="false">

                            <span class="me-2">KOPERASI KEJATISU</span>
                            <span class="badge bg-success">ADMIN</span>
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end shadow"
                            aria-labelledby="dropdownUser1">

                            <li>
                                <a class="dropdown-item" href="profil.php">
                                    <i class="bi bi-gear me-2"></i>
                                    Pengaturan
                                </a>
                            </li>

                            <li><hr class="dropdown-divider"></li>

                            <li>
                                <a class="dropdown-item text-danger fw-bold"
                                   href="logout.php">
                                    <i class="bi bi-box-arrow-right me-2"></i>
                                    Keluar
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- AREA KONTEN -->
            <main class="p-4">

                <!-- JAM DIGITAL & PENCARIAN GLOBAL -->
                <script>
                    function updateClock() {
                        const now = new Date();

                        const hours = String(now.getHours()).padStart(2, '0');
                        const minutes = String(now.getMinutes()).padStart(2, '0');
                        const seconds = String(now.getSeconds()).padStart(2, '0');

                        const clockElement = document.getElementById('clock');

                        if (clockElement) {
                            clockElement.textContent =
                                `${hours}:${minutes}:${seconds}`;
                        }
                    }

                    setInterval(updateClock, 1000);
                    updateClock();

                    document.addEventListener("DOMContentLoaded", function() {
                        const searchInput = document.getElementById('globalSearchInput');
                        const searchBtn = document.getElementById('globalSearchBtn');
                        if (!searchInput || !searchBtn) return;

                        function jalankanPencarianGlobal() {
                            const keyword = searchInput.value.trim();
                            if (!keyword) {
                                searchInput.focus();
                                return;
                            }
                            window.location.href = 'cari_global.php?q=' + encodeURIComponent(keyword);
                        }

                        searchBtn.addEventListener('click', jalankanPencarianGlobal);
                        searchInput.addEventListener('keydown', function(e) {
                            if (e.key === 'Enter') {
                                e.preventDefault();
                                jalankanPencarianGlobal();
                            }
                        });
                    });
                </script>