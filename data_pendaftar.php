<?php
include 'koneksi.php';
include 'header.php';

// Menangkap query pencarian
$search = isset($_GET['search']) ? mysqli_real_escape_string($koneksi, $_GET['search']) : '';
$prodi_filter = isset($_GET['prodi']) ? mysqli_real_escape_string($koneksi, $_GET['prodi']) : '';

// Build Query SQL
$query_sql = "SELECT * FROM mahasiswa WHERE 1=1";

if (!empty($search)) {
    $query_sql .= " AND (nama LIKE '%$search%' OR nik LIKE '%$search%' OR asal_sekolah LIKE '%$search%' OR npm LIKE '%$search%')";
}

if (!empty($prodi_filter)) {
    $query_sql .= " AND prodi = '$prodi_filter'";
}

$query_sql .= " ORDER BY tanggal_daftar DESC";
$result = $koneksi->query($query_sql);
?>

<section class="section-padding">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Data Pendaftar Mahasiswa Baru</h2>
            <p class="section-subtitle">Daftar calon mahasiswa baru yang telah melakukan registrasi</p>
        </div>

        <!-- Filter & Pencarian -->
        <div class="card-premium p-4 mb-4">
            <form action="data_pendaftar.php" method="GET" class="row g-3">
                <div class="col-md-5">
                    <label class="form-label form-label-premium">Pencarian Kata Kunci</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                        <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" class="form-control form-control-premium border-start-0 ps-0" placeholder="Cari nama, NIK, NPM atau sekolah asal...">
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="form-label form-label-premium">Filter Program Studi</label>
                    <select name="prodi" class="form-select form-control-premium">
                        <option value="">Semua Program Studi</option>
                        <option value="Teknik Informatika" <?= ($prodi_filter == 'Teknik Informatika') ? 'selected' : '' ?>>Teknik Informatika (S1)</option>
                        <option value="Sistem Informasi" <?= ($prodi_filter == 'Sistem Informasi') ? 'selected' : '' ?>>Sistem Informasi (S1)</option>
                        <option value="Desain Komunikasi Visual" <?= ($prodi_filter == 'Desain Komunikasi Visual') ? 'selected' : '' ?>>Desain Komunikasi Visual (S1)</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <div class="d-flex gap-2 w-100">
                        <button type="submit" class="btn btn-premium btn-premium-primary text-white w-100"><i class="fa-solid fa-filter me-1"></i> Filter & Cari</button>
                        <?php if (!empty($search) || !empty($prodi_filter)): ?>
                            <a href="data_pendaftar.php" class="btn btn-premium btn-premium-outline"><i class="fa-solid fa-rotate-left"></i></a>
                        <?php endif; ?>
                    </div>
                </div>
            </form>
        </div>

        <!-- Tabel Data -->
        <div class="card-premium overflow-hidden">
            <div class="card-header-premium d-flex justify-content-between align-items-center">
                <span><i class="fa-solid fa-list me-2"></i> List Calon Mahasiswa</span>
                <span class="badge bg-primary px-3 py-2"><?= $result ? $result->num_rows : 0 ?> Pendaftar ditemukan</span>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4" style="width: 80px;">Foto</th>
                            <th>Nama Lengkap / NIK</th>
                            <th>Asal Sekolah</th>
                            <th>Pilihan Prodi</th>
                            <th>Kelas</th>
                            <th class="text-center">Status</th>
                            <th class="text-end pe-4" style="width: 180px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result && $result->num_rows > 0): ?>
                            <?php while($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td class="ps-4">
                                        <?php if (!empty($row['foto']) && file_exists('uploads/foto/' . $row['foto'])): ?>
                                            <img src="uploads/foto/<?= htmlspecialchars($row['foto']) ?>" alt="Foto" class="rounded-circle object-fit-cover" style="width: 50px; height: 50px; border: 2px solid var(--accent-color);">
                                        <?php else: ?>
                                            <div class="rounded-circle bg-secondary-soft text-primary d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; font-weight: bold;">
                                                <?= strtoupper(substr($row['nama'], 0, 2)) ?>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="fw-bold"><?= htmlspecialchars($row['nama']) ?></div>
                                        <div class="small text-muted">NIK: <?= htmlspecialchars($row['nik']) ?><?= !empty($row['npm']) ? " | NPM: " . htmlspecialchars($row['npm']) : "" ?></div>
                                    </td>
                                    <td>
                                        <div><?= htmlspecialchars($row['asal_sekolah']) ?></div>
                                        <div class="small text-muted"><?= htmlspecialchars($row['jurusan']) ?> (Lulus <?= $row['tahun_lulus'] ?>)</div>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border"><?= htmlspecialchars($row['prodi']) ?></span>
                                    </td>
                                    <td>Kelas <?= htmlspecialchars($row['kelas']) ?></td>
                                    <td class="text-center">
                                        <?php if ($row['status'] == 'Diterima'): ?>
                                            <span class="badge bg-success"><i class="fa-solid fa-circle-check me-1"></i> Diterima</span>
                                        <?php elseif ($row['status'] == 'Ditolak'): ?>
                                            <span class="badge bg-danger"><i class="fa-solid fa-circle-xmark me-1"></i> Ditolak</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark"><i class="fa-solid fa-hourglass-half me-1"></i> Pending</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end pe-4">
                                        <a href="cetak.php?id=<?= $row['id'] ?>" target="_blank" class="btn btn-sm btn-premium btn-premium-teal text-white">
                                            <i class="fa-solid fa-print"></i> Cetak Bukti
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-folder-open fs-1 mb-3"></i>
                                    <p class="mb-0">Tidak ada data pendaftar ditemukan.</p>
                                    <p class="small text-muted">Silakan mendaftar melalui menu <a href="pendaftaran.php">Pendaftaran</a>.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
