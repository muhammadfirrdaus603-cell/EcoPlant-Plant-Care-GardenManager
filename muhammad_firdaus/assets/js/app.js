/**
 * EcoPlant - JavaScript Application Controller
 * UAS Pemrograman Web
 */

// Menjalankan inisialisasi setelah seluruh DOM terunggah
document.addEventListener("DOMContentLoaded", function () {
    // 1. Inisialisasi Sistem Tab Routing (Single Page Navigation)
    initTabRouter();

    // 2. Inisialisasi API Fetcher untuk Pojok Belanja Organik
    fetchOrganicProducts();

    // 3. Set Tanggal Default pada Form Input (Hari ini)
    setDefaultDate();
});

/**
 * 1. TAB ROUTING SYSTEM
 * Mengatur visibilitas section berdasarkan hash pada URL (e.g., #data-lokal)
 */
function initTabRouter() {
    const navLinks = document.querySelectorAll(".menu a");
    const sections = document.querySelectorAll(".section");

    function showSection(hash) {
        // Jika tidak ada hash, arahkan ke dashboard
        if (!hash || hash === "" || hash === "#") {
            hash = "#dashboard";
        }

        let sectionFound = false;

        sections.forEach(section => {
            if ("#" + section.id === hash) {
                section.style.display = "block";
                sectionFound = true;
            } else {
                section.style.display = "none";
            }
        });

        // Update status active pada menu navigasi
        navLinks.forEach(link => {
            if (link.getAttribute("href") === hash) {
                link.classList.add("active");
            } else {
                link.classList.remove("active");
            }
        });

        // Auto-scroll ke atas setelah ganti tab
        window.scrollTo({ top: 0, behavior: "smooth" });
    }

    // Event listener saat terjadi perubahan hash di URL
    window.addEventListener("hashchange", function () {
        showSection(window.location.hash);
    });

    // Inisialisasi pertama kali halaman dimuat
    showSection(window.location.hash);
}

// Fungsi pembantu jika navigasi di-trigger oleh tombol biasa
function navigateToSection(hash) {
    window.location.hash = hash;
}

/**
 * 2. EDIT & RESET FORM DATA KEBUN (CRUD)
 */

// MODAL CONTROLLER FUNCTIONS
function openFormModal(mode) {
    const modal = document.getElementById("plant-modal");
    if (modal) {
        if (mode === 'create') {
            resetForm();
        }
        modal.classList.add("show");
        document.body.style.overflow = "hidden"; // Mencegah scrolling halaman latar belakang
    }
}

function closeFormModal() {
    const modal = document.getElementById("plant-modal");
    if (modal) {
        modal.classList.remove("show");
        document.body.style.overflow = ""; // Mengembalikan scrolling halaman
    }
}

function handleOutsideClick(event) {
    const modalContainer = document.querySelector(".modal-container");
    const overlay = document.getElementById("plant-modal");
    if (modalContainer && event.target === overlay) {
        closeFormModal();
    }
}

// Memindahkan data tanaman dari baris tabel ke Form Input dan membuka Modal
function editPlant(button) {
    const tr = button.closest("tr");
    const plantDataStr = tr.getAttribute("data-plant");
    
    if (!plantDataStr) {
        alert("Gagal membaca data tanaman.");
        return;
    }

    try {
        const plant = JSON.parse(plantDataStr);

        // Ubah data mode form ke UPDATE
        document.getElementById("form-action").value = "update";
        document.getElementById("plant-id").value = plant.id;
        document.getElementById("plant-nama").value = plant.nama;
        document.getElementById("plant-kategori").value = plant.kategori;
        document.getElementById("plant-jadwal_siram").value = plant.jadwal_siram;
        document.getElementById("plant-lokasi").value = plant.lokasi;
        document.getElementById("plant-status").value = plant.status;
        document.getElementById("plant-tanggal_tanam").value = plant.tanggal_tanam;

        // Ubah visual form
        document.getElementById("form-title").innerText = "Ubah Data Tanaman";
        document.getElementById("btn-submit").innerText = "Perbarui Tanaman";

        // Buka modal edit
        openFormModal('update');

    } catch (e) {
        console.error("Error parsing JSON:", e);
        alert("Gagal mengurai data tanaman untuk diedit.");
    }
}

