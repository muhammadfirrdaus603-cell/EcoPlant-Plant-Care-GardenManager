-- SQL Schema for EcoPlant Database
-- UAS Pemrograman Web

CREATE DATABASE IF NOT EXISTS `ecoplant` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `ecoplant`;

-- --------------------------------------------------------

--
-- Struktur dari tabel `plants`
--

CREATE TABLE IF NOT EXISTS `plants` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama` VARCHAR(100) NOT NULL,
  `kategori` VARCHAR(50) NOT NULL,
  `jadwal_siram` VARCHAR(50) NOT NULL,
  `lokasi` VARCHAR(100) NOT NULL,
  `status` VARCHAR(50) NOT NULL,
  `tanggal_tanam` DATE NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `plants`
--

INSERT INTO `plants` (`nama`, `kategori`, `jadwal_siram`, `lokasi`, `status`, `tanggal_tanam`) VALUES
('Monstera Deliciosa', 'Tanaman Hias', '2 Hari Sekali', 'Ruang Tamu (Indoor)', 'Subur', '2026-01-15'),
('Lidah Mertua (Sansevieria)', 'Tanaman Hias', 'Seminggu Sekali', 'Teras Depan', 'Subur', '2026-02-10'),
('Cabai Rawit', 'Tanaman Sayur', 'Setiap Pagi', 'Halaman Belakang', 'Butuh Air', '2026-05-01'),
('Lidah Buaya (Aloe Vera)', 'Tanaman Obat', '2 Hari Sekali', 'Balkon Atas', 'Subur', '2026-03-20'),
('Tomat Cherry', 'Tanaman Sayur', 'Pagi dan Sore', 'Rumah Kaca', 'Dalam Perawatan', '2026-04-12');
