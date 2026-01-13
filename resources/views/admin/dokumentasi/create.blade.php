<style>
    /* ===== MODAL OVERLAY ===== */
    .modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.5);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 50;
        padding: 1rem;
    }

    .modal-overlay.active {
        display: flex;
    }

    /* ===== MODAL BOX ===== */
    .modal-box {
        background: #ffffff;
        width: 100%;
        max-width: 640px;
        border-radius: 1rem;
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.25);
        overflow: hidden;
        transform: scale(0.95);
        transition: all 0.3s ease;
        max-height: 90vh;
        display: flex;
        flex-direction: column;
    }

    .modal-overlay.active .modal-box {
        transform: scale(1);
    }

    /* ===== HEADER ===== */
    .modal-header {
        padding: 1.25rem 1.5rem;
        background: linear-gradient(to right, #3b82f6, #8b5cf6);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-shrink: 0;
    }

    .modal-header h3 {
        font-size: 1.25rem;
        font-weight: 600;
        color: #ffffff;
        margin: 0;
    }

    .modal-header button {
        background: none;
        border: none;
        color: #ffffff;
        font-size: 1.75rem;
        cursor: pointer;
        line-height: 1;
        padding: 0;
        width: 30px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 4px;
        transition: background 0.2s;
    }

    .modal-header button:hover {
        background: rgba(255, 255, 255, 0.2);
    }

    /* ===== FORM ===== */
    .modal-form {
        padding: 1.5rem;
        overflow-y: auto;
        flex: 1;
    }

    .form-group {
        margin-bottom: 1.25rem;
    }

    .form-group:last-of-type {
        margin-bottom: 0;
    }

    .form-group label {
        display: block;
        font-size: 0.875rem;
        font-weight: 600;
        color: #374151;
        margin-bottom: 0.5rem;
    }

    .form-group label i {
        margin-right: 0.5rem;
        color: #f8ca19;
        width: 16px;
        display: inline-block;
    }

    .form-control {
        width: 100%;
        padding: 0.625rem 1rem;
        border: 1px solid #d1d5db;
        border-radius: 0.5rem;
        outline: none;
        font-size: 0.9375rem;
        transition: all 0.2s;
        background: #ffffff;
        box-sizing: border-box;
    }

    .form-control:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
    }

    select.form-control {
        cursor: pointer;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23374151' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 1rem center;
        padding-right: 2.5rem;
    }

    /* ===== FILE INPUT ===== */
    .file-upload-group {
        margin-bottom: 1.25rem;
    }

    .file-input-wrapper {
        position: relative;
    }

    .file-input-wrapper input[type="file"] {
        position: absolute;
        opacity: 0;
        width: 0;
        height: 0;
        pointer-events: none;
    }

    .file-input-label {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 2.5rem 1rem;
        border: 2px dashed rgba(248, 202, 25, 0.5);
        border-radius: 0.75rem;
        background: rgba(248, 202, 25, 0.05);
        cursor: pointer;
        transition: all 0.3s ease;
        text-align: center;
    }

    .file-input-label:hover {
        border-color: #f8ca19;
        background: rgba(248, 202, 25, 0.1);
        transform: translateY(-2px);
    }

    .file-input-label i {
        font-size: 2.5rem;
        color: #f8ca19;
        margin-bottom: 0.75rem;
    }

    .file-input-label > span:first-of-type {
        color: #533cc3;
        font-weight: 600;
        font-size: 1rem;
        display: block;
    }

    .file-size-limit {
        font-size: 0.8125rem !important;
        color: rgba(83, 60, 195, 0.6) !important;
        font-weight: 400 !important;
        margin-top: 0.25rem;
        display: block;
        margin-left: 5%;
    }

    .file-input-wrapper input[type="file"]:focus + .file-input-label {
        border-color: #f8ca19;
        box-shadow: 0 0 0 3px rgba(248, 202, 25, 0.15);
    }

    /* ===== BUTTONS ===== */
    .modal-actions {
        display: flex;
        justify-content: flex-end;
        gap: 0.75rem;
        margin-top: 1.5rem;
        padding-top: 1.5rem;
        border-top: 1px solid #e5e7eb;
    }

    .btn-back {
        padding: 0.625rem 1.5rem;
        background: #e5e7eb;
        color: #1f2937;
        border-radius: 0.5rem;
        border: none;
        cursor: pointer;
        font-size: 0.9375rem;
        font-weight: 500;
        transition: all 0.2s;
    }

    .btn-back:hover {
        background: #d1d5db;
    }

    .btn-submit {
        padding: 0.625rem 1.75rem;
        background: #6366f1;
        color: #ffffff;
        border-radius: 0.5rem;
        border: none;
        cursor: pointer;
        font-size: 0.9375rem;
        font-weight: 500;
        box-shadow: 0 4px 10px rgba(99, 102, 241, 0.25);
        transition: all 0.2s;
    }

    .btn-submit:hover {
        background: #4f46e5;
        box-shadow: 0 6px 15px rgba(99, 102, 241, 0.35);
    }

    /* ===== SCROLLBAR STYLING ===== */
    .modal-form::-webkit-scrollbar {
        width: 8px;
    }

    .modal-form::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }

    .modal-form::-webkit-scrollbar-thumb {
        background: #c1c1c1;
        border-radius: 10px;
    }

    .modal-form::-webkit-scrollbar-thumb:hover {
        background: #a8a8a8;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 640px) {
        .modal-box {
            max-width: 95%;
            margin: 1rem;
        }

        .modal-form {
            padding: 1.25rem;
        }

        .modal-header h3 {
            font-size: 1.125rem;
        }

        .file-input-label {
            padding: 2rem 1rem;
        }

        .file-input-label i {
            font-size: 2rem;
        }
    }
