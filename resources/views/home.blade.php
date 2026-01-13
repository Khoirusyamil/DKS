@extends('layouts.pages')

@section('title', 'Dokumentasi Kegiatan Statistik')

@section('content')
<div class="page-wrapper">
    <!-- Hero Section -->
    <section class="hero" id="hero">
        <div class="hero-particles"></div>
        <div class="hero-content">
            <p class="hero-subtitle">Selamat datang di</p>
            <h1 class="hero-title">DOKUMENTASI<br>KEGIATAN STATISTIK</h1>
            <p class="hero-description">DKS (Dokumentasi Kegiatan Statistik) adalah sebuah platform berbasis web yang dirancang untuk mengelola, mengarsipkan, dan mendokumentasikan seluruh kegiatan statistik. Website ini berfungsi sebagai media penyimpanan resmi berbagai dokumen statistik.</p>
            <div class="hero-buttons">
                <a href="#info" class="cta-button primary">Jelajahi Sekarang</a>
                @if(auth()->check() && auth()->user()->role === 'user')
                <a href="#upload" class="cta-button secondary">Upload Dokumen</a>
                @endif
            </div>
        </div>
        
        <div class="geometric-3d">
            <div class="cube-container">
                <div class="cube-face front"></div>
                <div class="cube-face back"></div>
                <div class="cube-face right"></div>
                <div class="cube-face left"></div>
                <div class="cube-face top"></div>
                <div class="cube-face bottom"></div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section" id="features">
        <div class="section-container">
            <div class="section-header">
                <span class="section-label">Fitur Unggulan</span>
                <h2 class="section-title">Mengapa Memilih DKS?</h2>
                <p class="section-description">Solusi lengkap untuk semua kebutuhan dokumentasi statistik Anda</p>
            </div>
            
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <h3>Autentikasi & Hak Akses</h3>
                    <p>
                        Sistem login aman berbasis <strong>Laravel Jetstream</strong> dengan manajemen peran
                        pengguna untuk mengontrol akses data dokumentasi.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-database"></i>
                    </div>
                    <h3>Penyimpanan Aman</h3>
                    <p>
                        Dokumen disimpan menggunakan <strong>Private Storage Laravel</strong>
                        sehingga hanya pengguna berwenang yang dapat mengakses file arsip.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-search"></i>
                    </div>
                    <h3>Pencarian Cepat</h3>
                    <p>
                        Fitur pencarian dan filter data real-time menggunakan
                        <strong>Livewire</strong> untuk menemukan dokumentasi secara cepat dan efisien.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-file-upload"></i>
                    </div>
                    <h3>Upload & Manajemen Dokumen</h3>
                    <p>
                        Upload, edit, dan kelola dokumen kegiatan statistik dengan validasi
                        dan pencatatan aktivitas secara otomatis.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-history"></i>
                    </div>
                    <h3>Log & Riwayat Aktivitas</h3>
                    <p>
                        Setiap aktivitas pengguna tercatat sebagai log sehingga memudahkan
                        monitoring, audit, dan pelacakan perubahan data.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-file-export"></i>
                    </div>
                    <h3>Export & Import Data</h3>
                    <p>
                        Mendukung export dan import data dokumentasi dalam format Excel
                        untuk kebutuhan pelaporan dan arsip eksternal.
                    </p>
                </div>
            </div>

        </div>
    </section>

    <!-- Info Section with Enhanced Carousel --> 
    <section class="info-section" id="info"> 
        <div class="info-container"> 
            <div class="carousel-container"> 
                <div class="carousel-header-wrapper">
                    <span class="section-label">Information DKS</span>
                </div>
                <div class="carousel-wrapper"> 
                    <div class="carousel-track"> 
                        <div class="carousel-slide"> 
                            <div class="slide-icon">
                                <i class="fas fa-building"></i>
                            </div>
                            <h3>Tentang Kami</h3> 
                            <p>
                                Dokumentasi Kegiatan Statistik (DKS) adalah aplikasi berbasis web
                                yang dikembangkan untuk mengelola arsip dokumentasi kegiatan statistik
                                secara terpusat, terstruktur, dan aman. Sistem ini dibangun menggunakan
                                <strong>Laravel 12</strong> dengan pendekatan modern untuk mendukung
                                pengelolaan dokumen kegiatan, data pendukung, serta informasi statistik
                                yang dapat diakses sesuai dengan hak pengguna.
                            </p> 
                        </div> 

                        <div class="carousel-slide"> 
                            <div class="slide-icon">
                                <i class="fas fa-cogs"></i>
                            </div>
                            <h3>Fitur Utama</h3> 
                            <p>
                                DKS menyediakan fitur unggulan seperti autentikasi dan manajemen pengguna
                                berbasis <strong>Jetstream</strong>, pengelolaan dokumen kegiatan statistik,
                                pencarian dan filter data secara real-time menggunakan <strong>Livewire</strong>,
                                serta penyimpanan file pada <strong>private storage</strong>.
                                Sistem juga mendukung import dan export data (Excel) untuk memudahkan
                                pelaporan dan administrasi.
                            </p> 
                        </div> 

                        <div class="carousel-slide"> 
                            <div class="slide-icon">
                                <i class="fas fa-trophy"></i>
                            </div>
                            <h3>Keunggulan</h3> 
                            <p>
                                Keunggulan DKS terletak pada kemudahan penggunaan, keamanan akses data
                                berbasis peran (admin dan pengguna), serta pencatatan
                                <strong>log aktivitas</strong> untuk setiap tindakan penting dalam sistem.
                                Dengan arsitektur Laravel yang rapi dan skalabel, DKS membantu organisasi
                                dalam menjaga kerapihan arsip, meningkatkan efisiensi kerja,
                                dan mempermudah penelusuran dokumentasi kegiatan statistik.
                            </p> 
                        </div> 
                    </div>
 
                </div> 
                
                <!-- Progress bar -->
                <div class="carousel-progress">
                    <div class="progress-bar"></div>
                </div>
                
                <div class="carousel-nav"> 
                    <button class="carousel-btn" id="prevBtn"> 
                        <i class="fas fa-chevron-left"></i> 
                    </button> 
                    <div class="carousel-indicators"> 
                        <div class="carousel-dot active" data-slide="0"></div> 
                        <div class="carousel-dot" data-slide="1"></div> 
                        <div class="carousel-dot" data-slide="2"></div> 
                    </div> 
                    <button class="carousel-btn" id="nextBtn"> 
                        <i class="fas fa-chevron-right"></i> 
                    </button> 
                </div> 
            </div> 
        </div> 
    </section>

    <!-- Document Categories Section -->
    <section class="categories-section" id="categories">
        <div class="section-container">
            <div class="section-header">
                <span class="section-label">Kategori Dokumen</span>
                <h2 class="section-title">Jelajahi Dokumentasi</h2>
                <p class="section-description">Temukan berbagai jenis dokumen statistik yang tersedia</p>
            </div>
            
            <div class="categories-grid">
                @php
                $categories = [
                    ['icon' => 'book', 'name' => 'Buku Pedoman', 'count' => 145, 'color' => '#6366f1'],
                    ['icon' => 'newspaper', 'name' => 'Jurnal', 'count' => 230, 'color' => '#8b5cf6'],
                    ['icon' => 'file-alt', 'name' => 'Buletin', 'count' => 87, 'color' => '#a855f7'],
                    ['icon' => 'chart-bar', 'name' => 'Laporan Kegiatan', 'count' => 198, 'color' => '#ec4899'],
                    ['icon' => 'book-open', 'name' => 'Buku Terbitan', 'count' => 156, 'color' => '#f59e0b'],
                    ['icon' => 'gavel', 'name' => 'Perundangan', 'count' => 92, 'color' => '#10b981'],
                    ['icon' => 'poll', 'name' => 'Kuisioner', 'count' => 124, 'color' => '#3b82f6'],
                    ['icon' => 'folder', 'name' => 'Dokumen Lainnya', 'count' => 218, 'color' => '#ef4444'],
                ];
                @endphp
                
                @foreach($categories as $category)
                <div class="category-card" style="--category-color: {{ $category['color'] }}">
                    <div class="category-icon">
                        <i class="fas fa-{{ $category['icon'] }}"></i>
                    </div>
                    <h3>{{ $category['name'] }}</h3>
                    <p class="category-count">{{ $category['count'] }} Dokumen</p>
                    <a href="#" class="category-link">Lihat Semua <i class="fas fa-arrow-right"></i></a>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="statistics-section" id="statistics">
        <div class="section-container">
            <div class="stats-content">
                <div class="stats-text">
                    <span class="section-label">Statistik Platform</span>
                    <h2 class="section-title">Dipercaya oleh Ribuan Pengguna</h2>
                    <p class="section-description">
                        Platform DKS telah membantu berbagai organisasi dalam mengelola dokumentasi statistik
                        dengan lebih efisien dan terstruktur.
                    </p>

                    <div class="stats-list">
                        <div class="stats-item">
                            <i class="fas fa-check-circle"></i>
                            <span>Terintegrasi dengan sistem</span>
                        </div>
                        <div class="stats-item">
                            <i class="fas fa-check-circle"></i>
                            <span>Support 24/7 dari tim </span>
                        </div>
                        <div class="stats-item">
                            <i class="fas fa-check-circle"></i>
                            <span>Regular update dan maintenance</span>
                        </div>
                    </div>
                </div>

                <div class="stats-cards">

                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <h3 class="stat-value" data-target="{{ $stats['total_dokumen'] }}">0</h3>
                        <p class="stat-label">Total Dokumen</p>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h3 class="stat-value" data-target="{{ $stats['pengguna_aktif'] }}">0</h3>
                        <p class="stat-label">Pengguna Aktif</p>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-download"></i>
                        </div>
                        <h3 class="stat-value" data-target="{{ $stats['total_download'] }}">0</h3>
                        <p class="stat-label">Total Download</p>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h3 class="stat-value" data-target="{{ $stats['kepuasan'] }}">0</h3>
                        <p class="stat-label">% Kepuasan</p>
                    </div>

                </div>
            </div>
        </div>
        <script>
    document.addEventListener("DOMContentLoaded", () => {
        document.querySelectorAll(".stat-value").forEach(el => {
            const target = +el.dataset.target;
            let count = 0;
            const speed = target / 100;

            const update = () => {
                count += speed;
                if (count < target) {
                    el.innerText = Math.floor(count);
                    requestAnimationFrame(update);
                } else {
                    el.innerText = target;
                }
            };

            update();
        });
    });
    </script>

    </section>


    <!-- Upload Section -->
    @if(auth()->check() && auth()->user()->role === 'user')
    <section class="upload-section" id="upload">
        <div class="info-container">
            <div class="upload-container">
                <div class="upload-icon">
                    <i class="fas fa-cloud-upload-alt"></i>
                </div>
                <h2 class="upload-header">Unggah File Dokumentasi Statistik</h2>
                <p class="upload-description">
                    Upload file statistik Anda secara cepat dan aman. Sistem DKS akan membantu menyimpan dan mengelola file Anda dengan efisien.
                </p>
                
                <div class="upload-features">
                    <div class="upload-feature">
                        <i class="fas fa-check"></i>
                        <span>Multi-format support</span>
                    </div>
                    <div class="upload-feature">
                        <i class="fas fa-check"></i>
                        <span>Auto backup & versioning</span>
                    </div>
                    <div class="upload-feature">
                        <i class="fas fa-check"></i>
                        <span>Enkripsi 256-bit</span>
                    </div>
                </div>
                
                <div class="upload-buttons">
                    <button type="button" class="upload-trigger" onclick="toggleUploadDropdown()">
                        <i class="fas fa-cloud-upload-alt"></i>
                        Upload File Sekarang
                        <i class="fas fa-chevron-down dropdown-arrow"></i>
                    </button>
                </div>

                <!-- Dropdown Form -->
                <div id="uploadDropdown" class="upload-dropdown">
                    <div class="dropdown-content">
                        <div class="dropdown-header">
                            <h3><i class="fas fa-file-upload"></i> Form Upload Dokumentasi</h3>
                            <p>Lengkapi form di bawah untuk mengupload dokumen</p>
                        </div>

                        <form action="{{ route('user.file.store') }}" method="POST" enctype="multipart/form-data" class="upload-form">
                            @csrf

                            <div class="form-row">
                                <div class="form-group">
                                    <label><i class="fas fa-paperclip"></i> Nama Kegiatan</label>
                                    <select name="nama_kegiatan_id" required>
                                        <option value=""> Pilih Nama Kegiatan </option>
                                        @foreach($namaKegiatan as $nk)
                                            <option value="{{ $nk->id }}">{{ $nk->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label><i class="fas fa-file-alt"></i> Jenis Dokumen</label>
                                    <select name="jenis_dokumen_id" required>
                                        <option value=""> Pilih Jenis Dokumen </option>
                                        @foreach($jenisDokumen as $jd)
                                            <option value="{{ $jd->id }}">{{ $jd->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label><i class="fas fa-pen"></i> Judul Kegiatan</label>
                                    <input type="text" name="judul_kegiatan" placeholder="Masukkan judul kegiatan" required>
                                </div>

                                <div class="form-group">
                                    <label><i class="fas fa-calendar-alt"></i> Tahun Terbit</label>
                                    <select name="tahun_terbit" class="form-control" required>
                                    <option value="">Pilih Tahun</option>
                                    @for($y = date('Y'); $y >= 1900; $y--)
                                        <option value="{{ $y }}">{{ $y }}</option>
                                    @endfor
                                    </select>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label><i class="fas fa-project-diagram"></i> Unit Kerja (Opsional)</label>
                                    <select name="unit_kerja_id">
                                        <option value=""> Pilih Unit Kerja </option>
                                        @foreach($unitKerja as $uk)
                                            <option value="{{ $uk->id }}">{{ $uk->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label><i class="fas fa-hourglass-half"></i> Periode Kegiatan</label>
                                    <input
                                        type="text"
                                        id="periode_kegiatan"
                                        name="periode_kegiatan"
                                        placeholder="Pilih Bulan & Tahun"
                                        readonly
                                        required
                                    >
                                </div>
                            </div>
                            <script>
                                flatpickr("#periode_kegiatan", {
                                    dateFormat: "Y-m",
                                    plugins: [new monthSelectPlugin({ shorthand: true, dateFormat: "Y-m" })]
                                });
                            </script>

                            <div class="form-group file-upload-group">
                                <label><i class="fas fa-folder"></i> File Dokumentasi (PDF / DOCX)</label>
                                <div class="file-input-wrapper">
                                    <input type="file" name="file" id="fileInput" accept=".pdf,.docx" required>
                                    <label for="fileInput" class="file-input-label">
                                        <i class="fas fa-cloud-upload-alt"></i>
                                        <span id="fileName">Pilih file atau drag & drop di sini</span>
                                        <span class="file-size-limit">Max 10MB</span>
                                    </label>
                                </div>
                            </div>

                            <div class="form-actions">
                                <button type="button" class="btn-cancel" onclick="toggleUploadDropdown()">
                                    <i class="fas fa-times"></i> Batal
                                </button>
                                <button type="submit" class="btn-submit">
                                    <i class="fas fa-upload"></i> Upload Dokumentasi
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @if(session('success'))
        <div class="alert-success" id="uploadSuccessAlert">
            <i class="fas fa-check-circle"></i>
            <span>{{ session('success') }}</span>
            <button onclick="this.parentElement.remove()">×</button>
        </div>
    @endif
    <script>
        setTimeout(() => {
            const alert = document.getElementById('uploadSuccessAlert');
            if (alert) alert.remove();
        }, 4000);
    </script>
    @endif  

</div>
<style>
    .features-section,
    .categories-section,
    .statistics-section {
        background: transparent !important;
    }
    /* ==================== UPLOAD DROPDOWN STYLES ==================== */
    .upload-trigger {
        display: inline-flex;
        align-items: center;
        gap: 0.8rem;
        padding: 1.2rem 3rem;
        border-radius: 50px;
        background: linear-gradient(135deg, #f8ca19 0%, #d9a859 100%);
        color: white;
        border: none;
        font-weight: 600;
        font-size: 1.1rem;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 10px 30px rgba(248, 202, 25, 0.4);
        position: relative;
    }

    .upload-trigger:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 40px rgba(248, 202, 25, 0.6);
    }

    .upload-trigger .dropdown-arrow {
        font-size: 0.9rem;
        transition: transform 0.3s ease;
    }

    .upload-trigger.active .dropdown-arrow {
        transform: rotate(180deg);
    }

    .upload-dropdown {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        margin-top: 2rem;
    }

    .upload-dropdown.show {
        max-height: 2000px;
    }

    .dropdown-content {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border-radius: 25px;
        padding: 2.5rem;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
        border: 1px solid rgba(255, 255, 255, 0.3);
        animation: slideDown 0.5s ease-out;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .dropdown-header {
        text-align: center;
        margin-bottom: 2.5rem;
        padding-bottom: 1.5rem;
        border-bottom: 2px solid rgba(248, 202, 25, 0.3);
    }

    .dropdown-header h3 {
        font-size: 1.8rem;
        color: #533cc3;
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.8rem;
    }

    .dropdown-header h3 i {
        color: #f8ca19;
    }

    .dropdown-header p {
        color: rgba(83, 60, 195, 0.7);
        font-size: 1rem;
    }

    .upload-form {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .form-row {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1.5rem;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 0.6rem;
    }

    .form-group label {
        font-weight: 600;
        color: #533cc3;
        font-size: 0.95rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .form-group label i {
        color: #f8ca19;
        font-size: 1rem;
    }

    .form-group input,
    .form-group select {
        padding: 0.9rem 1.2rem;
        border: 2px solid rgba(83, 60, 195, 0.2);
        border-radius: 12px;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: white;
        color: #333;
    }

    .form-group input:focus,
    .form-group select:focus {
        outline: none;
        border-color: #f8ca19;
        box-shadow: 0 0 0 3px rgba(248, 202, 25, 0.1);
    }

    .form-group select {
        cursor: pointer;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23533cc3' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 1rem center;
        padding-right: 3rem;
    }

    /* File Upload Styling */
    .file-upload-group {
        grid-column: 1 / -1;
    }

    .file-input-wrapper {
        position: relative;
    }

    .file-input-wrapper input[type="file"] {
        position: absolute;
        opacity: 0;
        width: 0;
        height: 0;
    }

    .file-input-label {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 3rem;
        border: 3px dashed rgba(248, 202, 25, 0.5);
        border-radius: 15px;
        background: rgba(248, 202, 25, 0.05);
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .file-input-label:hover {
        border-color: #f8ca19;
        background: rgba(248, 202, 25, 0.1);
        transform: translateY(-2px);
    }

    .file-input-label i {
        font-size: 3rem;
        color: #f8ca19;
        margin-bottom: 1rem;
    }

    .file-input-label span {
        color: #533cc3;
        font-weight: 600;
        font-size: 1.05rem;
    }

    .file-size-limit {
        font-size: 0.85rem !important;
        color: rgba(83, 60, 195, 0.6) !important;
        font-weight: 400 !important;
        margin-top: 0.5rem;
    }

    .file-input-wrapper input[type="file"]:focus + .file-input-label {
        border-color: #f8ca19;
        box-shadow: 0 0 0 3px rgba(248, 202, 25, 0.2);
    }

    /* Form Actions */
    .form-actions {
        display: flex;
        gap: 1rem;
        justify-content: center;
        margin-top: 1.5rem;
        padding-top: 1.5rem;
        border-top: 2px solid rgba(248, 202, 25, 0.2);
    }

    .btn-cancel,
    .btn-submit {
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        padding: 1rem 2.5rem;
        border-radius: 50px;
        font-weight: 600;
        font-size: 1rem;
        cursor: pointer;
        transition: all 0.3s ease;
        border: none;
    }

    .btn-cancel {
        background: rgba(239, 68, 68, 0.1);
        color: #ef4444;
        border: 2px solid #ef4444;
    }

    .btn-cancel:hover {
        background: #ef4444;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(239, 68, 68, 0.3);
    }

    .btn-submit {
        background: linear-gradient(135deg, #f8ca19 0%, #d9a859 100%);
        color: white;
        box-shadow: 0 8px 20px rgba(248, 202, 25, 0.3);
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 30px rgba(248, 202, 25, 0.5);
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .form-row {
            grid-template-columns: 1fr;
        }
        
        .dropdown-content {
            padding: 1.5rem;
        }
        
        .form-actions {
            flex-direction: column;
        }
        
        .btn-cancel,
        .btn-submit {
            width: 100%;
            justify-content: center;
        }
    }
/* ==================== HERO ENHANCEMENTS ==================== */
.hero-particles {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    overflow: hidden;
    pointer-events: none;
}

.hero-particles::before,
.hero-particles::after {
    content: '';
    position: absolute;
    width: 400px;
    height: 400px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(168, 85, 247, 0.1) 0%, transparent 70%);
    animation: float-particles 20s infinite ease-in-out;
}

.hero-particles::before {
    top: 10%;
    left: 10%;
}

.hero-particles::after {
    bottom: 10%;
    right: 10%;
    animation-delay: -10s;
}

@keyframes float-particles {
    0%, 100% { transform: translate(0, 0) scale(1); }
    25% { transform: translate(50px, -50px) scale(1.1); }
    50% { transform: translate(-30px, 30px) scale(0.9); }
    75% { transform: translate(30px, 50px) scale(1.05); }
}

.hero-subtitle {
    font-size: 0.9rem !important;
    font-weight: 600 !important;
    text-transform: uppercase;
    letter-spacing: 3px;
    color: #f8ca19 !important;
    margin-bottom: 1rem !important;
}

.hero-title {
    font-size: 4rem !important;
    font-weight: 900 !important;
    line-height: 1.1 !important;
    margin-bottom: 1.5rem !important;
}

.hero-description {
    font-size: 1.15rem !important;
    line-height: 1.8 !important;
    margin-bottom: 2.5rem !important;
    opacity: 0.95 !important;
}

.hero-buttons {
    display: flex;
    gap: 1rem;
    margin-bottom: 3rem;
    flex-wrap: wrap;
}

.cta-button.primary {
    background: linear-gradient(135deg, #f8ca19 0%, #d9a859 100%);
    box-shadow: 0 10px 30px rgba(248, 202, 25, 0.4);
}

.cta-button.secondary {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border: 2px solid rgba(255, 255, 255, 0.3);
}

.cta-button.secondary:hover {
    background: rgba(255, 255, 255, 0.2);
    border-color: rgba(255, 255, 255, 0.5);
}

/* Hero Stats Counter */
.hero-stats {
    display: flex;
    gap: 3rem;
    margin-top: 3rem;
    padding-top: 2rem;
    border-top: 1px solid rgba(255, 255, 255, 0.2);
}

.stat-item {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.stat-number {
    font-size: 2.5rem;
    font-weight: 800;
    color: #f8ca19;
    line-height: 1;
}

.stat-label {
    font-size: 0.9rem;
    color: rgba(255, 255, 255, 0.8);
    text-transform: uppercase;
    letter-spacing: 1px;
}

/* ==================== FEATURES SECTION ==================== */
.features-section {
    padding: 6rem 2rem;
    background: #533cc3;
    position: relative;
}

.section-container {
    max-width: 1200px;
    margin: 0 auto;
}

.section-header {
    text-align: center;
    margin-bottom: 4rem;
}

.section-label {
    display: inline-block;
    padding: 0.5rem 1.5rem;
    background: rgba(248, 202, 25, 0.2);
    color: #f8ca19;
    border-radius: 50px;
    font-size: 0.85rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 2px;
    margin-bottom: 1rem;
}

.section-title {
    font-size: 3rem;
    font-weight: 800;
    color: white;
    margin-bottom: 1rem;
    line-height: 1.2;
}

.section-description {
    font-size: 1.1rem;
    color: rgba(255, 255, 255, 0.85);
    max-width: 600px;
    margin: 0 auto;
}

.features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 2rem;
}

.feature-card {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(20px);
    border-radius: 20px;
    padding: 2.5rem;
    border: 1px solid rgba(255, 255, 255, 0.1);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
}

.feature-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #f8ca19, #d9a859);
    transform: scaleX(0);
    transform-origin: left;
    transition: transform 0.4s ease;
}

.feature-card:hover {
    transform: translateY(-10px);
    background: rgba(255, 255, 255, 0.08);
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
}

.feature-card:hover::before {
    transform: scaleX(1);
}

.feature-icon {
    width: 70px;
    height: 70px;
    background: linear-gradient(135deg, #f8ca19 0%, #d9a859 100%);
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 1.5rem;
    transition: transform 0.4s ease;
}

.feature-card:hover .feature-icon {
    transform: scale(1.1) rotate(5deg);
}

.feature-icon i {
    font-size: 2rem;
    color: white;
}

.feature-card h3 {
    font-size: 1.4rem;
    font-weight: 700;
    color: white;
    margin-bottom: 1rem;
}

.feature-card p {
    font-size: 1rem;
    color: rgba(255, 255, 255, 0.85);
    line-height: 1.7;
}

/* ==================== CAROUSEL ENHANCEMENTS ==================== */
.carousel-header-wrapper {
    display: flex;
    justify-content: center;
    align-items: center;
    margin-bottom: 2rem;
}

.carousel-header-wrapper .section-label {
    margin-bottom: 0;
}

.slide-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #f8ca19 0%, #d9a859 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.5rem;
    box-shadow: 0 10px 30px rgba(248, 202, 25, 0.3);
}

.slide-icon i {
    font-size: 2rem;
    color: white;
}

.carousel-progress {
    width: 100%;
    height: 4px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 2px;
    margin-top: 2rem;
    overflow: hidden;
}

.progress-bar {
    height: 100%;
    background: linear-gradient(90deg, #f8ca19, #d9a859);
    width: 0%;
    transition: width 6s linear;
}

/* ==================== CATEGORIES SECTION ==================== */
.categories-section {
    padding: 6rem 2rem;
    background: #533cc3;
}

.categories-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 2rem;
}

.category-card {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(20px);
    border-radius: 20px;
    padding: 2.5rem;
    border: 1px solid rgba(255, 255, 255, 0.1);
    text-align: center;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
}

.category-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: var(--category-color);
    transform: scaleX(0);
    transform-origin: left;
    transition: transform 0.4s ease;
}

.category-card:hover {
    transform: translateY(-10px);
    background: rgba(255, 255, 255, 0.08);
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
}

.category-card:hover::before {
    transform: scaleX(1);
}

.category-icon {
    width: 80px;
    height: 80px;
    background: var(--category-color);
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.5rem;
    transition: transform 0.4s ease;
}

.category-card:hover .category-icon {
    transform: scale(1.1) rotate(5deg);
}

.category-icon i {
    font-size: 2rem;
    color: white;
}

.category-card h3 {
    font-size: 1.3rem;
    font-weight: 700;
    color: white;
    margin-bottom: 0.5rem;
}

.category-count {
    font-size: 0.95rem;
    color: rgba(255, 255, 255, 0.7);
    margin-bottom: 1.5rem;
}

.category-link {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    color: #f8ca19;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.95rem;
    transition: all 0.3s ease;
}

.category-link:hover {
    gap: 1rem;
}

.category-link i {
    transition: transform 0.3s ease;
}

.category-link:hover i {
    transform: translateX(5px);
}

/* ==================== STATISTICS SECTION ==================== */
.statistics-section {
    padding: 6rem 2rem;
    background: #533cc3;
}

.stats-content {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 4rem;
    align-items: center;
}

.stats-text .section-label {
    margin-bottom: 1rem;
}

.stats-text .section-title {
    text-align: left;
    font-size: 2.5rem;
    margin-bottom: 1.5rem;
}

.stats-text .section-description {
    text-align: left;
    margin: 0 0 2rem 0;
}

.stats-list {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.stats-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    color: rgba(255, 255, 255, 0.9);
    font-size: 1.05rem;
}

.stats-item i {
    color: #f8ca19;
    font-size: 1.2rem;
}

.stats-cards {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1.5rem;
}

.stat-card {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(20px);
    border-radius: 20px;
    padding: 2rem;
    border: 1px solid rgba(255, 255, 255, 0.1);
    text-align: center;
    transition: all 0.4s ease;
}

.stat-card:hover {
    transform: translateY(-5px);
    background: rgba(255, 255, 255, 0.08);
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
}

.stat-card .stat-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #f8ca19 0%, #d9a859 100%);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1rem;
}

.stat-card .stat-icon i {
    font-size: 1.5rem;
    color: white;
}

.stat-card .stat-value {
    font-size: 2.5rem;
    font-weight: 800;
    color: white;
    margin-bottom: 0.5rem;
}

.stat-card .stat-label {
    font-size: 0.95rem;
    color: rgba(255, 255, 255, 0.8);
}

/* ==================== UPLOAD SECTION ENHANCEMENTS ==================== */
.upload-icon {
    width: 100px;
    height: 100px;
    background: linear-gradient(135deg, #f8ca19 0%, #d9a859 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 2rem;
    box-shadow: 0 15px 40px rgba(248, 202, 25, 0.4);
    animation: pulse-upload 3s infinite;
}

@keyframes pulse-upload {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
}

.upload-icon i {
    font-size: 3rem;
    color: white;
}

.upload-features {
    display: flex;
    justify-content: center;
    gap: 2rem;
    margin: 2rem 0;
    flex-wrap: wrap;
}

.upload-feature {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: rgba(255, 255, 255, 0.9);
    font-size: 0.95rem;
}

.upload-feature i {
    color: #f8ca19;
    font-size: 1.2rem;
}

.upload-buttons {
    display: flex;
    gap: 1rem;
    justify-content: center;
    flex-wrap: wrap;
}

.upload-button {
    display: inline-flex;
    align-items: center;
    gap: 0.8rem;
    padding: 1rem 2.5rem;
    border-radius: 50px;
    font-weight: 600;
    font-size: 1.1rem;
    text-decoration: none;
    transition: all 0.3s ease;
}

.upload-button.primary {
    background: linear-gradient(135deg, #f8ca19 0%, #d9a859 100%);
    color: white;
    box-shadow: 0 10px 30px rgba(248, 202, 25, 0.4);
}

.upload-button.primary:hover {
    transform: translateY(-3px) scale(1.05);
    box-shadow: 0 15px 40px rgba(248, 202, 25, 0.6);
}

.upload-button.secondary {
    background: rgba(255, 255, 255, 0.1);
    color: white;
    border: 2px solid rgba(255, 255, 255, 0.3);
}

.upload-button.secondary:hover {
    background: rgba(255, 255, 255, 0.2);
    border-color: rgba(255, 255, 255, 0.5);
}

/* ==================== RESPONSIVE DESIGN ==================== */
@media (max-width: 992px) {
    .section-title {
        font-size: 2.5rem;
    }
    
    .hero-title {
        font-size: 3rem !important;
    }
    
    .stats-content {
        grid-template-columns: 1fr;
        gap: 3rem;
    }
    
    .stats-text .section-title,
    .stats-text .section-description {
        text-align: center;
    }
    
    .stats-list {
        align-items: center;
    }
}

@media (max-width: 768px) {
    .section-title {
        font-size: 2rem;
    }
    
    .hero-title {
        font-size: 2.5rem !important;
    }
    
    .hero-stats {
        flex-direction: column;
        gap: 1.5rem;
    }
    
    .hero-buttons {
        flex-direction: column;
    }
    
    .cta-button {
        width: 100%;
        justify-content: center;
    }
    
    .features-grid,
    .categories-grid {
        grid-template-columns: 1fr;
    }
    
    .stats-cards {
        grid-template-columns: 1fr;
    }
    
    .upload-features {
        flex-direction: column;
        align-items: center;
    }
}

@media (max-width: 480px) {
    .section-title {
        font-size: 1.75rem;
    }
    
    .hero-title {
        font-size: 2rem !important;
    }
    
    .feature-card,
    .category-card {
        padding: 1.5rem;
    }
}

/* Counter Animation */
@keyframes countUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.stat-value {
    animation: countUp 0.5s ease-out;
}
</style>

<script>
// Toggle Upload Dropdown
function toggleUploadDropdown() {
    const dropdown = document.getElementById('uploadDropdown');
    const trigger = document.querySelector('.upload-trigger');
    
    dropdown.classList.toggle('show');
    trigger.classList.toggle('active');
    
    // Smooth scroll to dropdown when opening
    if (dropdown.classList.contains('show')) {
        setTimeout(() => {
            dropdown.scrollIntoView({ 
                behavior: 'smooth', 
                block: 'nearest' 
            });
        }, 100);
    }
}

// File input handler
document.addEventListener('DOMContentLoaded', function() {
    const fileInput = document.getElementById('fileInput');
    const fileName = document.getElementById('fileName');
    
    if (fileInput) {
        fileInput.addEventListener('change', function(e) {
            if (this.files && this.files[0]) {
                const file = this.files[0];
                const fileSize = (file.size / 1024 / 1024).toFixed(2); // MB
                fileName.textContent = `${file.name} (${fileSize} MB)`;
                
                // Validate file size (max 10MB)
                if (file.size > 10 * 1024 * 1024) {
                    alert('Ukuran file terlalu besar! Maksimal 10MB');
                    this.value = '';
                    fileName.textContent = 'Pilih file atau drag & drop di sini';
                }
            }
        });
    }
    
    // Drag and drop functionality
    const fileInputLabel = document.querySelector('.file-input-label');
    
    if (fileInputLabel) {
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            fileInputLabel.addEventListener(eventName, preventDefaults, false);
        });
        
        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }
        
        ['dragenter', 'dragover'].forEach(eventName => {
            fileInputLabel.addEventListener(eventName, () => {
                fileInputLabel.style.borderColor = '#f8ca19';
                fileInputLabel.style.background = 'rgba(248, 202, 25, 0.15)';
            }, false);
        });
        
        ['dragleave', 'drop'].forEach(eventName => {
            fileInputLabel.addEventListener(eventName, () => {
                fileInputLabel.style.borderColor = 'rgba(248, 202, 25, 0.5)';
                fileInputLabel.style.background = 'rgba(248, 202, 25, 0.05)';
            }, false);
        });
        
        fileInputLabel.addEventListener('drop', function(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            
            if (fileInput && files.length > 0) {
                fileInput.files = files;
                const event = new Event('change', { bubbles: true });
                fileInput.dispatchEvent(event);
            }
        }, false);
    }
});

// Close dropdown when clicking outside
document.addEventListener('click', function(event) {
    const dropdown = document.getElementById('uploadDropdown');
    const trigger = document.querySelector('.upload-trigger');
    const dropdownContent = document.querySelector('.dropdown-content');
    
    if (dropdown && dropdown.classList.contains('show')) {
        if (!trigger.contains(event.target) && !dropdownContent.contains(event.target)) {
            toggleUploadDropdown();
        }
    }
});

// Close dropdown on ESC key
document.addEventListener('keydown', function(e) {
    const dropdown = document.getElementById('uploadDropdown');
    if (e.key === 'Escape' && dropdown && dropdown.classList.contains('show')) {
        toggleUploadDropdown();
    }
});

document.addEventListener('DOMContentLoaded', function() {
    // Counter Animation
    function animateCounter(element) {
        const target = parseInt(element.getAttribute('data-target'));
        const duration = 2000;
        const increment = target / (duration / 16);
        let current = 0;
        
        const updateCounter = () => {
            current += increment;
            if (current < target) {
                element.textContent = Math.floor(current);
                requestAnimationFrame(updateCounter);
            } else {
                element.textContent = target;
            }
        };
        
        updateCounter();
    }
    
    // Intersection Observer for counter animation
    const observerOptions = {
        threshold: 0.5,
        rootMargin: '0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const counters = entry.target.querySelectorAll('[data-target]');
                counters.forEach(counter => {
                    if (!counter.classList.contains('counted')) {
                        animateCounter(counter);
                        counter.classList.add('counted');
                    }
                });
            }
        });
    }, observerOptions);
    
    // Observe stats sections
    const statsSections = document.querySelectorAll('.hero-stats, .stats-cards');
    statsSections.forEach(section => observer.observe(section));
    
    // Progress bar animation for carousel
    const progressBar = document.querySelector('.progress-bar');
    
    function updateProgressBar() {
        if (progressBar) {
            progressBar.style.width = '0%';
            setTimeout(() => {
                progressBar.style.width = '100%';
            }, 100);
        }
    }
    
    // Start progress bar animation
    updateProgressBar();
    
    // Update progress bar on slide change
    const carouselBtns = document.querySelectorAll('.carousel-btn, .carousel-dot');
    carouselBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            updateProgressBar();
        });
    });
    
    // Auto-restart progress bar
    setInterval(() => {
        updateProgressBar();
    }, 6000);
    
    // Smooth scroll for all anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            if (href !== '#') {
                e.preventDefault();
                const target = document.querySelector(href);
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            }
        });
    });
    
    // Parallax effect for geometric shape
    window.addEventListener('scroll', () => {
        const scrolled = window.pageYOffset;
        const geometric = document.querySelector('.geometric-3d');
        if (geometric) {
            geometric.style.transform = `translateY(${scrolled * 0.3}px)`;
        }
    });
    
    // Add loading animation class
    const pageWrapper = document.querySelector('.page-wrapper');
    if (pageWrapper) {
        pageWrapper.classList.add('show');
    }
});
document.addEventListener('DOMContentLoaded', function () {

    if (window.flatpickr && window.monthSelectPlugin) {

        const periode = document.getElementById('periode_kegiatan');

        if (periode) {
            flatpickr(periode, {
                locale: 'id',
                plugins: [
                    new monthSelectPlugin({
                        shorthand: true,
                        dateFormat: "Y-m",
                        altFormat: "F Y"
                    })
                ]
            });
        }

    }

});
</script>
@endsection