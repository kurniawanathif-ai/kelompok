<?php
include 'koneksi.php';
include 'header.php';

$success = false;
$error = "";

// Auto-create upload folders
$upload_dirs = ['uploads', 'uploads/foto', 'uploads/ktp', 'uploads/ijazah', 'uploads/transkrip'];
foreach ($upload_dirs as $dir) {
    if (!file_exists($dir)) {
        @mkdir($dir, 0777, true);
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Tangkap data input
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $npm = mysqli_real_escape_string($koneksi, $_POST['npm']);
    $nik = mysqli_real_escape_string($koneksi, $_POST['nik']);
    $tempat_lahir = mysqli_real_escape_string($koneksi, $_POST['tempat_lahir']);
    $tanggal_lahir = mysqli_real_escape_string($koneksi, $_POST['tanggal_lahir']);
    $jenis_kelamin = mysqli_real_escape_string($koneksi, $_POST['jenis_kelamin']);
    $agama = mysqli_real_escape_string($koneksi, $_POST['agama']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    
    $asal_sekolah = mysqli_real_escape_string($koneksi, $_POST['asal_sekolah']);
    $jurusan = mysqli_real_escape_string($koneksi, $_POST['jurusan']);
    $tahun_lulus = intval($_POST['tahun_lulus']);
    $nilai_rata_rata = floatval($_POST['nilai_rata_rata']);
    
    $prodi = mysqli_real_escape_string($koneksi, $_POST['prodi']);
    $kelas = mysqli_real_escape_string($koneksi, $_POST['kelas']);
    $semester = intval($_POST['semester']);

    // Validasi file upload
    $foto_name = "";
    $ktp_name = "";
    $ijazah_name = "";
    $transkrip_name = "";
    
    $upload_ok = true;

    // Helper function for uploading
    function uploadFile($file_key, $subfolder, &$error_msg) {
        if (!isset($_FILES[$file_key]) || $_FILES[$file_key]['error'] == UPLOAD_ERR_NO_FILE) {
            return "";
        }
        
        $file = $_FILES[$file_key];
        $file_name = time() . '_' . rand(100,999) . '_' . basename($file['name']);
        $target_path = "uploads/" . $subfolder . "/" . $file_name;
        $file_ext = strtolower(pathinfo($target_path, PATHINFO_EXTENSION));
        
        // Cek extension
        $allowed_exts = ['jpg', 'jpeg', 'png', 'pdf'];
        if ($file_key == 'foto') {
            $allowed_exts = ['jpg', 'jpeg', 'png']; // Pas foto harus gambar
        }
        
        if (!in_array($file_ext, $allowed_exts)) {
            $error_msg = "Format file " . $file_key . " tidak didukung. Hanya file " . implode(', ', $allowed_exts) . " yang diperbolehkan.";
            return false;
        }
        
        // Cek ukuran file (max 2MB)
        if ($file['size'] > 2 * 1024 * 1024) {
            $error_msg = "Ukuran file " . $file_key . " terlalu besar (maksimal 2MB).";
            return false;
        }
        
        if (move_uploaded_file($file['tmp_name'], $target_path)) {
            return $file_name;
        } else {
            $error_msg = "Gagal mengunggah file " . $file_key . ". Periksa izin folder.";
            return false;
        }
    }

    // Eksekusi upload masing-masing berkas
    if ($upload_ok) {
        $foto_name = uploadFile('foto', 'foto', $error);
        if ($foto_name === false) $upload_ok = false;
    }
    if ($upload_ok) {
        $ktp_name = uploadFile('ktp', 'ktp', $error);
        if ($ktp_name === false) $upload_ok = false;
    }
    if ($upload_ok) {
        $ijazah_name = uploadFile('ijazah', 'ijazah', $error);
        if ($ijazah_name === false) $upload_ok = false;
    }
    if ($upload_ok) {
        $transkrip_name = uploadFile('transkrip', 'transkrip', $error);
        if ($transkrip_name === false) $upload_ok = false;
    }

    // Masukkan ke database jika validasi & upload berhasil
    if ($upload_ok) {
        $insert_query = "INSERT INTO mahasiswa (
            nama, npm, nik, tempat_lahir, tanggal_lahir, jenis_kelamin, agama, alamat, no_hp, email, 
            asal_sekolah, jurusan, tahun_lulus, nilai_rata_rata, prodi, kelas, semester, 
            foto, ktp, ijazah, transkrip, status
        ) VALUES (
            '$nama', '$npm', '$nik', '$tempat_lahir', '$tanggal_lahir', '$jenis_kelamin', '$agama', '$alamat', '$no_hp', '$email',
            '$asal_sekolah', '$jurusan', $tahun_lulus, $nilai_rata_rata, '$prodi', '$kelas', $semester,
            '$foto_name', '$ktp_name', '$ijazah_name', '$transkrip_name', 'Pending'
        )";

        if ($koneksi->query($insert_query)) {
            $success = true;
            $new_student_id = $koneksi->insert_id;
        } else {
            $error = "Gagal menyimpan data ke database: " . $koneksi->error;
        }
    }
}
?>

<section class="section-padding">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Pendaftaran Mahasiswa Baru</h2>
            <p class="section-subtitle">Lengkapi formulir di bawah ini dengan data asli Anda</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <?php if ($success): ?>
                    <div class="card-premium border-success text-center p-5 mb-4">
                        <i class="fa-solid fa-circle-check text-success fs-1 mb-3"></i>
                        <h3 class="fw-bold">Pendaftaran Berhasil!</h3>
                        <p class="text-muted col-md-8 mx-auto my-3">
                            Selamat! Data pendaftaran Anda atas nama <strong><?= htmlspecialchars($nama) ?></strong> telah berhasil tersimpan di sistem kami dengan status <strong>Pending (Menunggu Verifikasi Admin)</strong>.
                        </p>
                        <div class="d-flex justify-content-center gap-3 mt-4">
                            <a href="cetak.php?id=<?= $new_student_id ?>" target="_blank" class="btn btn-premium btn-premium-primary text-white">
                                <i class="fa-solid fa-print me-2"></i> Cetak Bukti Pendaftaran
                            </a>
                            <a href="data_pendaftar.php" class="btn btn-premium btn-premium-outline">
                                <i class="fa-solid fa-users me-2"></i> Lihat Data Pendaftar
                            </a>
                        </div>
                    </div>
                <?php else: ?>
                    
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fa-solid fa-circle-exclamation me-2"></i> <?= $error ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <form action="pendaftaran.php" method="POST" enctype="multipart/form-data" class="card-premium p-4 p-md-5">
                        <!-- SECTION 1: DATA PRIBADI -->
                        <h5 class="form-section-title"><i class="fa-solid fa-user me-2"></i> Data Pribadi</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label form-label-premium">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" name="nama" class="form-control form-control-premium" placeholder="Nama sesuai KTP/Ijazah" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label form-label-premium">NPM (Opsional / Transfer)</label>
                                <input type="text" name="npm" class="form-control form-control-premium" placeholder="Isi jika Anda mahasiswa pindahan/lanjutan">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label form-label-premium">NIK (Nomor Induk Kependudukan) <span class="text-danger">*</span></label>
                                <input type="text" name="nik" class="form-control form-control-premium" placeholder="16 digit NIK" required pattern="[0-9]{16}" title="NIK harus berupa 16 digit angka.">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label form-label-premium">Tempat Lahir <span class="text-danger">*</span></label>
                                <input type="text" name="tempat_lahir" class="form-control form-control-premium" placeholder="Kota lahir" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label form-label-premium">Tanggal Lahir <span class="text-danger">*</span></label>
                                <input type="date" name="tanggal_lahir" class="form-control form-control-premium" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label form-label-premium">Jenis Kelamin <span class="text-danger">*</span></label>
                                <select name="jenis_kelamin" class="form-select form-control-premium" required>
                                    <option value="">Pilih Jenis Kelamin</option>
                                    <option value="Laki-laki">Laki-laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label form-label-premium">Agama <span class="text-danger">*</span></label>
                                <select name="agama" class="form-select form-control-premium" required>
                                    <option value="">Pilih Agama</option>
                                    <option value="Islam">Islam</option>
                                    <option value="Kristen Protestan">Kristen Protestan</option>
                                    <option value="Katolik">Katolik</option>
                                    <option value="Hindu">Hindu</option>
                                    <option value="Buddha">Buddha</option>
                                    <option value="Khonghucu">Khonghucu</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label form-label-premium">Nomor HP / WhatsApp <span class="text-danger">*</span></label>
                                <input type="tel" name="no_hp" class="form-control form-control-premium" placeholder="08xxxxxxxxxx" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label form-label-premium">Alamat Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control form-control-premium" placeholder="email@domain.com" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label form-label-premium">Alamat Lengkap <span class="text-danger">*</span></label>
                                <textarea name="alamat" rows="3" class="form-control form-control-premium" placeholder="Nama Jalan, RT/RW, Dusun, Kelurahan, Kecamatan, Kota/Kabupaten, Provinsi" required></textarea>
                            </div>
                        </div>

                        <!-- SECTION 2: DATA PENDIDIKAN -->
                        <h5 class="form-section-title"><i class="fa-solid fa-graduation-cap me-2"></i> Data Pendidikan Terakhir</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label form-label-premium">Asal Sekolah <span class="text-danger">*</span></label>
                                <input type="text" name="asal_sekolah" class="form-control form-control-premium" placeholder="Nama SMA/SMK/MA/Sederajat" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label form-label-premium">Jurusan / Peminatan <span class="text-danger">*</span></label>
                                <input type="text" name="jurusan" class="form-control form-control-premium" placeholder="IPA / IPS / TKJ / Akuntansi / dll." required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label form-label-premium">Tahun Lulus <span class="text-danger">*</span></label>
                                <input type="number" name="tahun_lulus" class="form-control form-control-premium" placeholder="Contoh: 2025" required min="2000" max="2027">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label form-label-premium">Nilai Rata-rata Ujian/Rapor <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" name="nilai_rata_rata" class="form-control form-control-premium" placeholder="Skala 0 - 100, misal: 85.50" required min="0" max="100">
                            </div>
                        </div>

                        <!-- SECTION 3: PILIHAN KULIAH -->
                        <h5 class="form-section-title"><i class="fa-solid fa-building-columns me-2"></i> Pilihan Kuliah</h5>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label form-label-premium">Program Studi <span class="text-danger">*</span></label>
                                <select name="prodi" class="form-select form-control-premium" required>
                                    <option value="">Pilih Program Studi</option>
                                    <option value="Teknik Informatika">Teknik Informatika (S1)</option>
                                    <option value="Sistem Informasi">Sistem Informasi (S1)</option>
                                    <option value="Desain Komunikasi Visual">Desain Komunikasi Visual (S1)</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label form-label-premium">Kelas <span class="text-danger">*</span></label>
                                <select name="kelas" class="form-select form-control-premium" required>
                                    <option value="">Pilih Tipe Kelas</option>
                                    <option value="Pagi">Pagi (Reguler)</option>
                                    <option value="Malam">Malam (Karyawan)</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label form-label-premium">Semester Mulai <span class="text-danger">*</span></label>
                                <select name="semester" class="form-select form-control-premium" required>
                                    <option value="1">Semester 1 (Ganjil)</option>
                                    <option value="2">Semester 2 (Genap - Khusus Pindahan)</option>
                                </select>
                            </div>
                        </div>

                        <!-- SECTION 4: UPLOAD BERKAS -->
                        <h5 class="form-section-title"><i class="fa-solid fa-file-arrow-up me-2"></i> Upload Berkas (Maksimal 2MB per file)</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label form-label-premium">Pas Foto Formal <span class="text-danger">*</span> <small class="text-muted">(JPG, PNG)</small></label>
                                <input type="file" name="foto" class="form-control form-control-premium" accept=".jpg,.jpeg,.png" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label form-label-premium">KTP / Kartu Pelajar <span class="text-danger">*</span> <small class="text-muted">(JPG, PNG, PDF)</small></label>
                                <input type="file" name="ktp" class="form-control form-control-premium" accept=".jpg,.jpeg,.png,.pdf" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label form-label-premium">Ijazah Terakhir <span class="text-danger">*</span> <small class="text-muted">(JPG, PNG, PDF)</small></label>
                                <input type="file" name="ijazah" class="form-control form-control-premium" accept=".jpg,.jpeg,.png,.pdf" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label form-label-premium">Transkrip Nilai / Rapor <span class="text-danger">*</span> <small class="text-muted">(JPG, PNG, PDF)</small></label>
                                <input type="file" name="transkrip" class="form-control form-control-premium" accept=".jpg,.jpeg,.png,.pdf" required>
                            </div>
                        </div>

                        <div class="text-end mt-5">
                            <button type="reset" class="btn btn-premium btn-premium-outline me-2">Reset Form</button>
                            <button type="submit" class="btn btn-premium btn-premium-primary text-white">Kirim Pendaftaran <i class="fa-solid fa-paper-plane ms-2"></i></button>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
