<?php
include 'koneksi.php';

// Tangani input absensi via AJAX
if (isset($_POST['nidn']) && isset($_POST['ajax'])) {
    header('Content-Type: application/json');
    $nidn = mysqli_real_escape_string($koneksi, trim($_POST['nidn']));
    
    // Cari dosen berdasarkan NIDN
    $query_dosen = $koneksi->query("SELECT * FROM dosen WHERE nidn = '$nidn'");
    if ($query_dosen && $query_dosen->num_rows > 0) {
        $dosen = $query_dosen->fetch_assoc();
        $id_dosen = $dosen['id_dosen'];
        $tanggal_hari_ini = date('Y-m-d');
        $jam_sekarang = date('H:i:s');
        
        // Cek apakah hari ini sudah absen
        $check_absen = $koneksi->query("SELECT * FROM absensi WHERE id_dosen = $id_dosen AND tanggal = '$tanggal_hari_ini'");
        if ($check_absen && $check_absen->num_rows > 0) {
            echo json_encode([
                'success' => false,
                'message' => "Dosen " . $dosen['nama_dosen'] . " (NIDN: $nidn) sudah melakukan absensi hari ini."
            ]);
            exit;
        } else {
            // Masukkan data absensi
            $insert = $koneksi->query("INSERT INTO absensi (id_dosen, tanggal, jam_masuk, status) VALUES ($id_dosen, '$tanggal_hari_ini', '$jam_sekarang', 'Hadir')");
            if ($insert) {
                echo json_encode([
                    'success' => true,
                    'nama_dosen' => $dosen['nama_dosen'],
                    'nidn' => $dosen['nidn'],
                    'jam' => date('H:i', strtotime($jam_sekarang))
                ]);
                exit;
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => "Gagal menulis absensi ke basis data."
                ]);
                exit;
            }
        }
    } else {
        echo json_encode([
            'success' => false,
            'message' => "QR Code / NIDN ($nidn) tidak terdaftar dalam database dosen."
        ]);
        exit;
    }
}

include 'header.php';

