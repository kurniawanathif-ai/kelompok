-- Database: pmb_db
CREATE DATABASE IF NOT EXISTS pmb_db;
USE pmb_db;

-- Tabel Admin
CREATE TABLE IF NOT EXISTS admin (
    id_admin INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Mahasiswa (Pendaftar)
CREATE TABLE IF NOT EXISTS mahasiswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(150) NOT NULL,
    npm VARCHAR(50) DEFAULT NULL,
    nik VARCHAR(20) NOT NULL,
    tempat_lahir VARCHAR(100) NOT NULL,
    tanggal_lahir DATE NOT NULL,
    jenis_kelamin ENUM('Laki-laki', 'Perempuan') NOT NULL,
    agama VARCHAR(50) NOT NULL,
    alamat TEXT NOT NULL,
    no_hp VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL,
    asal_sekolah VARCHAR(100) NOT NULL,
    jurusan VARCHAR(100) NOT NULL,
    tahun_lulus INT NOT NULL,
    nilai_rata_rata DECIMAL(5,2) NOT NULL,
    prodi VARCHAR(100) NOT NULL,
    kelas ENUM('Pagi', 'Malam') NOT NULL,
    semester INT DEFAULT 1,
    foto VARCHAR(255) DEFAULT NULL,
    ktp VARCHAR(255) DEFAULT NULL,
    ijazah VARCHAR(255) DEFAULT NULL,
    transkrip VARCHAR(255) DEFAULT NULL,
    status ENUM('Pending', 'Diterima', 'Ditolak') DEFAULT 'Pending',
    tanggal_daftar TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Dosen
CREATE TABLE IF NOT EXISTS dosen (
    id_dosen INT AUTO_INCREMENT PRIMARY KEY,
    nama_dosen VARCHAR(150) NOT NULL,
    nidn VARCHAR(50) NOT NULL UNIQUE,
    qr_code VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Absensi
CREATE TABLE IF NOT EXISTS absensi (
    id_absensi INT AUTO_INCREMENT PRIMARY KEY,
    id_dosen INT NOT NULL,
    tanggal DATE NOT NULL,
    jam_masuk TIME NOT NULL,
    status ENUM('Hadir', 'Izin', 'Sakit', 'Alpa') DEFAULT 'Hadir',
    FOREIGN KEY (id_dosen) REFERENCES dosen(id_dosen) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert Admin Default (username: admin, password: admin123)
-- Password Hash of admin123 is: $2y$10$WpP/Y0.v4aWskB59TeeY1e5G.fUa3D6R3t2dF9eN1eK63cR2vE/2a
INSERT INTO admin (username, password, nama_lengkap) 
VALUES ('admin', '$2y$10$WpP/Y0.v4aWskB59TeeY1e5G.fUa3D6R3t2dF9eN1eK63cR2vE/2a', 'Administrator PMB')
ON DUPLICATE KEY UPDATE username=username;

-- Insert beberapa data dosen default untuk simulasi QR code
INSERT INTO dosen (nama_dosen, nidn, qr_code)
VALUES 
('Dr. Ir. Budi Santoso, M.T.', '0408107501', '0408107501'),
('Siti Aminah, S.Kom., M.Cs.', '0412058802', '0412058802'),
('Hendra Wijaya, M.B.A.', '0423098203', '0423098203')
ON DUPLICATE KEY UPDATE nidn=nidn;
