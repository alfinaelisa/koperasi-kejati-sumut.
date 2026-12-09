<?php
session_start();
include 'koneksi.php';

$error = '';

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    // Cek tabel mana yang benar-benar ada di database Anda secara otomatis
    $tabel_tersedia = '';
    $daftar_tabel = ['admin', 'users', 'user', 'petugas', 'pengurus', 'karyawan'];
    
    foreach ($daftar_tabel as $tabel) {
        $cek = mysqli_query($koneksi, "SHOW TABLES LIKE '$tabel'");
        if ($cek && mysqli_num_rows($cek) > 0) {
            $tabel_tersedia = $tabel;
            break;
        }
    }

    if ($tabel_tersedia != '') {
        $result = mysqli_query($koneksi, "SELECT * FROM $tabel_tersedia WHERE username = '$username'");
        if ($result && mysqli_num_rows($result) === 1) {
            $row = mysqli_fetch_assoc($result);
            // Cek password (bisa teks biasa atau MD5)
            if ($password == $row['password'] || md5($password) == $row['password']) {
                $_SESSION['login'] = true;
                $_SESSION['nama'] = isset($row['nama']) ? $row['nama'] : 'Administrator';
                $_SESSION['level'] = isset($row['level']) ? $row['level'] : 'ADMIN';
                header("Location: index.php");
                exit;
            }
        }
    }
    $error = "Username atau Password salah!";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Koperasi Kejati Sumut</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(rgba(0, 34, 20, 0.75), rgba(0, 34, 20, 0.75)), url('bg.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-card {
            background: #d6dfdf;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(43, 38, 38, 0.4);
            width: 100%;
            max-width: 420px;
            padding: 40px 30px;
        }
        .login-logo {
            width: 70px;
            height: auto;
            margin-bottom: 15px;
        }
        .btn-success {
            background-color: #131412;
            border-color: #003822;
            padding: 10px;
            font-weight: 600;
        }
        .btn-success:hover {
            background-color: #014d2e;
            border-color: #014d2e;
        }
    </style>
</head>
<body>

    <div class="login-card text-center">
        <!-- Logo Resmi di atas kotak putih -->
        <img src="logo/logo.png" alt="Logo Kejati" class="login-logo">
        
        <h4 class="fw-bold text-dark mb-1">KOPERASI KEJATI</h4>
        <p class="text-muted small mb-4">Silakan login untuk masuk ke sistem</p>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger py-2 small mb-3">
                <i class="bi bi-exclamation-triangle-fill me-1"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST" class="text-start">
            <div class="mb-3">
                <label class="form-label small fw-bold text-secondary">Username</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-person text-muted"></i></span>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan username" required autocomplete="off">
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label small fw-bold text-secondary">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-lock text-muted"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                </div>
            </div>

            <button type="submit" name="login" class="btn btn-success w-100 shadow-sm">
                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk Sistem
            </button>
        </form>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>