// Ambil riwayat absen hari ini
$tanggal_hari_ini = date('Y-m-d');
$riwayat_query = $koneksi->query("
    SELECT a.*, d.nama_dosen, d.nidn 
    FROM absensi a 
    JOIN dosen d ON a.id_dosen = d.id_dosen 
    WHERE a.tanggal = '$tanggal_hari_ini' 
    ORDER BY a.jam_masuk DESC
");
?>

<!-- Include HTML5-QRCode scanner library via CDN -->
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>

<section class="section-padding">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Absensi Dosen QR Code</h2>
            <p class="section-subtitle">Arahkan QR Code Dosen Anda ke Kamera Scanner di bawah ini</p>
        </div>

        <div class="row g-4 justify-content-center">
            
            <!-- Scanner Area -->
            <div class="col-lg-6">
                <div class="card-premium p-4">
                    <h5 class="fw-bold mb-3"><i class="fa-solid fa-camera me-2 text-primary"></i> Scanner Kamera</h5>
                    
                    <!-- Scanner Box -->
                    <div id="qr-reader" style="width: 100%; min-height: 300px; background-color: #f1f5f9;" class="border rounded shadow-sm"></div>
                    
                    <div class="mt-3 text-center">
                        <span class="small text-muted"><i class="fa-solid fa-info-circle me-1"></i> Izinkan akses kamera browser Anda saat diminta.</span>
                    </div>
                </div>
            </div>

            <!-- Manual/Simulation Area -->
            <div class="col-lg-4">
                <div class="card-premium p-4 h-100 d-flex flex-column justify-content-between">
                    <div>
                        <h5 class="fw-bold mb-3"><i class="fa-solid fa-keyboard me-2 text-teal"></i> Simulasi Scan</h5>
                        <p class="small text-muted">Gunakan form simulasi ini jika Anda tidak memiliki perangkat webcam aktif untuk memindai.</p>
                        
                        <div class="alert alert-info py-2 px-3 small mb-4">
                            <strong>Dosen Default untuk Test:</strong><br>
                            - NIDN: <code>0408107501</code> (Budi)<br>
                            - NIDN: <code>0412058802</code> (Siti)<br>
                            - NIDN: <code>0423098203</code> (Hendra)
                        </div>

                        <div class="mb-3">
                            <label class="form-label form-label-premium">Nomor NIDN Dosen</label>
                            <input type="text" id="manual_nidn" class="form-control form-control-premium" placeholder="Masukkan 10 digit NIDN" pattern="[0-9]{10}">
                        </div>
                    </div>
                    
                    <button type="button" onclick="kirimAbsenManual()" class="btn btn-premium btn-premium-teal text-white w-100 mt-3">
                        <i class="fa-solid fa-paper-plane me-1"></i> Kirim Absen Simulasi
                    </button>
                </div>
            </div>

        </div>

        <!-- Riwayat Absen Hari Ini -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="card-premium overflow-hidden">
                    <div class="card-header-premium d-flex justify-content-between align-items-center">
                        <span><i class="fa-solid fa-clock-rotate-left me-2"></i> Log Absensi Hari Ini (<?= date('d M Y') ?>)</span>
                        <span class="badge bg-primary" id="absensi-count"><?= $riwayat_query ? $riwayat_query->num_rows : 0 ?> Hadir</span>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="absensi-table">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4" style="width: 80px;">No</th>
                                    <th>Nama Dosen</th>
                                    <th>NIDN</th>
                                    <th>Waktu Masuk</th>
                                    <th class="text-center" style="width: 150px;">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($riwayat_query && $riwayat_query->num_rows > 0): ?>
                                    <?php $no = 1; while($row = $riwayat_query->fetch_assoc()): ?>
                                        <tr>
                                            <td class="ps-4"><?= $no++ ?></td>
                                            <td class="fw-bold"><?= htmlspecialchars($row['nama_dosen']) ?></td>
                                            <td><code><?= htmlspecialchars($row['nidn']) ?></code></td>
                                            <td><?= date('H:i', strtotime($row['jam_masuk'])) ?> WIB</td>
                                            <td class="text-center">
                                                <span class="badge bg-success"><i class="fa-solid fa-circle-check me-1"></i> Hadir</span>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr id="empty-row">
                                        <td colspan="5" class="text-center py-4 text-muted">Belum ada dosen melakukan absensi hari ini.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- Modal Absen Berhasil -->
<div class="modal fade" id="absenSuksesModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 16px;">
            <div class="modal-body text-center p-5">
                <i class="fa-solid fa-circle-check text-success fs-1 mb-3"></i>
                <h3 class="fw-bold">Absensi Berhasil!</h3>
                <p class="text-muted my-3" id="absen-message">Selamat Datang</p>
                <div class="border rounded p-3 bg-light d-inline-block w-100 text-start mt-2">
                    <div class="row small g-2">
                        <div class="col-4 text-muted">Nama Dosen</div>
                        <div class="col-8 fw-bold" id="absen-dosen-nama">-</div>
                        <div class="col-4 text-muted">NIDN</div>
                        <div class="col-8" id="absen-dosen-nidn">-</div>
                        <div class="col-4 text-muted">Jam Masuk</div>
                        <div class="col-8 text-success fw-bold" id="absen-dosen-jam">-</div>
                    </div>
                </div>
                <button type="button" class="btn btn-premium btn-premium-primary text-white w-100 mt-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
    let html5QrcodeScanner;
    let isProcessing = false;

    // Inisialisasi scanner saat DOM load
    document.addEventListener("DOMContentLoaded", function() {
        // Cek ketersediaan mediaDevices
        if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
            html5QrcodeScanner = new Html5QrcodeScanner("qr-reader", { 
                fps: 10, 
                qrbox: {width: 250, height: 250},
                aspectRatio: 1.0
            });
            html5QrcodeScanner.render(onScanSuccess, onScanError);
        } else {
            document.getElementById('qr-reader').innerHTML = `
                <div class="p-4 text-center text-danger">
                    <i class="fa-solid fa-video-slash fs-1 mb-2"></i>
                    <p class="mb-0 fw-bold">Kamera tidak dapat diakses.</p>
                    <p class="small text-muted">Browser Anda tidak mendukung akses kamera, atau tidak ada webcam. Gunakan menu Simulasi Absen di sebelah kanan.</p>
                </div>
            `;
        }
    });

    // Jalankan absensi AJAX ke backend
    function kirimAbsen(nidn_val) {
        if (isProcessing) return;
        isProcessing = true;

        const formData = new FormData();
        formData.append('nidn', nidn_val);
        formData.append('ajax', '1');

        fetch('absensi_dosen.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            isProcessing = false;
            if (data.success) {
                // Tampilkan Modal sukses
                document.getElementById('absen-message').innerText = "Selamat bertugas, semoga hari Anda menyenangkan!";
                document.getElementById('absen-dosen-nama').innerText = data.nama_dosen;
                document.getElementById('absen-dosen-nidn').innerText = data.nidn;
                document.getElementById('absen-dosen-jam').innerText = data.jam + " WIB";
                
                const modal = new bootstrap.Modal(document.getElementById('absenSuksesModal'));
                modal.show();

                // Bersihkan input simulasi jika diisi
                document.getElementById('manual_nidn').value = '';

                // Muat ulang log tabel secara real-time
                tambahAbsenKeTabel(data.nama_dosen, data.nidn, data.jam);
            } else {
                alert(data.message);
            }
        })
        .catch(error => {
            isProcessing = false;
            console.error('Error:', error);
            alert("Terjadi kesalahan sistem saat mengirim data absensi.");
        });
    }

    // Penanganan jika pindai QR Code sukses
    function onScanSuccess(decodedText, decodedResult) {
        // Hentikan pemindaian sejenak agar tidak double trigger
        if (!isProcessing) {
            kirimAbsen(decodedText);
        }
    }

    function onScanError(errorMessage) {
        // Sembunyikan log log error pemindaian terus-menerus di console agar bersih
    }

    // Penanganan input manual simulasi
    function kirimAbsenManual() {
        const nidn_input = document.getElementById('manual_nidn').value.trim();
        if (nidn_input === "") {
            alert("Harap masukkan NIDN Dosen terlebih dahulu!");
            return;
        }
        if (nidn_input.length < 10) {
            alert("NIDN Dosen tidak valid (Harus 10 digit angka)!");
            return;
        }
        kirimAbsen(nidn_input);
    }

    // Manipulasi DOM tabel absensi secara langsung (tanpa hard-reload halaman)
    function tambahAbsenKeTabel(nama, nidn, jam) {
        const tableBody = document.querySelector("#absensi-table tbody");
        const emptyRow = document.getElementById("empty-row");
        if (emptyRow) {
            emptyRow.remove();
        }

        // Hitung no urut berikutnya
        const currentRows = tableBody.querySelectorAll("tr").length;
        const newNo = currentRows + 1;

        const newRow = document.createElement("tr");
        newRow.innerHTML = `
            <td class="ps-4">${newNo}</td>
            <td class="fw-bold">${escapeHtml(nama)}</td>
            <td><code>${escapeHtml(nidn)}</code></td>
            <td>${jam} WIB</td>
            <td class="text-center">
                <span class="badge bg-success"><i class="fa-solid fa-circle-check me-1"></i> Hadir</span>
            </td>
        `;

        // Masukkan baris baru di paling atas
        tableBody.insertBefore(newRow, tableBody.firstChild);

        // Update badge jumlah kehadiran
        const countBadge = document.getElementById("absensi-count");
        countBadge.innerText = newNo + " Hadir";
    }

    // Helper escape html
    function escapeHtml(text) {
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return text.replace(/[&<>"']/g, function(m) { return map[m]; });
    }
</script>

<?php include 'footer.php'; ?>
