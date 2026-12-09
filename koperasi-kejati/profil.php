<?php
session_start();
include 'koneksi.php';

// Cek apakah user sudah login atau belum
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$pesan = '';
$error = '';

// Cari tabel yang aktif di database
$tabel_tersedia = 'admin';
$daftar_tabel = ['users', 'user', 'admin', 'petugas', 'pengurus', 'karyawan'];
foreach ($daftar_tabel as $t) {
    $cek = mysqli_query($koneksi, "SHOW TABLES LIKE '$t'");
    if ($cek && mysqli_num_rows($cek) > 0) {
        $tabel_tersedia = $t;
        break;
    }
}

// Cari tahu nama kolom untuk nama dan username di tabel tersebut
$kolom_nama = 'nama';
$daftar_kolom_nama = ['nama', 'nama_lengkap', 'fullname', 'nama_user'];
foreach ($daftar_kolom_nama as $kn) {
    $cek_kolom = mysqli_query($koneksi, "SHOW COLUMNS FROM $tabel_tersedia LIKE '$kn'");
    if ($cek_kolom && mysqli_num_rows($cek_kolom) > 0) {
        $kolom_nama = $kn;
        break;
    }
}

$kolom_user = 'username';
$daftar_kolom_user = ['username', 'user', 'email'];
foreach ($daftar_kolom_user as $ku) {
    $cek_kuser = mysqli_query($koneksi, "SHOW COLUMNS FROM $tabel_tersedia LIKE '$ku'");
    if ($cek_kuser && mysqli_num_rows($cek_kuser) > 0) {
        $kolom_user = $ku;
        break;
    }
}

// Ambil data user yang sedang login
$current_user = isset($_SESSION['nama']) ? $_SESSION['nama'] : '';
$query_data = mysqli_query($koneksi, "SELECT * FROM $tabel_tersedia LIMIT 1");
$data_admin = mysqli_fetch_assoc($query_data);

// Proses saat tombol simpan diklik
if (isset($_POST['update'])) {
    $nama_baru = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $password_baru = $_POST['password'];

    if (!empty($password_baru)) {
        // Jika password diisi
        $sql = "UPDATE $tabel_tersedia SET $kolom_nama = '$nama_baru', password = '$password_baru'";
    } else {
        // Jika password kosong
        $sql = "UPDATE $tabel_tersedia SET $kolom_nama = '$nama_baru'";
    }

    if (mysqli_query($koneksi, $sql)) {
        $_SESSION['nama'] = $nama_baru;
        $pesan = "Profil berhasil diperbarui!";
    } else {
        $error = "Gagal memperbarui profil: " . mysqli_error($koneksi);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Profil - Koperasi Kejati Sumut</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .navbar-custom {
            background-color: #003822;
        }
        .card-profile {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }
        .btn-success {
            background-color: #003822;
            border-color: #003822;
        }
        .btn-success:hover {
            background-color: #014d2e;
            border-color: #014d2e;
        }
    </style>
</head>
<body>

    <!-- Navbar Atas -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom shadow-sm py-3">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                <i class="bi bi-building me-2"></i> Koperasi Kejati Sumut
            </a>
            <div class="ms-auto">
                <a href="index.php" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
                </a>
            </div>
        </div>
    </nav>

    <!-- Konten Utama -->
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card card-profile p-4">
                    <div class="text-center mb-4">
                        <div class="bg-light text-success rounded-circle d-inline-flex p-3 mb-2 shadow-sm">
                            <i class="bi bi-person-gear fs-1"></i>
                        </div>
                        <h4 class="fw-bold text-dark">Pengaturan Profil</h4>
                        <p class="text-muted small">Kelola informasi akun Administrator Anda</p>
                    </div>

                    <?php if (!empty($pesan)): ?>
                        <div class="alert alert-success py-2 small">
                            <i class="bi bi-check-circle-fill me-1"></i> <?php echo $pesan; ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger py-2 small">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i> <?php echo $error; ?>
                        </div>
                    <?php endif; ?>

                    <form action="" method="POST">
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">Nama Lengkap / Administrator</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-person text-muted"></i></span>
                                <input type="text" name="nama" class="form-control" value="<?php echo isset($data_admin[$kolom_nama]) ? $data_admin[$kolom_nama] : (isset($_SESSION['nama']) ? $_SESSION['nama'] : ''); ?>" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold text-secondary">Password Baru <span class="text-muted fw-normal">(Kosongkan jika tidak ingin mengubah password)</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-lock text-muted"></i></span>
                                <input type="password" name="password" class="form-control" placeholder="Masukkan password baru jika ingin mengubah">
                            </div>
                        </div>

                        <button type="submit" name="update" class="btn btn-success w-100 shadow-sm py-2 fw-semibold">
                            <i class="bi bi-save me-1"></i> Simpan Perubahan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>