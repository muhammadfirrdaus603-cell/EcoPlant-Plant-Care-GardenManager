<?php
// Memulai session untuk menampilkan notifikasi pesan berhasil/gagal
session_start();

// Memuat koneksi database (dan auto-setup jika DB belum terbentuk)
require_once 'db_connect.php';

/** @var mysqli $conn */

// --- HANDLER CRUD ---

// 1. TAMBAH & UBAH TANAMAN (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $nama = isset($_POST['nama']) ? trim($_POST['nama']) : '';
    $kategori = isset($_POST['kategori']) ? trim($_POST['kategori']) : '';
    $jadwal_siram = isset($_POST['jadwal_siram']) ? trim($_POST['jadwal_siram']) : '';
    $lokasi = isset($_POST['lokasi']) ? trim($_POST['lokasi']) : '';
    $status = isset($_POST['status']) ? trim($_POST['status']) : '';
    $tanggal_tanam = isset($_POST['tanggal_tanam']) ? trim($_POST['tanggal_tanam']) : '';

    // Validasi input sederhana
    if (empty($nama) || empty($lokasi) || empty($tanggal_tanam)) {
        $_SESSION['msg'] = [
            'type' => 'error',
            'text' => 'Gagal! Nama tanaman, lokasi, dan tanggal tanam wajib diisi.'
        ];
        header("Location: index.php#data-lokal");
        exit;
    }

    if ($action === 'create') {
        // Proses Tambah Data
        $stmt = $conn->prepare("INSERT INTO plants (nama, kategori, jadwal_siram, lokasi, status, tanggal_tanam) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $nama, $kategori, $jadwal_siram, $lokasi, $status, $tanggal_tanam);
        
        if ($stmt->execute()) {
            $_SESSION['msg'] = [
                'type' => 'success',
                'text' => "Berhasil! Tanaman '$nama' berhasil ditambahkan ke kebun."
            ];
        } else {
            $_SESSION['msg'] = [
                'type' => 'error',
                'text' => "Gagal menambahkan tanaman: " . htmlspecialchars($conn->error)
            ];
        }
        $stmt->close();
    } elseif ($action === 'update') {
        // Proses Ubah Data
        $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
        if ($id > 0) {
            $stmt = $conn->prepare("UPDATE plants SET nama=?, kategori=?, jadwal_siram=?, lokasi=?, status=?, tanggal_tanam=? WHERE id=?");
            $stmt->bind_param("ssssssi", $nama, $kategori, $jadwal_siram, $lokasi, $status, $tanggal_tanam, $id);
            
            if ($stmt->execute()) {
                $_SESSION['msg'] = [
                    'type' => 'success',
                    'text' => "Berhasil! Data tanaman '$nama' telah diperbarui."
                ];
            } else {
                $_SESSION['msg'] = [
                    'type' => 'error',
                    'text' => "Gagal memperbarui tanaman: " . htmlspecialchars($conn->error)
                ];
            }
            $stmt->close();
        } else {
            $_SESSION['msg'] = [
                'type' => 'error',
                'text' => 'ID data tidak valid.'
            ];
        }
    }
    header("Location: index.php#data-lokal");
    exit;
}

// 2. HAPUS TANAMAN (GET)
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    if ($id > 0) {
        // Dapatkan nama tanaman untuk pesan sukses
        $name_res = $conn->query("SELECT nama FROM plants WHERE id = $id");
        $plant_name = "Tanaman";
        if ($name_res && $name_res->num_rows > 0) {
            $plant_name = $name_res->fetch_assoc()['nama'];
        }

        // Hapus data
        $stmt = $conn->prepare("DELETE FROM plants WHERE id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $_SESSION['msg'] = [
                'type' => 'success',
                'text' => "Berhasil! Tanaman '$plant_name' telah dihapus dari sistem."
            ];
        } else {
            $_SESSION['msg'] = [
                'type' => 'error',
                'text' => "Gagal menghapus tanaman: " . htmlspecialchars($conn->error)
            ];
        }
        $stmt->close();
    }
    header("Location: index.php#data-lokal");
    exit;
}

