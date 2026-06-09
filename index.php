<?php
include 'koneksi.php';
include 'header.php';

// Ambil statistik real-time dari database
$count_mhs = 0;
$count_dosen = 0;

$mhs_query = $koneksi->query("SELECT COUNT(*) as total FROM mahasiswa WHERE status = 'Diterima'");
if ($mhs_query) {
    $row = $mhs_query->fetch_assoc();
    $count_mhs = $row['total'];
}

$dosen_query = $koneksi->query("SELECT COUNT(*) as total FROM dosen");
if ($dosen_query) {
    $row = $dosen_query->fetch_assoc();
    $count_dosen = $row['total'];
}
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="badge bg-primary px-3 py-2 rounded-pill mb-3">Pendaftaran Tahun Ajaran 2026/2027</span>
                <h1 class="hero-title">Raih Masa Depan Gemilang Bersama <span>UnivCampus</span></h1>
                <p class="hero-desc">Membuka pendaftaran mahasiswa baru dengan kurikulum berbasis industri, dosen profesional berpengalaman, dan fasilitas teknologi kelas dunia.</p>
                <div class="d-flex gap-3">
                    <a href="pendaftaran.php" class="btn btn-premium btn-premium-primary text-white">Daftar Sekarang <i class="fa-solid fa-arrow-right ms-2"></i></a>
                    <a href="#profil" class="btn btn-premium btn-premium-outline">Pelajari Lebih Lanjut</a>
                </div>
            </div>
            <div class="col-lg-6">
                <!-- SVG / Visual Element for Campus Hero -->
                <div class="p-3 text-center">
                    <svg viewBox="0 0 500 400" width="100%" height="auto" class="rounded-3 shadow-lg" style="background: rgba(30, 41, 59, 0.5); border: 1px solid rgba(255, 255, 255, 0.1);">
                        <defs>
                            <linearGradient id="grad1" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" style="stop-color:#2563eb;stop-opacity:1" />
                                <stop offset="100%" style="stop-color:#0d9488;stop-opacity:1" />
                            </linearGradient>
                        </defs>
                        <!-- Campus building representation -->
                        <rect x="50" y="280" width="400" height="80" rx="5" fill="#1e293b" />
                        <rect x="70" y="160" width="360" height="120" fill="#334155" />
                        <rect x="150" y="60" width="200" height="100" fill="#475569" />
                        <!-- Windows -->
                        <rect x="180" y="80" width="30" height="40" rx="3" fill="#93c5fd" />
                        <rect x="235" y="80" width="30" height="40" rx="3" fill="#93c5fd" />
                        <rect x="290" y="80" width="30" height="40" rx="3" fill="#93c5fd" />
                        
                        <rect x="100" y="180" width="40" height="40" rx="3" fill="#93c5fd" />
                        <rect x="160" y="180" width="40" height="40" rx="3" fill="#93c5fd" />
                        <rect x="220" y="180" width="40" height="40" rx="3" fill="#93c5fd" />
                        <rect x="280" y="180" width="40" height="40" rx="3" fill="#93c5fd" />
                        <rect x="340" y="180" width="40" height="40" rx="3" fill="#93c5fd" />
                        <!-- Pillars -->
                        <line x1="100" y1="280" x2="100" y2="360" stroke="#64748b" stroke-width="8" />
                        <line x1="200" y1="280" x2="200" y2="360" stroke="#64748b" stroke-width="8" />
                        <line x1="300" y1="280" x2="300" y2="360" stroke="#64748b" stroke-width="8" />
                        <line x1="400" y1="280" x2="400" y2="360" stroke="#64748b" stroke-width="8" />
                        <!-- Large Gate -->
                        <path d="M 220 360 A 30 30 0 0 1 280 360 Z" fill="url(#grad1)" />
                        <!-- Graduation Cap decoration -->
                        <path d="M 250 20 L 290 35 L 250 50 L 210 35 Z" fill="#60a5fa" />
                        <path d="M 220 39 L 220 55 C 220 60, 280 60, 280 55 L 280 39" fill="#3b82f6" />
                        <path d="M 290 35 L 295 55" stroke="#f59e0b" stroke-width="3" fill="none" />
                        <circle cx="295" cy="55" r="3" fill="#f59e0b" />
                    </svg>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-5 bg-white border-bottom border-light">
    <div class="container">
        <div class="row text-center g-4">
            <div class="col-md-3 col-6">
                <div class="p-3">
                    <h2 class="fw-extrabold text-primary mb-1">A+</h2>
                    <p class="text-muted small mb-0">Akreditasi Kampus</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="p-3">
                    <h2 class="fw-extrabold text-primary mb-1"><?= 1200 + $count_mhs ?>+</h2>
                    <p class="text-muted small mb-0">Mahasiswa Terdaftar</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="p-3">
                    <h2 class="fw-extrabold text-primary mb-1"><?= 48 + $count_dosen ?>+</h2>
                    <p class="text-muted small mb-0">Dosen Pengajar</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="p-3">
                    <h2 class="fw-extrabold text-primary mb-1">98%</h2>
                    <p class="text-muted small mb-0">Tingkat Serapan Kerja</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Profil Kampus Section -->
