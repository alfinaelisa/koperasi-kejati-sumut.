<?php
// layout.php - Template utama untuk semua modul
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'Koperasi Kejati Sumut'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .sidebar { min-height: 100vh; background-color: #003822; color: white; }
        .sidebar .nav-link { color: #e2e8f0; padding: 10px 15px; margin-bottom: 4px; border-radius: 8px; font-weight: 500; font-size: 14px; display: flex; align-items: center; gap: 10px; transition: all 0.2s ease; }
        .sidebar .nav-link:hover { color: #ffffff; background-color: rgba(255, 255, 255, 0.08); }
        .sidebar .nav-link.active { color: #1a1a1a !important; background-color: #d4a339 !important; font-weight: 700; }
        .top-navbar { background-color: #ffffff; border-bottom: 1px solid #e5e7eb; padding: 15px 30px; }
        .card-custom { border: none; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); }
    </style>
</head>
<body>

    <div class="container-fluid">
        <div class="row">
            
            <!-- Memanggil Sidebar yang Seragam -->
            <?php include 'sidebar.php'; ?>

            <!-- Konten Kanan -->
            <div class="col-md-9 ms-sm-auto col-lg-10 p-0">
                <!-- Top Navbar Seragam -->
                <div class="top-navbar d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="fw-bold m-0 text-dark">KOPERASI KEJATISUMUT SYSTEM</h6>
                        <small class="text-muted"><?php echo date('l, d F Y'); ?></small>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <div class="text-end">
                            <span class="d-block fw-bold text-dark fs-7">Petugas Koperasi</span>
                            <small class="text-muted">Kejati Sumut</small>
                        </div>
                        <i class="bi bi-person-circle fs-2 text-secondary"></i>
                    </div>
                </div>

                <!-- Bagian Isi Halaman yang Dinamis -->
                <main class="p-4">
                    <?php 
                        if (isset($content_file) && file_exists($content_file)) {
                            include $content_file;
                        } else {
                            echo '<div class="alert alert-danger">Konten tidak ditemukan!</div>';
                        }
                    ?>
                </main>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>