// --- QUERY DATA UNTUK STATISTIK DASHBOARD & DAFTAR TANAMAN ---

// Ambil seluruh data tanaman untuk tabel local CRUD
$plants_result = $conn->query("SELECT * FROM plants ORDER BY id DESC");

// Hitung statistik dashboard
$total_plants = 0;
$healthy_plants = 0;
$need_attention = 0;

if ($conn) {
    // 1. Total Tanaman
    $res = $conn->query("SELECT COUNT(*) as total FROM plants");
    if ($res) {
        $total_plants = $res->fetch_assoc()['total'];
    }

    // 2. Tanaman Subur/Sehat
    $res = $conn->query("SELECT COUNT(*) as total FROM plants WHERE status = 'Subur'");
    if ($res) {
        $healthy_plants = $res->fetch_assoc()['total'];
    }

    // 3. Tanaman Butuh Perhatian (Butuh Air, Layu, Dalam Perawatan)
    $res = $conn->query("SELECT COUNT(*) as total FROM plants WHERE status IN ('Butuh Air', 'Layu', 'Dalam Perawatan')");
    if ($res) {
        $need_attention = $res->fetch_assoc()['total'];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EcoPlant - Plant Care & Garden Manager</title>
    <!-- Hubungkan Google Fonts untuk tipografi premium -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="app-layout">
        <!-- Sidebar Navigation -->
        <aside class="sidebar">
            <div class="brand">
                <div class="brand-icon">
                    <!-- Icon SVG Daun untuk tema Eco -->
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM13 17H11V15H13V17ZM13 13H11V7H13V13Z" fill="currentColor"/>
                    </svg>
                </div>
                <div>
                    <h1>EcoPlant</h1>
                    <p>Garden Manager</p>
                </div>
            </div>

            <!-- Bagian Info Mahasiswa di Sidebar -->
            <div class="student-info-box">
                <div class="info-title">IDENTITAS MAHASISWA</div>
                <div class="info-item">
                    <span>Nama:</span>
                    <strong>Muhammad Firdaus</strong>
                </div>
                <div class="info-item">
                    <span>NIM:</span>
                    <strong>C030324034</strong>
                </div>
                <div class="info-item">
                    <span>Tugas:</span>
                    <strong>UAS Programan Web</strong>
                </div>
            </div>

            <nav class="menu">
                <a href="#dashboard" class="active">
                    <span class="menu-icon">📊</span> Dashboard
                </a>
                <a href="#data-lokal">
                    <span class="menu-icon">🌱</span> Data Kebun (CRUD)
                </a>
                <a href="#api-panel">
                    <span class="menu-icon">🛒</span> Produk Organik (API)
                </a>
                <a href="#tentang">
                    <span class="menu-icon">📘</span> Tentang Aplikasi
                </a>
            </nav>
        </aside>

        <!-- Main Content Area -->
        <main class="content">
            <!-- Topbar / Header -->
            <header class="topbar">
                <div>
                    <h2>EcoPlant — Garden Care System</h2>
                    <p>Kelola tanaman hias, sayur, dan tanaman obat Anda secara terstruktur dan efisien.</p>
                </div>
                <button class="btn-primary" onclick="showInfo()">Info UAS</button>
            </header>

            <!-- Menampilkan Alert Session jika ada -->
            <?php if (isset($_SESSION['msg'])): ?>
                <div class="alert alert-<?php echo $_SESSION['msg']['type'] === 'success' ? 'success' : 'error'; ?>" id="alert-banner">
                    <div class="alert-content">
                        <span class="alert-icon"><?php echo $_SESSION['msg']['type'] === 'success' ? '✓' : '⚠️'; ?></span>
                        <span><?php echo $_SESSION['msg']['text']; ?></span>
                    </div>
                    <button class="close-alert" onclick="dismissAlert()">&times;</button>
                </div>
                <?php unset($_SESSION['msg']); ?>
            <?php endif; ?>

            <!-- SECTION 1: DASHBOARD -->
            <section id="dashboard" class="section">
                <div class="hero-card">
                    <div class="hero-content">
                        <h3>Selamat Datang di EcoPlant! 🌿</h3>
                        <p>
                            Sistem manajemen kebun mandiri ini dirancang khusus untuk memantau status kesehatan tanaman Anda. 
                            Anda dapat mencatat tanaman baru, mengatur jadwal penyiraman, memantau tingkat kesuburan, 
                            dan melihat katalog pupuk/benih organik dari Public API eksternal secara real-time.
                        </p>
                        <a href="#data-lokal" class="btn-primary btn-hero-link" onclick="navigateToSection('#data-lokal')">Mulai Kelola Kebun</a>
                    </div>
                    <div class="hero-image-placeholder"></div>
                </div>

                <!-- Grid Statistik Utama (Dibuat Dinamis Berdasarkan Database) -->
                <div class="grid-3">
                    <div class="stat-card">
                        <div class="stat-header">
                            <span>Total Tanaman</span>
                            <span class="stat-badge badge-total">Kebun</span>
                        </div>
                        <strong><?php echo $total_plants; ?></strong>
                        <p>Tanaman terdaftar dalam database lokal.</p>
                    </div>
                    <div class="stat-card">
                        <div class="stat-header">
                            <span>Kondisi Subur</span>
                            <span class="stat-badge badge-healthy">Optimal</span>
                        </div>
                        <strong><?php echo $healthy_plants; ?></strong>
                        <p>Tanaman dengan status tumbuh subur.</p>
                    </div>
                    <div class="stat-card">
                        <div class="stat-header">
                            <span>Butuh Perhatian</span>
                            <span class="stat-badge badge-warning">Penting</span>
                        </div>
                        <strong><?php echo $need_attention; ?></strong>
                        <p>Tanaman layu, butuh air, atau dirawat.</p>
                    </div>
                </div>

                <!-- Dashboard Extra Panel: Panduan Cepat -->
                <div class="panel dashboard-extra" style="margin-top: 20px;">
                    <h3>💡 Panduan Perawatan Kebun EcoPlant</h3>
                    <div class="guide-grid">
                        <div class="guide-item">
                            <span class="guide-num">01</span>
                            <h4>Pantau Kondisi</h4>
                            <p>Periksa tabel secara berkala. Jika status berubah menjadi "Layu" atau "Butuh Air", segera lakukan tindakan penyiraman.</p>
                        </div>
                        <div class="guide-item">
                            <span class="guide-num">02</span>
                            <h4>Gunakan Pupuk Alami</h4>
                            <p>Kunjungi tab <strong>Produk Organik</strong> untuk melihat referensi pupuk alami yang ramah lingkungan dari API global.</p>
                        </div>
                        <div class="guide-item">
                            <span class="guide-num">03</span>
                            <h4>Atur Letak Tanaman</h4>
                            <p>Sesuaikan lokasi penempatan (indoor/outdoor) untuk memastikan tanaman mendapatkan intensitas cahaya matahari yang cukup.</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- SECTION 2: CRUD DATA LOKAL -->
            <section id="data-lokal" class="section">
                <!-- PANEL TABEL DATA -->
                <div class="panel">
                    <div class="panel-header">
                        <h3>Daftar Koleksi Tanaman</h3>
                        <div class="panel-header-actions" style="display: flex; gap: 12px; align-items: center;">
                            <span class="table-count">Menampilkan <?php echo $total_plants; ?> Tanaman</span>
                            <button class="btn-primary btn-add-new" onclick="openFormModal('create')">+ Tambah Tanaman</button>
                        </div>
                    </div>
                    <p class="panel-subtitle">Berikut adalah data tanaman yang terdaftar di kebun lokal Anda saat ini. Klik tombol Ubah untuk mengedit atau Hapus untuk menghapusnya.</p>
                    
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Tanaman</th>
                                    <th>Kategori</th>
                                    <th>Jadwal Siram</th>
                                    <th>Lokasi Letak</th>
                                    <th>Status Kondisi</th>
                                    <th style="text-align: center;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($plants_result && $plants_result->num_rows > 0): ?>
                                    <?php 
                                    $no = 1; 
                                    while($row = $plants_result->fetch_assoc()): 
                                    ?>
                                        <tr data-plant="<?php echo htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8'); ?>">
                                            <td><?php echo $no++; ?></td>
                                            <td>
                                                <div class="plant-name-col">
                                                    <strong><?php echo htmlspecialchars($row['nama']); ?></strong>
                                                    <span class="plant-date">Tanam: <?php echo date('d M Y', strtotime($row['tanggal_tanam'])); ?></span>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge badge-kategori">
                                                    <?php echo htmlspecialchars($row['kategori']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge badge-siram">
                                                    🚿 <?php echo htmlspecialchars($row['jadwal_siram']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="plant-location"><?php echo htmlspecialchars($row['lokasi']); ?></span>
                                            </td>
                                            <td>
                                                <?php 
                                                    $status_class = '';
                                                    $status_label = htmlspecialchars($row['status']);
                                                    if ($status_label === 'Subur') {
                                                        $status_class = 'status-subur';
                                                    } elseif ($status_label === 'Butuh Air') {
                                                        $status_class = 'status-butuh-air';
                                                    } elseif ($status_label === 'Layu') {
                                                        $status_class = 'status-layu';
                                                    } else {
                                                        $status_class = 'status-rawat';
                                                    }
                                                ?>
                                                <div class="status-wrapper">
                                                    <span class="status-dot <?php echo $status_class; ?>"></span>
                                                    <span class="status-text <?php echo $status_class; ?>"><?php echo $status_label; ?></span>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="action-buttons">
                                                    <button class="btn-action btn-edit" onclick="editPlant(this)" title="Edit Tanaman">Ubah</button>
                                                    <a href="index.php?action=delete&id=<?php echo $row['id']; ?>" 
                                                       class="btn-action btn-delete" 
                                                       onclick="return confirm('Apakah Anda yakin ingin menghapus tanaman <?php echo htmlspecialchars($row['nama']); ?>?')" 
                                                       title="Hapus Tanaman">Hapus</a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="empty-table-cell">
                                            <div class="empty-state">
                                                <span class="empty-icon">🌱</span>
                                                <h4>Belum ada data tanaman</h4>
                                                <p>Silakan klik tombol "+ Tambah Tanaman" di atas untuk mendaftarkan tanaman pertama Anda.</p>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- MODAL FORM POPUP -->
                <div id="plant-modal" class="modal-overlay" onclick="handleOutsideClick(event)">
                    <div class="modal-container">
                        <div class="modal-header">
                            <h3 id="form-title">Form Input Tanaman</h3>
                            <span class="close-modal-btn" onclick="closeFormModal()">&times;</span>
                        </div>
                        <p class="panel-subtitle" style="margin-bottom: 15px;">Isi kolom di bawah ini secara lengkap untuk memasukkan data baru atau mengedit data yang sudah ada.</p>
                        
                        <form action="index.php" method="POST" id="plant-form" onsubmit="return validateForm()">
                            <!-- Menyimpan aksi 'create' atau 'update' -->
                            <input type="hidden" name="action" id="form-action" value="create">
                            <!-- Menyimpan ID tanaman saat mode update/edit -->
                            <input type="hidden" name="id" id="plant-id" value="">

                            <div class="form-grid">
                                <div class="form-group">
                                    <label for="plant-nama">Nama Tanaman <span class="required-star">*</span></label>
                                    <input type="text" name="nama" id="plant-nama" placeholder="Contoh: Monstera, Tomat, Cabai" required>
                                </div>

                                <div class="form-group">
                                    <label for="plant-kategori">Kategori Tanaman</label>
                                    <select name="kategori" id="plant-kategori">
                                        <option value="Tanaman Hias">Tanaman Hias</option>
                                        <option value="Tanaman Sayur">Tanaman Sayur</option>
                                        <option value="Tanaman Obat">Tanaman Obat</option>
                                        <option value="Tanaman Buah">Tanaman Buah</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="plant-jadwal_siram">Jadwal Penyiraman</label>
                                    <select name="jadwal_siram" id="plant-jadwal_siram">
                                        <option value="Setiap Pagi">Setiap Pagi</option>
                                        <option value="Setiap Sore">Setiap Sore</option>
                                        <option value="Pagi dan Sore">Pagi & Sore</option>
                                        <option value="2 Hari Sekali">2 Hari Sekali</option>
                                        <option value="Seminggu Sekali">Seminggu Sekali</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="plant-lokasi">Lokasi Penempatan <span class="required-star">*</span></label>
                                    <input type="text" name="lokasi" id="plant-lokasi" placeholder="Contoh: Teras Depan, Indoor, Halaman Belakang" required>
                                </div>

                                <div class="form-group">
                                    <label for="plant-status">Status / Kondisi Awal</label>
                                    <select name="status" id="plant-status">
                                        <option value="Subur">Subur</option>
                                        <option value="Butuh Air">Butuh Air</option>
                                        <option value="Layu">Layu</option>
                                        <option value="Dalam Perawatan">Dalam Perawatan</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="plant-tanggal_tanam">Tanggal Mulai Tanam <span class="required-star">*</span></label>
                                    <input type="date" name="tanggal_tanam" id="plant-tanggal_tanam" required>
                                </div>
                            </div>

                            <div class="form-actions-modal">
                                <button type="button" class="btn-secondary" onclick="closeFormModal()">Batal</button>
                                <button type="submit" class="btn-primary" id="btn-submit">Simpan Tanaman</button>
                            </div>
                        </form>
                    </div>
                </div>
            </section>

            <!-- SECTION 3: PANEL PUBLIC API -->
            <section id="api-panel" class="section">
                <div class="panel">
                    <div class="api-header-section">
                        <div>
                            <h3>Pojok Belanja Organik (Public API)</h3>
                            <p class="panel-subtitle">Data di bawah ini dimuat langsung dari <strong>Public API DummyJSON (Category: Groceries)</strong> secara asynchronous menggunakan Fetch API. Data ini merepresentasikan katalog pupuk, tanah humus, buah, benih, dan bahan penunjang kebun Anda secara eksternal.</p>
                        </div>
                        <span class="api-status-badge">API Online</span>
                    </div>

                    <!-- Loader saat memuat data -->
                    <div class="api-placeholder" id="api-loading">
                        <div class="spinner"></div>
                        <p>Sedang menghubungkan ke server DummyJSON dan mengambil data produk...</p>
                    </div>

                    <!-- Grid Penampung Kartu Produk API -->
                    <div class="api-grid" id="api-data-container" style="display: none;">
                        <!-- Data Card dari JavaScript akan di-render di sini -->
                    </div>
                </div>
            </section>

            <!-- SECTION 4: TENTANG APLIKASI -->
            <section id="tentang" class="section">
                <div class="panel">
                    <h3>📘 Dokumentasi Proyek EcoPlant</h3>
                    <p class="panel-subtitle">Berikut adalah rincian informasi teknis terkait pengerjaan Ujian Akhir Semester (UAS) Pemrograman Web.</p>
                    
                    <div class="doc-card-container">
                        <div class="doc-block">
                            <h4>1. Profil Mahasiswa</h4>
                            <table>
                                <tr>
                                    <td width="30%"><strong>Nama</strong></td>
                                    <td>: Muhammad Firdaus</td>
                                </tr>
                                <tr>
                                    <td><strong>NIM</strong></td>
                                    <td>: C030324034</td>
                                </tr>
                                <tr>
                                    <td><strong>Mata Kuliah</strong></td>
                                    <td>: Pemrograman Web (UAS)</td>
                                </tr>
                                <tr>
                                    <td><strong>Dosen Pengampu</strong></td>
                                    <td>: MUHAMMAD SYAHID PEBRIADI, S.Kom., M.Kom.</td>
                                </tr>
                            </table>
                        </div>

                        <div class="doc-block">
                            <h4>2. Fitur Utama Aplikasi</h4>
                            <ul>
                                <li><strong>Dashboard Statik & Dinamis</strong>: Menampilkan total tanaman secara langsung dari SQL dan memilah kondisi tanaman.</li>
                                <li><strong>CRUD Lengkap (Satu Tabel)</strong>: Tambah tanaman, edit data tanaman, hapus data tanaman, dengan alert notifikasi feedback.</li>
                                <li><strong>Validasi Input</strong>: Dilengkapi proteksi input kosong baik secara HTML5 required, JavaScript validator, maupun validasi di sisi server PHP.</li>
                                <li><strong>Integrasi Public API</strong>: Memuat data katalog belanja eksternal dari API DummyJSON secara dynamic client-side rendering.</li>
                                <li><strong>Aesthetika Premium</strong>: Mengadopsi palet warna hijau bernuansa alam (gradients emerald, forest green, dan lime) dengan efek kaca modern.</li>
                            </ul>
                        </div>

                        <div class="doc-block">
                            <h4>3. Struktur Database (MySQL)</h4>
                            <p>Nama Database: <code>ecoplant</code><br>Tabel Utama: <code>plants</code></p>
                            <table class="doc-table-db">
                                <thead>
                                    <tr>
                                        <th>Nama Kolom</th>
                                        <th>Tipe Data</th>
                                        <th>Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><code>id</code></td>
                                        <td>INT (Primary Key, Auto-Increment)</td>
                                        <td>ID unik tanaman</td>
                                    </tr>
                                    <tr>
                                        <td><code>nama</code></td>
                                        <td>VARCHAR(100)</td>
                                        <td>Nama/jenis tanaman</td>
                                    </tr>
                                    <tr>
                                        <td><code>kategori</code></td>
                                        <td>VARCHAR(50)</td>
                                        <td>Hias, Sayur, Obat, atau Buah</td>
                                    </tr>
                                    <tr>
                                        <td><code>jadwal_siram</code></td>
                                        <td>VARCHAR(50)</td>
                                        <td>Interval siram air</td>
                                    </tr>
                                    <tr>
                                        <td><code>lokasi</code></td>
                                        <td>VARCHAR(100)</td>
                                        <td>Lokasi letak tanaman</td>
                                    </tr>
                                    <tr>
                                        <td><code>status</code></td>
                                        <td>VARCHAR(50)</td>
                                        <td>Kondisi tanaman (Subur, Butuh Air, Layu, Dirawat)</td>
                                    </tr>
                                    <tr>
                                        <td><code>tanggal_tanam</code></td>
                                        <td>DATE</td>
                                        <td>Tanggal penanaman awal</td>
                                    </tr>
                                    <tr>
                                        <td><code>created_at</code></td>
                                        <td>TIMESTAMP</td>
                                        <td>Waktu pencatatan sistem</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="doc-block">
                            <h4>4. Public API yang Digunakan</h4>
                            <p>Aplikasi melakukan request GET secara asynchronous ke URL:</p>
                            <p><code>https://dummyjson.com/products/category/groceries</code></p>
                            <p>API ini menyediakan data berformat JSON berisi informasi produk sayuran, benih, pupuk organik, dan buah segar beserta harga, rating, ketersediaan stok, dan gambar thumbnail.</p>
                        </div>

                        <div class="doc-block">
                            <h4>5. Cara Menjalankan Aplikasi</h4>
                            <ol>
                                <li>Pastikan folder project <code>muhammad_firdaus</code> berada di dalam direktori <code>C:\xampp\htdocs\uas_pemogramanweb\</code>.</li>
                                <li>Jalankan aplikasi XAMPP, kemudian aktifkan layanan <strong>Apache</strong> dan <strong>MySQL</strong>.</li>
                                <li>Buka browser internet Anda (Chrome, Edge, Firefox, dll).</li>
                                <li>Akses tautan: <a href="http://localhost/uas_pemogramanweb/muhammad_firdaus/" target="_blank"><code>http://localhost/uas_pemogramanweb/muhammad_firdaus/</code></a>.</li>
                                <li>Sistem PHP secara cerdas akan langsung menciptakan database <code>ecoplant</code> serta tabel <code>plants</code> dan mengisinya dengan 5 data awal secara otomatis. Anda tidak harus mengimpor file SQL manual melalui phpMyAdmin untuk menjalankannya.</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <!-- Script JavaScript Utama -->
    <script src="assets/js/app.js"></script>
</body>
</html>