<section id="profil" class="section-padding">
    <div class="container">
        <div class="text-center">
            <h2 class="section-title">Profil Kampus</h2>
            <p class="section-subtitle">Mengenal lebih dekat lingkungan belajar terbaik untuk masa depan Anda</p>
        </div>
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <h3 class="fw-bold mb-4 text-secondary">Visi & Misi</h3>
                <div class="mb-4">
                    <h5 class="fw-semibold text-primary"><i class="fa-solid fa-eye me-2"></i> Visi</h5>
                    <p class="text-muted">Menjadi perguruan tinggi unggul di Asia Tenggara yang mengintegrasikan kecerdasan buatan, teknologi mutakhir, dan etos kerja profesional dalam mencetak inovator masa depan.</p>
                </div>
                <div>
                    <h5 class="fw-semibold text-primary"><i class="fa-solid fa-bullseye me-2"></i> Misi</h5>
                    <ul class="text-muted ps-3">
                        <li class="mb-2">Menyelenggarakan pendidikan berkualitas tinggi berbasis teknologi industri global.</li>
                        <li class="mb-2">Mendorong riset terapan inovatif yang memberikan solusi praktis bagi masyarakat.</li>
                        <li class="mb-2">Menjalin kolaborasi global dengan institusi pendidikan dan korporasi internasional.</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card-premium p-4">
                    <h4 class="fw-bold mb-3"><i class="fa-solid fa-graduation-cap me-2 text-primary"></i> Program Studi Unggulan</h4>
                    <p class="small text-muted mb-4">Pilih program studi yang sesuai dengan bakat dan minat Anda untuk memulai perjalanan karier impian:</p>
                    <div class="d-flex flex-column gap-3">
                        <div class="d-flex align-items-start gap-3 border-bottom pb-2">
                            <span class="badge bg-primary-soft p-3 rounded"><i class="fa-solid fa-code text-primary fs-5"></i></span>
                            <div>
                                <h6 class="mb-1 fw-bold">Teknik Informatika (S1)</h6>
                                <p class="small text-muted mb-0">Pemrograman, Kecerdasan Buatan (AI), Cybersecurity, & Web Development.</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-start gap-3 border-bottom pb-2">
                            <span class="badge bg-teal-soft p-3 rounded"><i class="fa-solid fa-network-wired text-teal fs-5"></i></span>
                            <div>
                                <h6 class="mb-1 fw-bold">Sistem Informasi (S1)</h6>
                                <p class="small text-muted mb-0">Analisis Data, Manajemen Database, Tata Kelola IT Korporat.</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-start gap-3 pb-2">
                            <span class="badge bg-warning-soft p-3 rounded"><i class="fa-solid fa-bullhorn text-warning fs-5"></i></span>
                            <div>
                                <h6 class="mb-1 fw-bold">Desain Komunikasi Visual (S1)</h6>
                                <p class="small text-muted mb-0">Multimedia, Animasi 3D, Grafis UI/UX, Desain Kreatif.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Galeri Kampus Section -->
<section id="galeri" class="section-padding bg-light border-top border-bottom border-light">
    <div class="container">
        <div class="text-center">
            <h2 class="section-title">Galeri Kampus</h2>
            <p class="section-subtitle">Visualisasi fasilitas pendukung perkuliahan dan kegiatan mahasiswa</p>
        </div>
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="gallery-item">
                    <svg class="gallery-img" viewBox="0 0 350 250" style="background:#3b82f6;">
                        <text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle" fill="#fff" font-size="20" font-weight="bold">Laboratorium Komputer</text>
                    </svg>
                    <div class="gallery-overlay">
                        <h5 class="text-white fw-bold mb-1">Lab Komputer Spek Tinggi</h5>
                        <p class="small text-white-50 mb-0">Dilengkapi PC berspesifikasi tinggi untuk kecerdasan buatan.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="gallery-item">
                    <svg class="gallery-img" viewBox="0 0 350 250" style="background:#0d9488;">
                        <text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle" fill="#fff" font-size="20" font-weight="bold">Perpustakaan Digital</text>
                    </svg>
                    <div class="gallery-overlay">
                        <h5 class="text-white fw-bold mb-1">Perpustakaan Digital</h5>
                        <p class="small text-white-50 mb-0">Akses jutaan jurnal ilmiah internasional & buku cetak lengkap.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="gallery-item">
                    <svg class="gallery-img" viewBox="0 0 350 250" style="background:#f59e0b;">
                        <text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle" fill="#fff" font-size="20" font-weight="bold">Ruang Kuliah Teater</text>
                    </svg>
                    <div class="gallery-overlay">
                        <h5 class="text-white fw-bold mb-1">Ruang Kuliah Teater</h5>
                        <p class="small text-white-50 mb-0">Nyaman, ber-AC, proyektor laser, dan sistem audio premium.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call To Action (Pendaftaran) -->
<section class="section-padding bg-dark text-white position-relative" style="background: linear-gradient(135deg, #090d16 0%, #111827 100%) !important;">
    <div class="container text-center py-4">
        <h2 class="fw-bold mb-3">Siap Bergabung dengan Keluarga Besar UnivCampus?</h2>
        <p class="text-muted col-lg-8 mx-auto mb-4">Proses pendaftaran mudah, cepat, dan sepenuhnya online. Ikuti seleksi nilai rata-rata raport atau tes potensi akademik.</p>
        <a href="pendaftaran.php" class="btn btn-premium btn-premium-primary text-white py-3 px-5 fs-5">Daftar Sekarang <i class="fa-solid fa-arrow-pointer ms-2"></i></a>
    </div>
</section>

<?php include 'footer.php'; ?>