// Mengembalikan Form ke keadaan default (mode CREATE)
function resetForm() {
    document.getElementById("form-action").value = "create";
    document.getElementById("plant-id").value = "";
    document.getElementById("plant-nama").value = "";
    document.getElementById("plant-kategori").selectedIndex = 0;
    document.getElementById("plant-jadwal_siram").selectedIndex = 0;
    document.getElementById("plant-lokasi").value = "";
    document.getElementById("plant-status").selectedIndex = 0;
    
    setDefaultDate();

    // Kembalikan visual form
    document.getElementById("form-title").innerText = "Form Input Tanaman";
    document.getElementById("btn-submit").innerText = "Simpan Tanaman";
}

// Set tanggal default form ke hari ini (Format YYYY-MM-DD)
function setDefaultDate() {
    const dateInput = document.getElementById("plant-tanggal_tanam");
    if (dateInput) {
        const today = new Date();
        const yyyy = today.getFullYear();
        let mm = today.getMonth() + 1; // Bulan dimulai dari 0
        let dd = today.getDate();

        if (mm < 10) mm = "0" + mm;
        if (dd < 10) dd = "0" + dd;

        dateInput.value = `${yyyy}-${mm}-${dd}`;
    }
}

// Validasi Form Sederhana sebelum dikirim ke backend PHP
function validateForm() {
    const nama = document.getElementById("plant-nama").value.trim();
    const lokasi = document.getElementById("plant-lokasi").value.trim();
    const tanggal = document.getElementById("plant-tanggal_tanam").value;

    if (nama.length < 3) {
        alert("Nama Tanaman minimal berisi 3 karakter!");
        return false;
    }

    if (lokasi.length < 3) {
        alert("Lokasi Penempatan minimal berisi 3 karakter!");
        return false;
    }

    if (!tanggal) {
        alert("Silakan masukkan tanggal tanam tanaman!");
        return false;
    }

    return true;
}

/**
 * 3. PUBLIC API INTEGRATOR (FETCH DUMMYJSON PRODUCTS)
 */
