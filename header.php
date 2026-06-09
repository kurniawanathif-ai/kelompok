<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Penerimaan Mahasiswa Baru Kampus Unggul - Sistem Pendaftaran Online Praktis, Cepat, dan Terintegrasi dengan QR Code Absensi Dosen.">
    <title>Penerimaan Mahasiswa Baru | Kampus Unggul</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Custom Style CSS -->
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>

    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-premium no-print">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fa-solid fa-graduation-cap me-2 text-primary-soft"></i>UNIV<span>CAMPUS</span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link <?= ($current_page == 'index.php') ? 'active' : '' ?>" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#profil">Profil Kampus</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($current_page == 'pendaftaran.php') ? 'active' : '' ?>" href="pendaftaran.php">Pendaftaran</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($current_page == 'data_pendaftar.php') ? 'active' : '' ?>" href="data_pendaftar.php">Data Pendaftar</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($current_page == 'absensi_dosen.php') ? 'active' : '' ?>" href="absensi_dosen.php">Absensi QR Dosen</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($current_page == 'kontak.php') ? 'active' : '' ?>" href="kontak.php">Kontak</a>
                    </li>
                    <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                        <?php if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true): ?>
                            <a class="nav-link nav-link-btn" href="admin_dashboard.php">
                                <i class="fa-solid fa-gauge me-1"></i> Dashboard Admin
                            </a>
                        <?php else: ?>
                            <a class="nav-link nav-link-btn" href="admin_login.php">
                                <i class="fa-solid fa-user-lock me-1"></i> Login Admin
                            </a>
                        <?php endif; ?>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
