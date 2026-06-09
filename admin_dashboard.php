<?php
include 'koneksi.php';

// Proteksi Session Admin
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit;
}

// Proses Logout
if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_destroy();
    header("Location: admin_login.php");
    exit;
}

$alert_success = "";
$alert_error = "";

// --- PROSES MODERASI PENDAFTAR ---
if (isset($_POST['update_status'])) {
    $mhs_id = intval($_POST['mhs_id']);
    $status = mysqli_real_escape_string($koneksi, $_POST['status']);
    
    // Jika Diterima dan belum memiliki NPM, kita bisa menggenerate NPM unik secara otomatis!
    if ($status == 'Diterima') {
        // Cek jika sudah punya NPM
        $check_mhs = $koneksi->query("SELECT npm, prodi FROM mahasiswa WHERE id = $mhs_id");
        $mhs_data = $check_mhs->fetch_assoc();
        if (empty($mhs_data['npm'])) {
            // Generate NPM otomatis based on year and prodi code
            // Informatika: 2611... Sistem Informasi: 2612... DKV: 2613...
            $year = date('y');
            $prodi_code = "10";
            if ($mhs_data['prodi'] == 'Teknik Informatika') $prodi_code = "11";
            elseif ($mhs_data['prodi'] == 'Sistem Informasi') $prodi_code = "12";
            elseif ($mhs_data['prodi'] == 'Desain Komunikasi Visual') $prodi_code = "13";
            
            // Urutan count
            $seq_query = $koneksi->query("SELECT COUNT(*) as total FROM mahasiswa WHERE npm LIKE '$year$prodi_code%'");
            $seq_row = $seq_query->fetch_assoc();
            $seq = str_pad($seq_row['total'] + 1, 4, '0', STR_PAD_LEFT);
            
            $generated_npm = $year . $prodi_code . $seq;
            $koneksi->query("UPDATE mahasiswa SET status = '$status', npm = '$generated_npm' WHERE id = $mhs_id");
        } else {
            $koneksi->query("UPDATE mahasiswa SET status = '$status' WHERE id = $mhs_id");
        }
    } else {
        $koneksi->query("UPDATE mahasiswa SET status = '$status' WHERE id = $mhs_id");
    }
    $alert_success = "Status kelulusan pendaftar berhasil diperbarui.";
}

// Hapus Pendaftar
if (isset($_POST['delete_mhs'])) {
    $mhs_id = intval($_POST['mhs_id']);
    
    // Hapus file fisik terlebih dahulu
    $file_query = $koneksi->query("SELECT foto, ktp, ijazah, transkrip FROM mahasiswa WHERE id = $mhs_id");
    if ($file_query && $file_query->num_rows > 0) {
        $files = $file_query->fetch_assoc();
        @unlink("uploads/foto/" . $files['foto']);
        @unlink("uploads/ktp/" . $files['ktp']);
        @unlink("uploads/ijazah/" . $files['ijazah']);
        @unlink("uploads/transkrip/" . $files['transkrip']);
    }
    
    if ($koneksi->query("DELETE FROM mahasiswa WHERE id = $mhs_id")) {
        $alert_success = "Data pendaftar berhasil dihapus dari sistem.";
    } else {
        $alert_error = "Gagal menghapus data: " . $koneksi->error;
    }
}

// --- PROSES KELOLA DOSEN ---
if (isset($_POST['add_dosen'])) {
    $nama_dosen = mysqli_real_escape_string($koneksi, trim($_POST['nama_dosen']));
    $nidn = mysqli_real_escape_string($koneksi, trim($_POST['nidn']));
    
    if (!empty($nama_dosen) && !empty($nidn)) {
        // QRCode bernilai NIDN dosen tersebut
        $insert = $koneksi->query("INSERT INTO dosen (nama_dosen, nidn, qr_code) VALUES ('$nama_dosen', '$nidn', '$nidn')");
        if ($insert) {
            $alert_success = "Dosen baru berhasil ditambahkan.";
        } else {
            $alert_error = "Gagal menambahkan dosen (NIDN mungkin sudah terdaftar).";
        }
    } else {
        $alert_error = "Lengkapi nama dosen dan NIDN.";
    }
}