</style>

<div id="modalDokumentasi" class="modal-overlay" onclick="closeModal()">
    <div class="modal-box" onclick="event.stopPropagation()">

        <!-- Header -->
        <div class="modal-header">
            <h3>Tambah Dokumentasi</h3>
            <button onclick="closeModal()">&times;</button>
        </div>

        <!-- Form -->
        <form action="{{ route('admin.dokumentasi.store') }}" 
              method="POST" 
              enctype="multipart/form-data" 
              class="modal-form">
            @csrf

            <div class="form-group">
                <label><i class="fas fa-project-diagram"></i> Unit Kerja</label>
                <select name="unit_kerja_id" class="form-control" required>
                    <option value="">Pilih Unit Kerja</option>
                    @foreach($unitKerja as $unit)
                        <option value="{{ $unit->id }}">{{ $unit->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label><i class="fas fa-paperclip"></i> Nama Kegiatan</label>
                <select name="nama_kegiatan_id" class="form-control" required>
                    <option value="">Pilih Nama Kegiatan</option>
                    @foreach($namaKegiatan as $kegiatan)
                        <option value="{{ $kegiatan->id }}">{{ $kegiatan->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label><i class="fas fa-hourglass-half"></i> Periode Kegiatan</label>
                <input type="text" id="periode_kegiatan" name="periode_kegiatan" 
                       class="form-control" placeholder="Contoh: Januari - Maret 2025" required>
            </div>
            <script>
                flatpickr("#periode_kegiatan", {
                    dateFormat: "Y-m",
                    plugins: [new monthSelectPlugin({ shorthand: true, dateFormat: "Y-m" })]
                });
            </script>

            <div class="form-group">
                <label><i class="fas fa-pen"></i> Judul Kegiatan</label>
                <input type="text" name="judul_kegiatan" class="form-control" 
                       placeholder="Masukkan judul kegiatan" required>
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

            <div class="form-group">
                <label><i class="fas fa-file-alt"></i> Jenis Dokumen</label>
                <select name="jenis_dokumen_id" class="form-control" required>
                    <option value="">Pilih Jenis Dokumen</option>
                    @foreach($jenisDokumen as $dokumen)
                        <option value="{{ $dokumen->id }}">{{ $dokumen->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label><i class="fas fa-user"></i> Pengguna</label>
                <select name="user_id" class="form-control" required>
                    <option value="">Pilih Pengguna</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="modal-actions">
                <button type="button" onclick="closeModal()" class="btn-back">Back</button>
                <button type="submit" class="btn-submit">Submit</button>
            </div>

        </form>
    </div>
</div>

<script>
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
</script>