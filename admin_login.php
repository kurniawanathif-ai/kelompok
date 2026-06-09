<?php
include 'koneksi.php';

$error = "";

// Cek jika sudah login, langsung ke dashboard
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: admin_dashboard.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($koneksi, trim($_POST['username']));
    $password = trim($_POST['password']);

    if (!empty($username) && !empty($password)) {
        // Cari admin di database
        $query = $koneksi->query("SELECT * FROM admin WHERE username = '$username'");
        
        if ($query && $query->num_rows > 0) {
            $admin = $query->fetch_assoc();
            
            // Verifikasi password hash
            if (password_verify($password, $admin['password'])) {
                // Set session
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_id'] = $admin['id_admin'];
                $_SESSION['admin_username'] = $admin['username'];
                $_SESSION['admin_nama'] = $admin['nama_lengkap'];
                
                header("Location: admin_dashboard.php");
                exit;
            } else {
                $error = "Kata sandi yang Anda masukkan salah.";
            }
        } else {
            $error = "Username admin tidak terdaftar.";
        }
    } else {
        $error = "Harap masukkan username dan password.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrator | PMB Kampus</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Custom Style CSS -->
    <link href="assets/css/style.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%) !important;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                
                <!-- Logo & Title -->
                <div class="text-center mb-4 text-white">
                    <h2 class="fw-bold"><i class="fa-solid fa-graduation-cap me-2 text-primary"></i>UNIV<span>CAMPUS</span></h2>
                    <p class="small text-muted">Panel Administrator PMB & Absensi Dosen</p>
                </div>

                <!-- Login Card -->
                <div class="card-premium p-4 p-md-5" style="border: 1px solid rgba(255, 255, 255, 0.1); background: rgba(30, 41, 59, 0.7); backdrop-filter: blur(12px);">
                    <h4 class="fw-bold mb-4 text-white"><i class="fa-solid fa-lock me-2 text-primary"></i>Login Admin</h4>
                    
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert" style="background-color: rgba(239, 68, 68, 0.15); border-color: rgba(239, 68, 68, 0.2); color: #fca5a5;">
                            <i class="fa-solid fa-circle-exclamation me-2"></i> <?= $error ?>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <form action="admin_login.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label form-label-premium text-white-50">Username</label>
                            <div class="input-group">
                                <span class="input-group-text bg-transparent border-secondary text-white-50"><i class="fa-solid fa-user"></i></span>
                                <input type="text" name="username" class="form-control form-control-premium bg-transparent text-white border-secondary" placeholder="Masukkan username admin" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label form-label-premium text-white-50">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-transparent border-secondary text-white-50"><i class="fa-solid fa-key"></i></span>
                                <input type="password" name="password" class="form-control form-control-premium bg-transparent text-white border-secondary" placeholder="Masukkan password" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-premium btn-premium-primary text-white w-100 py-3 mb-3">
                            Masuk Ke Dashboard <i class="fa-solid fa-right-to-bracket ms-2"></i>
                        </button>
                        
                        <div class="text-center">
                            <a href="index.php" class="text-white-50 small text-decoration-none"><i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Beranda</a>
                        </div>
                    </form>
                </div>
                
                <div class="text-center mt-4 text-white-50 small">
                    <p>&copy; <?= date('Y') ?> Universitas Campus. Default Login: admin / admin123</p>
                </div>

            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