if (isset($_POST['delete_dosen'])) {
    $id_dosen = intval($_POST['id_dosen']);
    if ($koneksi->query("DELETE FROM dosen WHERE id_dosen = $id_dosen")) {
        $alert_success = "Data dosen berhasil dihapus.";
    } else {
        $alert_error = "Gagal menghapus dosen: " . $koneksi->error;
    }
}

// --- RESET ABSENSI LOG ---
if (isset($_POST['clear_absensi'])) {
    if ($koneksi->query("TRUNCATE TABLE absensi")) {
        $alert_success = "Log absensi dosen berhasil dibersihkan.";
    } else {
        $alert_error = "Gagal meriset log absensi: " . $koneksi->error;
    }
}

// Menentukan tab aktif
$tab = isset($_GET['tab']) ? $_GET['tab'] : 'pendaftar';

// Query Data
$list_mhs = $koneksi->query("SELECT * FROM mahasiswa ORDER BY tanggal_daftar DESC");
$list_dosen = $koneksi->query("SELECT * FROM dosen ORDER BY nama_dosen ASC");
$list_absensi = $koneksi->query("SELECT a.*, d.nama_dosen, d.nidn FROM absensi a JOIN dosen d ON a.id_dosen = d.id_dosen ORDER BY a.tanggal DESC, a.jam_masuk DESC");

// Hitung Statistik Dashboard
$total_pendaftar = $koneksi->query("SELECT COUNT(*) as t FROM mahasiswa")->fetch_assoc()['t'];
$total_pending = $koneksi->query("SELECT COUNT(*) as t FROM mahasiswa WHERE status = 'Pending'")->fetch_assoc()['t'];
$total_diterima = $koneksi->query("SELECT COUNT(*) as t FROM mahasiswa WHERE status = 'Diterima'")->fetch_assoc()['t'];
$total_dosen = $koneksi->query("SELECT COUNT(*) as t FROM dosen")->fetch_assoc()['t'];

include 'header.php';
?>

