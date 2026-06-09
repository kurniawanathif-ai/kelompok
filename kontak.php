<?php
include 'koneksi.php';
include 'header.php';

$message_sent = false;
$error_message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Validasi sederhana form kontak
    $nama = strip_tags(trim($_POST['name']));
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $subjek = strip_tags(trim($_POST['subject']));
    $pesan = strip_tags(trim($_POST['message']));

    if (!empty($nama) && !empty($email) && !empty($pesan)) {
        // Karena ini web demo, kita simulasikan pengiriman pesan berhasil
        $message_sent = true;
    } else {
        $error_message = "Harap isi semua kolom dengan benar.";
    }
}
?>

<section class="section-padding">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Kontak dan Lokasi</h2>
            <p class="section-subtitle">Ada pertanyaan? Silakan hubungi kami atau kunjungi kampus kami</p>
        </div>

        <div class="row g-5">
            <!-- Info Kontak -->
            <div class="col-lg-5">
                <h4 class="fw-bold mb-4 text-secondary">Hubungi Universitas</h4>
                
                <div class="d-flex flex-column gap-4">
                    <div class="card-premium p-4 d-flex align-items-start gap-3">
                        <span class="badge bg-primary-soft p-3 rounded"><i class="fa-solid fa-location-dot text-primary fs-4"></i></span>
                        <div>
                            <h6 class="fw-bold mb-1">Alamat Kampus Utama</h6>
                            <p class="text-muted small mb-0">Jl. Raya Kampus No. 12, Kebayoran Baru, Jakarta Selatan, 12130</p>
                        </div>
                    </div>
                    
                    <div class="card-premium p-4 d-flex align-items-start gap-3">
                        <span class="badge bg-teal-soft p-3 rounded"><i class="fa-solid fa-phone text-teal fs-4"></i></span>
                        <div>
                            <h6 class="fw-bold mb-1">Telepon & WhatsApp</h6>
                            <p class="text-muted small mb-0">(021) 1234-5678 (Call Center)</p>
                            <p class="text-muted small mb-0">+62 812-3456-7890 (WhatsApp PMB)</p>
                        </div>
                    </div>

                    <div class="card-premium p-4 d-flex align-items-start gap-3">
                        <span class="badge bg-warning-soft p-3 rounded"><i class="fa-solid fa-envelope text-warning fs-4"></i></span>
                        <div>
                            <h6 class="fw-bold mb-1">Email Informasi</h6>
                            <p class="text-muted small mb-0">info@univcampus.ac.id</p>
                            <p class="text-muted small mb-0">pmb@univcampus.ac.id (Panitia PMB)</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Hubungi Kami -->
            <div class="col-lg-7">
                <div class="card-premium p-4">
                    <h4 class="fw-bold mb-3">Kirim Pesan</h4>
                    <p class="small text-muted mb-4">Tim PMB kami akan membalas pertanyaan Anda dalam waktu maksimal 1x24 jam kerja.</p>

                    <?php if ($message_sent): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fa-solid fa-circle-check me-2"></i> Terima kasih! Pesan Anda telah terkirim ke sistem kami.
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($error_message)): ?>
                        <div class="alert alert-danger" role="alert">
                            <i class="fa-solid fa-circle-exclamation me-2"></i> <?= $error_message ?>
                        </div>
                    <?php endif; ?>

                    <form action="kontak.php" method="POST">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label form-label-premium">Nama Lengkap</label>
                                <input type="text" name="name" class="form-control form-control-premium" placeholder="Masukkan nama Anda" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label form-label-premium">Alamat Email</label>
                                <input type="email" name="email" class="form-control form-control-premium" placeholder="nama@email.com" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label form-label-premium">Subjek</label>
                                <input type="text" name="subject" class="form-control form-control-premium" placeholder="Tanyakan tentang pendaftaran, beasiswa, dll." required>
                            </div>
                            <div class="col-12">
                                <label class="form-label form-label-premium">Pesan / Pertanyaan</label>
                                <textarea name="message" rows="4" class="form-control form-control-premium" placeholder="Tuliskan detail pertanyaan Anda di sini..." required></textarea>
                            </div>
                            <div class="col-12 mt-4 text-end">
                                <button type="submit" class="btn btn-premium btn-premium-primary px-4">Kirim Pesan <i class="fa-solid fa-paper-plane ms-2"></i></button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Peta Lokasi (Embed Google Map) -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="card-premium overflow-hidden shadow">
                    <div class="card-header-premium">
                        <i class="fa-solid fa-map me-2"></i> Peta Lokasi Kampus Utama
                    </div>
                    <!-- Google Maps Embed Code (Sleek Placeholder or simple iframe) -->
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.2731804797434!2d106.8043685153215!3d-6.227694362723652!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f14fc1d491c1%3A0x8e5781a7db848be2!2sSudirman%20Central%20Business%20District!5e0!3m2!1sid!2sid!4v1680000000000!5m2!1sid!2sid" 
                        width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