function fetchOrganicProducts() {
    const apiLoading = document.getElementById("api-loading");
    const apiContainer = document.getElementById("api-data-container");

    if (!apiLoading || !apiContainer) return;

    // URL API untuk mengambil produk kategori groceries (pupuk, bibit, tanaman, dll)
    const apiURL = "https://dummyjson.com/products/category/groceries";

    fetch(apiURL)
        .then(response => {
            if (!response.ok) {
                throw new Error("Respon server API tidak bersahabat (Kode: " + response.status + ")");
            }
            return response.json();
        })
        .then(data => {
            // Sembunyikan loader dan tampilkan container data
            apiLoading.style.display = "none";
            apiContainer.style.display = "grid";

            const products = data.products;
            
            if (!products || products.length === 0) {
                apiContainer.innerHTML = `
                    <div style="grid-column: 1/-1; text-align: center; padding: 40px; color: var(--text-muted);">
                        <p>Katalog produk organik kosong saat ini.</p>
                    </div>
                `;
                return;
            }

            let htmlContent = "";

            products.forEach(product => {
                // Konversi harga dolar ke Rupiah ilustratif (misal 1 USD = Rp 15.000)
                const priceIDR = (product.price * 15000).toLocaleString("id-ID", {
                    style: "currency",
                    currency: "IDR",
                    maximumFractionDigits: 0
                });

                // Menghitung rating bintang emas
                const starsCount = Math.round(product.rating);
                const starHTML = "★".repeat(starsCount) + "☆".repeat(5 - starsCount);

                // Mengelompokkan status stok
                let stockStatus = product.availabilityStatus || "Tersedia";
                
                htmlContent += `
                    <a href="https://www.google.com/search?q=${encodeURIComponent(product.title + ' ' + product.category)}" target="_blank" class="api-card">
                        <div class="api-card-img-wrapper">
                            <img src="${product.thumbnail}" alt="${product.title}" class="api-card-img" onerror="this.src='https://placehold.co/300x180/eef2ef/076653?text=Tanpa+Gambar'">
                            <span class="api-card-badge">${stockStatus}</span>
                        </div>
                        <div class="api-card-body">
                            <div class="api-card-header">
                                <span class="api-card-category">${product.category.toUpperCase()}</span>
                                <span class="api-card-stock">Stok: ${product.stock} pcs</span>
                            </div>
                            <h4 class="api-card-title">${product.title}</h4>
                            <p class="api-card-desc" title="${product.description}">${product.description}</p>
                            
                            <div class="api-card-rating">
                                <span class="stars">${starHTML}</span>
                                <span class="rating-num">(${product.rating})</span>
                            </div>

                            <div class="api-card-footer">
                                <div class="api-card-price">
                                    <span class="price-new">${priceIDR}</span>
                                </div>
                                <span class="api-card-search-btn">Cari Produk 🔍</span>
                            </div>
                        </div>
                    </a>
                `;
            });

            apiContainer.innerHTML = htmlContent;
        })
        .catch(error => {
            console.error("Gagal melakukan fetch API:", error);
            // Render UI Error agar user bisa melakukan reload ulang
            apiLoading.innerHTML = `
                <div style="font-size: 40px; margin-bottom: 12px;">⚠️</div>
                <h4 style="color: var(--error); margin-bottom: 8px;">Koneksi API Gagal Terhubung</h4>
                <p style="font-size: 14px; max-width: 400px; margin: 0 auto 16px;">
                    Aplikasi gagal mengambil data belanja organik dari server DummyJSON karena masalah jaringan lokal atau firewall.
                </p>
                <button class="btn-primary" onclick="retryFetchAPI()">Coba Ambil Ulang Data</button>
            `;
        });
}

// Fungsi retry fetch jika terjadi gangguan jaringan
function retryFetchAPI() {
    const apiLoading = document.getElementById("api-loading");
    const apiContainer = document.getElementById("api-data-container");

    if (apiLoading && apiContainer) {
        apiContainer.style.display = "none";
        apiLoading.style.display = "flex";
        apiLoading.innerHTML = `
            <div class="spinner"></div>
            <p>Mencoba kembali mengambil data dari Public API...</p>
        `;
        fetchOrganicProducts();
    }
}

/**
 * 4. NOTIFICATION & UTILITY
 */

// Menutup banner notifikasi feedback PHP secara halus
function dismissAlert() {
    const alertBanner = document.getElementById("alert-banner");
    if (alertBanner) {
        alertBanner.style.opacity = "0";
        alertBanner.style.transform = "translateY(-10px)";
        alertBanner.style.transition = "all 0.3s ease";
        setTimeout(() => {
            alertBanner.style.display = "none";
        }, 300);
    }
}

// Menampilkan dialog informasi tugas ketika tombol 'Info UAS' diklik
function showInfo() {
    alert(
        "=== INFORMASI TUGAS UAS ===\n\n" +
        "1. Tema Aplikasi: EcoPlant (Manajemen Perawatan Kebun & Tanaman)\n" +
        "2. Mahasiswa: Muhammad Firdaus (NIM: 202606010042)\n" +
        "3. Fitur Wajib yang Tersedia:\n" +
        "   - Dashboard: Statistik tanaman terintegrasi ke MySQL secara dinamis.\n" +
        "   - Data Kebun: CRUD data tanaman (Tambah, Tampilkan, Ubah, Hapus).\n" +
        "   - Produk Organik: Menampilkan produk groceries (API DummyJSON) client-side fetch.\n" +
        "   - Tentang Aplikasi: Dokumentasi teknis terperinci di tab terpisah.\n\n" +
        "Sistem ini memenuhi seluruh kriteria penilaian ujian."
    );
}