<div class="dashboard-wrapper">
    <!-- Sidebar -->
    <div class="dashboard-sidebar no-print">
        <div class="px-3 py-2 text-white border-bottom border-secondary border-opacity-25 mb-4">
            <h6 class="fw-bold mb-0 text-white"><i class="fa-solid fa-circle-user text-success me-2"></i><?= htmlspecialchars($_SESSION['admin_nama']) ?></h6>
            <span class="small text-muted">Administrator</span>
        </div>
        <nav class="nav flex-column">
            <a class="nav-link <?= ($tab == 'pendaftar') ? 'active' : '' ?>" href="admin_dashboard.php?tab=pendaftar">
                <i class="fa-solid fa-users"></i> Kelola Pendaftar
            </a>
            <a class="nav-link <?= ($tab == 'dosen') ? 'active' : '' ?>" href="admin_dashboard.php?tab=dosen">
                <i class="fa-solid fa-chalkboard-user"></i> Kelola Dosen
            </a>
            <a class="nav-link <?= ($tab == 'absensi') ? 'active' : '' ?>" href="admin_dashboard.php?tab=absensi">
                <i class="fa-solid fa-clipboard-user"></i> Log Absensi Dosen
            </a>
            <hr class="border-secondary opacity-25">
            <a class="nav-link text-danger" href="admin_dashboard.php?action=logout">
                <i class="fa-solid fa-right-from-bracket"></i> Keluar (Logout)
            </a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="dashboard-content">
        <div class="container-fluid">
            
            <!-- Alert Info -->
            <?php if (!empty($alert_success)): ?>
                <div class="alert alert-success alert-dismissible fade show no-print" role="alert">
                    <i class="fa-solid fa-circle-check me-2"></i> <?= $alert_success ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            <?php if (!empty($alert_error)): ?>
                <div class="alert alert-danger alert-dismissible fade show no-print" role="alert">
                    <i class="fa-solid fa-circle-exclamation me-2"></i> <?= $alert_error ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- Dashboard Stats Row -->
            <div class="row g-4 mb-5 no-print">
                <div class="col-xl-3 col-sm-6">
                    <div class="stat-card">
                        <div>
                            <span class="text-muted small">Total Pendaftar</span>
                            <h3 class="fw-bold mb-0 mt-1"><?= $total_pendaftar ?></h3>
                        </div>
                        <div class="stat-card-icon bg-primary-soft">
                            <i class="fa-solid fa-users"></i>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6">
                    <div class="stat-card">
                        <div>
                            <span class="text-muted small">Awaiting Review</span>
                            <h3 class="fw-bold mb-0 mt-1"><?= $total_pending ?></h3>
                        </div>
                        <div class="stat-card-icon bg-warning-soft">
                            <i class="fa-solid fa-hourglass-half"></i>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6">
                    <div class="stat-card">
                        <div>
                            <span class="text-muted small">Diterima</span>
                            <h3 class="fw-bold mb-0 mt-1"><?= $total_diterima ?></h3>
                        </div>
                        <div class="stat-card-icon bg-teal-soft">
                            <i class="fa-solid fa-circle-check"></i>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6">
                    <div class="stat-card">
                        <div>
                            <span class="text-muted small">Jumlah Dosen</span>
                            <h3 class="fw-bold mb-0 mt-1"><?= $total_dosen ?></h3>
                        </div>
                        <div class="stat-card-icon bg-danger-soft">
                            <i class="fa-solid fa-chalkboard-user"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ================= TAB: PENDAFTAR ================= -->
            <?php if ($tab == 'pendaftar'): ?>
                <div class="card-premium overflow-hidden">
                    <div class="card-header-premium">
                        <i class="fa-solid fa-users me-2"></i> Manajemen Kelulusan Mahasiswa Baru
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Nama Pendaftar</th>
                                    <th>Program Studi</th>
                                    <th>Rata-rata Nilai</th>
                                    <th>Tgl Daftar</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-end pe-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($list_mhs && $list_mhs->num_rows > 0): ?>
                                    <?php while($mhs = $list_mhs->fetch_assoc()): ?>
                                        <tr>
                                            <td class="ps-4">
                                                <div class="fw-bold"><?= htmlspecialchars($mhs['nama']) ?></div>
                                                <div class="small text-muted">NIK: <?= htmlspecialchars($mhs['nik']) ?><?= !empty($mhs['npm']) ? " | NPM: " . htmlspecialchars($mhs['npm']) : "" ?></div>
                                            </td>
                                            <td>
                                                <div><?= htmlspecialchars($mhs['prodi']) ?></div>
                                                <div class="small text-muted">Kelas <?= htmlspecialchars($mhs['kelas']) ?></div>
                                            </td>
                                            <td><span class="fw-semibold text-primary"><?= number_format($mhs['nilai_rata_rata'], 2) ?></span></td>
                                            <td><?= date('d M Y', strtotime($mhs['tanggal_daftar'])) ?></td>
                                            <td class="text-center">
                                                <?php if ($mhs['status'] == 'Diterima'): ?>
                                                    <span class="badge bg-success">Diterima</span>
                                                <?php elseif ($mhs['status'] == 'Ditolak'): ?>
                                                    <span class="badge bg-danger">Ditolak</span>
                                                <?php else: ?>
                                                    <span class="badge bg-warning text-dark">Pending</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-end pe-4">
                                                <div class="d-flex justify-content-end gap-1">
                                                    <!-- Trigger Modal Detail -->
                                                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#detailModal<?= $mhs['id'] ?>">
                                                        <i class="fa-solid fa-eye"></i> Detail
                                                    </button>
                                                    
                                                    <!-- Form Cepat Ubah Status -->
                                                    <form action="admin_dashboard.php?tab=pendaftar" method="POST" class="d-inline">
                                                        <input type="hidden" name="mhs_id" value="<?= $mhs['id'] ?>">
                                                        <input type="hidden" name="update_status" value="1">
                                                        <?php if ($mhs['status'] != 'Diterima'): ?>
                                                            <button type="submit" name="status" value="Diterima" class="btn btn-sm btn-success" title="Terima Mahasiswa">
                                                                <i class="fa-solid fa-check"></i>
                                                            </button>
                                                        <?php endif; ?>
                                                        <?php if ($mhs['status'] != 'Ditolak'): ?>
                                                            <button type="submit" name="status" value="Ditolak" class="btn btn-sm btn-danger" title="Tolak Mahasiswa">
                                                                <i class="fa-solid fa-xmark"></i>
                                                            </button>
                                                        <?php endif; ?>
                                                    </form>
                                                    
                                                    <!-- Form Hapus -->
                                                    <form action="admin_dashboard.php?tab=pendaftar" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus permanen data pendaftar ini?');">
                                                        <input type="hidden" name="mhs_id" value="<?= $mhs['id'] ?>">
                                                        <button type="submit" name="delete_mhs" class="btn btn-sm btn-outline-danger">
                                                            <i class="fa-solid fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>

                                        <!-- MODAL DETAIL PENDAFTAR -->
                                        <div class="modal fade" id="detailModal<?= $mhs['id'] ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                                <div class="modal-content">
                                                    <div class="modal-header bg-dark text-white">
                                                        <h5 class="modal-title fw-bold"><i class="fa-solid fa-circle-info me-2"></i> Detail Pendaftaran: <?= htmlspecialchars($mhs['nama']) ?></h5>
                                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body p-4">
                                                        <div class="row g-4">
                                                            <div class="col-md-4 text-center">
                                                                <h6 class="fw-bold mb-3 border-bottom pb-2">Pas Foto</h6>
                                                                <?php if (!empty($mhs['foto']) && file_exists('uploads/foto/' . $mhs['foto'])): ?>
                                                                    <img src="uploads/foto/<?= htmlspecialchars($mhs['foto']) ?>" class="img-fluid rounded border shadow-sm mb-3" style="max-height: 200px; object-fit: cover;">
                                                                <?php else: ?>
                                                                    <div class="bg-light border rounded d-flex align-items-center justify-content-center mx-auto" style="width: 150px; height: 180px;">
                                                                        <span class="text-muted small">Tidak ada foto</span>
                                                                    </div>
                                                                <?php endif; ?>
                                                                
                                                                <h6 class="fw-bold mt-4 mb-2 border-bottom pb-2">Berkas Pendukung</h6>
                                                                <div class="d-flex flex-column gap-2 text-start">
                                                                    <?php if (!empty($mhs['ktp']) && file_exists('uploads/ktp/' . $mhs['ktp'])): ?>
                                                                        <a href="uploads/ktp/<?= htmlspecialchars($mhs['ktp']) ?>" target="_blank" class="btn btn-xs btn-outline-secondary btn-sm text-start"><i class="fa-solid fa-address-card me-2"></i> Lihat KTP / Pelajar</a>
                                                                    <?php endif; ?>
                                                                    <?php if (!empty($mhs['ijazah']) && file_exists('uploads/ijazah/' . $mhs['ijazah'])): ?>
                                                                        <a href="uploads/ijazah/<?= htmlspecialchars($mhs['ijazah']) ?>" target="_blank" class="btn btn-xs btn-outline-secondary btn-sm text-start"><i class="fa-solid fa-graduation-cap me-2"></i> Lihat Ijazah Terakhir</a>
                                                                    <?php endif; ?>
                                                                    <?php if (!empty($mhs['transkrip']) && file_exists('uploads/transkrip/' . $mhs['transkrip'])): ?>
                                                                        <a href="uploads/transkrip/<?= htmlspecialchars($mhs['transkrip']) ?>" target="_blank" class="btn btn-xs btn-outline-secondary btn-sm text-start"><i class="fa-solid fa-file-invoice me-2"></i> Lihat Transkrip Nilai</a>
                                                                    <?php endif; ?>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-8">
                                                                <h6 class="fw-bold border-bottom pb-2 text-primary">Data Pribadi</h6>
                                                                <table class="table table-sm table-borderless small">
                                                                    <tr><td style="width: 120px;" class="text-muted">Nama Lengkap</td><td>: <strong><?= htmlspecialchars($mhs['nama']) ?></strong></td></tr>
                                                                    <tr><td class="text-muted">NIK</td><td>: <?= htmlspecialchars($mhs['nik']) ?></td></tr>
                                                                    <tr><td class="text-muted">NPM</td><td>: <?= !empty($mhs['npm']) ? htmlspecialchars($mhs['npm']) : "-" ?></td></tr>
                                                                    <tr><td class="text-muted">TTL</td><td>: <?= htmlspecialchars($mhs['tempat_lahir']) ?>, <?= date('d F Y', strtotime($mhs['tanggal_lahir'])) ?></td></tr>
                                                                    <tr><td class="text-muted">Jenis Kelamin</td><td>: <?= htmlspecialchars($mhs['jenis_kelamin']) ?></td></tr>
                                                                    <tr><td class="text-muted">Agama</td><td>: <?= htmlspecialchars($mhs['agama']) ?></td></tr>
                                                                    <tr><td class="text-muted">Email</td><td>: <?= htmlspecialchars($mhs['email']) ?></td></tr>
                                                                    <tr><td class="text-muted">No. HP</td><td>: <?= htmlspecialchars($mhs['no_hp']) ?></td></tr>
                                                                    <tr><td class="text-muted">Alamat</td><td>: <?= htmlspecialchars($mhs['alamat']) ?></td></tr>
                                                                </table>

                                                                <h6 class="fw-bold border-bottom pb-2 mt-4 text-primary">Pendidikan & Pilihan Kuliah</h6>
                                                                <table class="table table-sm table-borderless small">
                                                                    <tr><td style="width: 120px;" class="text-muted">Asal Sekolah</td><td>: <?= htmlspecialchars($mhs['asal_sekolah']) ?></td></tr>
                                                                    <tr><td class="text-muted">Jurusan Sekolah</td><td>: <?= htmlspecialchars($mhs['jurusan']) ?></td></tr>
                                                                    <tr><td class="text-muted">Tahun Lulus</td><td>: <?= $mhs['tahun_lulus'] ?></td></tr>
                                                                    <tr><td class="text-muted">Rata-rata Nilai</td><td>: <span class="fw-bold text-success"><?= number_format($mhs['nilai_rata_rata'], 2) ?></span></td></tr>
                                                                    <tr><td class="text-muted">Program Studi</td><td>: <strong><?= htmlspecialchars($mhs['prodi']) ?></strong></td></tr>
                                                                    <tr><td class="text-muted">Kelas</td><td>: Kelas <?= htmlspecialchars($mhs['kelas']) ?></td></tr>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">Belum ada calon mahasiswa yang mendaftar.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>

            <!-- ================= TAB: DOSEN ================= -->
            <?php if ($tab == 'dosen'): ?>
                <div class="row g-4">
                    <!-- Form Tambah Dosen -->
                    <div class="col-lg-4">
                        <div class="card-premium p-4">
                            <h5 class="fw-bold mb-3"><i class="fa-solid fa-user-plus me-2 text-primary"></i> Tambah Dosen</h5>
                            <form action="admin_dashboard.php?tab=dosen" method="POST">
                                <div class="mb-3">
                                    <label class="form-label form-label-premium">Nama Lengkap Dosen</label>
                                    <input type="text" name="nama_dosen" class="form-control form-control-premium" placeholder="Nama & Gelar" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label form-label-premium">NIDN (Nomor Induk Dosen Nasional)</label>
                                    <input type="text" name="nidn" class="form-control form-control-premium" placeholder="Isi 10 digit NIDN" required pattern="[0-9]{10}" title="NIDN harus berupa 10 digit angka.">
                                </div>
                                <button type="submit" name="add_dosen" class="btn btn-premium btn-premium-primary text-white w-100 mt-2">
                                    Simpan Dosen <i class="fa-solid fa-floppy-disk ms-1"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                    
                    <!-- Daftar Dosen & QR Code -->
                    <div class="col-lg-8">
                        <div class="card-premium overflow-hidden">
                            <div class="card-header-premium">
                                <i class="fa-solid fa-chalkboard-user me-2"></i> Daftar Dosen & QR Code Absensi
                            </div>
                            
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="ps-4">Nama Dosen</th>
                                            <th>NIDN</th>
                                            <th class="text-center">QR Code</th>
                                            <th class="text-end pe-4">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if ($list_dosen && $list_dosen->num_rows > 0): ?>
                                            <?php while($dosen = $list_dosen->fetch_assoc()): ?>
                                                <tr>
                                                    <td class="ps-4 fw-bold"><?= htmlspecialchars($dosen['nama_dosen']) ?></td>
                                                    <td><code><?= htmlspecialchars($dosen['nidn']) ?></code></td>
                                                    <td class="text-center py-2">
                                                        <!-- QR Code Image using Free API -->
                                                        <?php 
                                                            $qr_api_url = "https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=" . urlencode($dosen['nidn']);
                                                        ?>
                                                        <img src="<?= $qr_api_url ?>" alt="QR Code" class="border p-1 rounded" style="width: 60px; height: 60px;" title="NIDN: <?= $dosen['nidn'] ?>">
                                                        <div class="mt-1">
                                                            <a href="https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=<?= urlencode($dosen['nidn']) ?>" target="_blank" class="small text-decoration-none text-primary"><i class="fa-solid fa-expand me-1"></i>Perbesar</a>
                                                        </div>
                                                    </td>
                                                    <td class="text-end pe-4">
                                                        <form action="admin_dashboard.php?tab=dosen" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data dosen ini? Semua log absensi dosen terkait akan terhapus.');">
                                                            <input type="hidden" name="id_dosen" value="<?= $dosen['id_dosen'] ?>">
                                                            <button type="submit" name="delete_dosen" class="btn btn-sm btn-outline-danger">
                                                                <i class="fa-solid fa-trash me-1"></i> Hapus
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            <?php endwhile; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="4" class="text-center py-4 text-muted">Belum ada data dosen terdaftar.</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- ================= TAB: ABSENSI ================= -->
            <?php if ($tab == 'absensi'): ?>
                <div class="card-premium overflow-hidden">
                    <div class="card-header-premium d-flex justify-content-between align-items-center">
                        <span><i class="fa-solid fa-clipboard-user me-2"></i> Log Rekapitulasi Absensi Dosen</span>
                        <div class="no-print">
                            <form action="admin_dashboard.php?tab=absensi" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin mengosongkan log absensi?');">
                                <button type="submit" name="clear_absensi" class="btn btn-danger btn-sm">
                                    <i class="fa-solid fa-trash-can me-1"></i> Kosongkan Log
                                </button>
                            </form>
                            <button onclick="window.print()" class="btn btn-light text-dark btn-sm ms-2">
                                <i class="fa-solid fa-print me-1"></i> Cetak Laporan
                            </button>
                        </div>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">No</th>
                                    <th>Nama Dosen / NIDN</th>
                                    <th>Tanggal Absen</th>
                                    <th>Waktu Pindai</th>
                                    <th class="text-center">Status Kehadiran</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($list_absensi && $list_absensi->num_rows > 0): ?>
                                    <?php $no = 1; while($absen = $list_absensi->fetch_assoc()): ?>
                                        <tr>
                                            <td class="ps-4"><?= $no++ ?></td>
                                            <td>
                                                <div class="fw-bold"><?= htmlspecialchars($absen['nama_dosen']) ?></div>
                                                <div class="small text-muted">NIDN: <?= htmlspecialchars($absen['nidn']) ?></div>
                                            </td>
                                            <td><?= date('d F Y', strtotime($absen['tanggal'])) ?></td>
                                            <td><code><?= $absen['jam_masuk'] ?> WIB</code></td>
                                            <td class="text-center">
                                                <?php if ($absen['status'] == 'Hadir'): ?>
                                                    <span class="badge bg-success"><i class="fa-solid fa-check me-1"></i> Hadir</span>
                                                <?php elseif ($absen['status'] == 'Izin'): ?>
                                                    <span class="badge bg-info text-dark"><i class="fa-solid fa-envelope me-1"></i> Izin</span>
                                                <?php elseif ($absen['status'] == 'Sakit'): ?>
                                                    <span class="badge bg-warning text-dark"><i class="fa-solid fa-stethoscope me-1"></i> Sakit</span>
                                                <?php else: ?>
                                                    <span class="badge bg-danger"><i class="fa-solid fa-xmark me-1"></i> Alpa</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">Belum ada riwayat absensi dosen masuk.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
