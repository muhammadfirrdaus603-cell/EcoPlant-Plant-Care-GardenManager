<?php
/**
 * Database Connection and Auto-Setup Script
 * EcoPlant - Plant Care & Garden Manager
 */

$host = "localhost";
$username = "root";
$password = "";
$dbname = "ecoplant";

// 1. Hubungkan ke MySQL Server
$conn = @new mysqli($host, $username, $password);

// Cek apakah koneksi berhasil
if ($conn->connect_error) {
    die("<div style='padding: 20px; background: #ffebee; color: #c62828; font-family: sans-serif; border-radius: 8px; margin: 20px;'>
            <strong>Koneksi Gagal:</strong> Tidak dapat terhubung ke MySQL Server lokal.<br>
            Detail Error: " . htmlspecialchars($conn->connect_error) . "<br><br>
            <em>Catatan: Pastikan modul MySQL di panel kontrol XAMPP Anda sudah diaktifkan (Running).</em>
         </div>");
}

// 2. Buat database secara otomatis jika belum ada
$sql_db = "CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if ($conn->query($sql_db) === TRUE) {
    // Masuk ke database
    $conn->select_db($dbname);
    
    // 3. Buat tabel plants jika belum ada
    $sql_table = "CREATE TABLE IF NOT EXISTS `plants` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `nama` VARCHAR(100) NOT NULL,
        `kategori` VARCHAR(50) NOT NULL,
        `jadwal_siram` VARCHAR(50) NOT NULL,
        `lokasi` VARCHAR(100) NOT NULL,
        `status` VARCHAR(50) NOT NULL,
        `tanggal_tanam` DATE NOT NULL,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
    
    if ($conn->query($sql_table) === TRUE) {
        // Cek apakah tabel kosong. Jika kosong, tambahkan data dummy bawaan
        $check_empty = $conn->query("SELECT COUNT(*) as total FROM `plants`");
        if ($check_empty) {
            $row = $check_empty->fetch_assoc();
            if ($row['total'] == 0) {
                $sql_dummy = "INSERT INTO `plants` (`nama`, `kategori`, `jadwal_siram`, `lokasi`, `status`, `tanggal_tanam`) VALUES
                ('Monstera Deliciosa', 'Tanaman Hias', '2 Hari Sekali', 'Ruang Tamu (Indoor)', 'Subur', '2026-01-15'),
                ('Lidah Mertua (Sansevieria)', 'Tanaman Hias', 'Seminggu Sekali', 'Teras Depan', 'Subur', '2026-02-10'),
                ('Cabai Rawit', 'Tanaman Sayur', 'Setiap Pagi', 'Halaman Belakang', 'Butuh Air', '2026-05-01'),
                ('Lidah Buaya (Aloe Vera)', 'Tanaman Obat', '2 Hari Sekali', 'Balkon Atas', 'Subur', '2026-03-20'),
                ('Tomat Cherry', 'Tanaman Sayur', 'Pagi dan Sore', 'Rumah Kaca', 'Dalam Perawatan', '2026-04-12');";
                
                $conn->query($sql_dummy);
            }
        }
    } else {
        die("<div style='padding: 20px; background: #ffebee; color: #c62828; font-family: sans-serif;'>
                <strong>Error Pembuatan Tabel:</strong> " . htmlspecialchars($conn->error) . "
             </div>");
    }
} else {
    die("<div style='padding: 20px; background: #ffebee; color: #c62828; font-family: sans-serif;'>
            <strong>Error Pembuatan Database:</strong> " . htmlspecialchars($conn->error) . "
         </div>");
}
?>
