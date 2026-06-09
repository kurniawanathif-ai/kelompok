<?php
$host = "localhost";
$user = "root";
$pass = "";
$db_name = "pmb_db";

// Koneksi ke MySQL server
$conn = @new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die("Koneksi ke MySQL Server Gagal: " . $conn->connect_error);
}

// Cek apakah database pmb_db sudah ada
$db_check = $conn->select_db($db_name);

if (!$db_check) {
    // Database tidak ada, buat database baru
    if ($conn->query("CREATE DATABASE IF NOT EXISTS $db_name")) {
        $conn->select_db($db_name);
        
        // Baca file database.sql untuk membuat tabel
        $sql_file = __DIR__ . '/database.sql';
        if (file_exists($sql_file)) {
            $sql_content = file_get_contents($sql_file);
            
            // Jalankan multi-query untuk setup awal
            if ($conn->multi_query($sql_content)) {
                // Selesaikan semua query hasil multi_query
                do {
                    if ($result = $conn->store_result()) {
                        $result->free();
                    }
                } while ($conn->next_result());
            }
        }
    } else {
        die("Gagal membuat database: " . $conn->error);
    }
}

// Set koneksi default ke pmb_db
$koneksi = new mysqli($host, $user, $pass, $db_name);
if ($koneksi->connect_error) {
    die("Koneksi database gagal: " . $koneksi->connect_error);
}

// Set timezone ke Asia/Jakarta sesuai local time user
date_default_timezone_set('Asia/Jakarta');
?>
