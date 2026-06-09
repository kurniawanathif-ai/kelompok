<?php
include 'koneksi.php';

// Validasi Parameter ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("ID pendaftaran tidak valid atau tidak ditemukan.");
}

$id = intval($_GET['id']);
$query = $koneksi->query("SELECT * FROM mahasiswa WHERE id = $id");

if (!$query || $query->num_rows == 0) {
    die("Data pendaftar tidak ditemukan.");
}

$mhs = $query->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Pendaftaran - <?= htmlspecialchars($mhs['nama']) ?></title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap');
        
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #fff;
            color: #000;
            font-size: 0.95rem;
        }
        
        .print-container {
            max-width: 800px;
            margin: 30px auto;
            border: 2px solid #0f172a;
            padding: 30px;
            position: relative;
        }

        .header-print {
            border-bottom: 3px double #0f172a;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }

        .kop-logo {
            font-size: 2.2rem;
            font-weight: 800;
            color: #0f172a;
        }

        .kop-logo span {
            color: #2563eb;
        }

        .section-title-print {
            border-bottom: 1px solid #cbd5e1;
            padding-bottom: 5px;
            font-weight: 700;
            font-size: 1.1rem;
            color: #0f172a;
            margin-top: 20px;
            margin-bottom: 15px;
        }

        .label-detail {
            font-weight: 600;
            color: #475569;
            width: 180px;
            display: inline-block;
        }

        .photo-box {
            border: 2px solid #0f172a;
            width: 130px;
            height: 170px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background-color: #f8fafc;
        }

        .photo-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .btn-print-action {
            max-width: 800px;
            margin: 20px auto 0 auto;
        }

        @media print {
            .btn-print-action {
                display: none !important;
            }
            .print-container {
                margin: 0;
                border: none;
                padding: 0;
            }
            body {
                background: #white;
            }
        }
    </style>
</head>
<body>

    <!-- Tombol Cetak / Kembali (Akan disembunyikan saat print) -->
    <div class="container btn-print-action text-end">
        <button onclick="window.print()" class="btn btn-primary px-4 py-2 fw-bold me-2">
            <i class="fa-solid fa-print me-1"></i> Cetak Bukti Pendaftaran
        </button>
        <button onclick="window.close()" class="btn btn-outline-secondary px-4 py-2">
            <i class="fa-solid fa-xmark me-1"></i> Tutup
        </button>
    </div>

    <!-- Konten Kartu Bukti Pendaftaran -->
    <div class="print-container">
        <!-- KOP SURAT KAMPUS -->
        <div class="header-print d-flex align-items-center justify-content-between">
            <div>
                <div class="kop-logo"><i class="fa-solid fa-graduation-cap me-2 text-primary"></i>UNIV<span>CAMPUS</span></div>
                <div class="small text-muted">Jl. Raya Kampus No. 12, Kebayoran Baru, Jakarta Selatan | Telp: (021) 1234-5678</div>
                <div class="small text-muted">Email: pmb@univcampus.ac.id | Website: www.univcampus.ac.id</div>
            </div>
            <div class="text-end">
                <h5 class="fw-bold mb-0">BUKTI DAFTAR</h5>
                <span class="badge bg-dark text-uppercase mt-2"><?= htmlspecialchars($mhs['status']) ?></span>
            </div>
        </div>

        <h4 class="text-center fw-bold mb-4">KARTU PENDAFTARAN MAHASISWA BARU</h4>

        <div class="row">
            <!-- Kolom Data -->
            <div class="col-8">
                <!-- DATA PRIBADI -->
                <div class="section-title-print">I. DATA PRIBADI</div>
                <div class="mb-2"><span class="label-detail">Nama Lengkap</span>: <?= htmlspecialchars($mhs['nama']) ?></div>
                <div class="mb-2"><span class="label-detail">NIK / KTP</span>: <?= htmlspecialchars($mhs['nik']) ?></div>
                <?php if (!empty($mhs['npm'])): ?>
                    <div class="mb-2"><span class="label-detail">NPM (Pindahan)</span>: <?= htmlspecialchars($mhs['npm']) ?></div>
                <?php endif; ?>
                <div class="mb-2"><span class="label-detail">Tempat, Tgl Lahir</span>: <?= htmlspecialchars($mhs['tempat_lahir']) ?>, <?= date('d F Y', strtotime($mhs['tanggal_lahir'])) ?></div>
                <div class="mb-2"><span class="label-detail">Jenis Kelamin</span>: <?= htmlspecialchars($mhs['jenis_kelamin']) ?></div>
                <div class="mb-2"><span class="label-detail">Agama</span>: <?= htmlspecialchars($mhs['agama']) ?></div>
                <div class="mb-2"><span class="label-detail">Alamat</span>: <?= htmlspecialchars($mhs['alamat']) ?></div>
                <div class="mb-2"><span class="label-detail">No. HP / WhatsApp</span>: <?= htmlspecialchars($mhs['no_hp']) ?></div>
                <div class="mb-2"><span class="label-detail">Alamat Email</span>: <?= htmlspecialchars($mhs['email']) ?></div>

                <!-- DATA PENDIDIKAN -->
                <div class="section-title-print">II. RIWAYAT PENDIDIKAN</div>
                <div class="mb-2"><span class="label-detail">Asal Sekolah</span>: <?= htmlspecialchars($mhs['asal_sekolah']) ?></div>
                <div class="mb-2"><span class="label-detail">Jurusan Asal</span>: <?= htmlspecialchars($mhs['jurusan']) ?></div>
                <div class="mb-2"><span class="label-detail">Tahun Lulus</span>: <?= $mhs['tahun_lulus'] ?></div>
                <div class="mb-2"><span class="label-detail">Nilai Rata-rata</span>: <?= number_format($mhs['nilai_rata_rata'], 2) ?></div>

                <!-- PILIHAN KULIAH -->
                <div class="section-title-print">III. PILIHAN PERKULIAHAN</div>
                <div class="mb-2"><span class="label-detail">Program Studi</span>: <strong><?= htmlspecialchars($mhs['prodi']) ?></strong></div>
                <div class="mb-2"><span class="label-detail">Kelas</span>: Kelas <?= htmlspecialchars($mhs['kelas']) ?></div>
                <div class="mb-2"><span class="label-detail">Semester Masuk</span>: Semester <?= $mhs['semester'] ?></div>
            </div>

            <!-- Kolom Pas Foto & Tanda Tangan -->
            <div class="col-4 d-flex flex-column align-items-center justify-content-start">
                <div class="photo-box shadow-sm mb-3">
                    <?php if (!empty($mhs['foto']) && file_exists('uploads/foto/' . $mhs['foto'])): ?>
                        <img src="uploads/foto/<?= htmlspecialchars($mhs['foto']) ?>" alt="Pas Foto">
                    <?php else: ?>
                        <span class="text-muted small text-center p-2">FOTO 3X4</span>
                    <?php endif; ?>
                </div>

                <div class="mt-4 text-center w-100">
                    <p class="small mb-1">Jakarta, <?= date('d F Y', strtotime($mhs['tanggal_daftar'])) ?></p>
                    <p class="small mb-5 fw-bold">Calon Mahasiswa,</p>
                    <div style="height: 40px;"></div>
                    <p class="small border-top border-dark pt-1 fw-bold"><?= htmlspecialchars($mhs['nama']) ?></p>
                </div>

                <div class="mt-3 text-center w-100">
                    <p class="small mb-5 fw-bold">Panitia Penerimaan PMB,</p>
                    <div style="height: 40px;"></div>
                    <p class="small border-top border-dark pt-1 fw-bold">Panitia PMB UnivCampus</p>
                </div>
            </div>
        </div>

        <!-- Catatan Kaki -->
        <div class="mt-5 pt-3 border-top border-secondary text-muted small text-center">
            * Harap membawa kartu bukti pendaftaran ini beserta ijazah asli dan fotokopi berkas saat verifikasi langsung ke kampus.
        </div>
    </div>

    <!-- Auto Print Script -->
    <script>
        window.addEventListener('DOMContentLoaded', (event) => {
            // Uncomment line below to trigger print window automatically
            // window.print();
        });
    </script>
</body>
</html>
