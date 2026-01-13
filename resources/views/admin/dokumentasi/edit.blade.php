{{-- Modal Edit Dokumentasi --}}
<div id="modalEdit" class="modal-overlay" onclick="closeEditModal()">
    <div class="modal-box" onclick="event.stopPropagation()">

        <!-- Header -->
        <div class="modal-header">
            <h3>✏️ Edit Dokumentasi</h3>
            <button type="button" onclick="closeEditModal()">&times;</button>
        </div>

        <!-- Body -->
        <form id="formEdit"
              action="{{ route('admin.dokumentasi.update', ['id' => '__ID__']) }}"
              method="POST"
              enctype="multipart/form-data"
              class="modal-form">
            @csrf
            @method('PUT')

            <input type="hidden" name="id" id="edit_id">

            <!-- Unit Kerja -->
            <div class="form-group">
                <label><i class="fas fa-project-diagram w-5"></i> Unit Kerja</label>
                <select id="edit_unit_kerja_id" name="unit_kerja_id" class="form-control" required>
                    <option value="">-- Pilih Unit Kerja --</option>
                    @foreach($unitKerja as $unit)
                        <option value="{{ $unit->id }}">{{ $unit->nama }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Nama Kegiatan -->
            <div class="form-group">
                <label><i class="fas fa-paperclip w-5"></i> Nama Kegiatan</label>
                <select id="edit_nama_kegiatan_id" name="nama_kegiatan_id" class="form-control" required>
                    <option value="">-- Pilih Nama Kegiatan --</option>
                    @foreach($namaKegiatan as $kegiatan)
                        <option value="{{ $kegiatan->id }}">{{ $kegiatan->nama }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Periode Kegiatan -->
            <div class="form-group">
                <label><i class="fas fa-hourglass-half w-5"></i> Periode Kegiatan</label>
                <input type="text" id="edit_periode" name="periode_kegiatan" class="form-control" required>
            </div>

            <!-- Judul Kegiatan -->
            <div class="form-group">
                <label><i class="fas fa-pen w-5"></i> Judul Kegiatan</label>
                <input type="text" id="edit_judul_kegiatan" name="judul_kegiatan" class="form-control" required>
            </div>

            <!-- Tahun Terbit -->
            <div class="form-group">
                <label><i class="fas fa-calendar-alt w-5"></i> Tahun Terbit</label>
                <select id="edit_tahun_terbit" name="tahun_terbit" class="form-control" required>
                    <option value="">Pilih Tahun</option>
                    @for ($year = date('Y'); $year >= 1900; $year--)
                        <option value="{{ $year }}">{{ $year }}</option>
                    @endfor
                </select>
            </div>

            <!-- Upload File -->
            <div class="form-group file-upload-group">
            <label>
                <i class="fas fa-folder"></i> File Dokumentasi (PDF / DOCX)
            </label>

            <!-- FILE LAMA (INFO SAJA) -->
            <div id="edit_file_old"
                class="mb-2 text-sm text-gray-600 hidden">
            </div>

            <!-- FILE BARU (REPLACE) -->
            <div class="file-input-wrapper">
                <input type="file"
                    name="file"
                    id="editFileInput"
                    accept=".pdf,.docx">

                <label for="editFileInput" class="file-input-label edit-file-label">
                    <i class="fas fa-cloud-upload-alt"></i>
                    <span id="editFileName">Pilih file baru (opsional)</span>
                    <span class="file-size-limit">Max 10MB</span>
                </label>
            </div>
        </div>

            <!-- Jenis Dokumen -->
            <div class="form-group">
                <label><i class="fas fa-file-alt w-5"></i> Jenis Dokumen</label>
                <select id="edit_jenis_dokumen_id" name="jenis_dokumen_id" class="form-control" required>
                    <option value="">-- Pilih Jenis Dokumen --</option>
                    @foreach($jenisDokumen as $dokumen)
                        <option value="{{ $dokumen->id }}">{{ $dokumen->nama }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Pengguna -->
            <div class="form-group">
                <label><i class="fas fa-user w-5"></i> Pengguna</label>
                <select id="edit_user_id" name="user_id" class="form-control" required>
                    <option value="">-- Pilih Pengguna --</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="modal-actions">
                <button type="button" class="btn-back" onclick="closeEditModal()">Back</button>
                <button type="submit" class="btn-submit">Update</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {

    const editFileInput = document.getElementById('editFileInput');
    const editFileName  = document.getElementById('editFileName');
    const editLabel     = document.querySelector('.edit-file-label');

    if (!editFileInput || !editLabel) return;

    // ===============================
    // FILE CHANGE
    // ===============================
    editFileInput.addEventListener('change', function () {
        if (this.files && this.files[0]) {
            const file = this.files[0];
            const sizeMB = (file.size / 1024 / 1024).toFixed(2);

            editFileName.textContent = `${file.name} (${sizeMB} MB)`;

            // Validasi max 10MB
            if (file.size > 10 * 1024 * 1024) {
                alert('Ukuran file terlalu besar! Maksimal 10MB');
                this.value = '';
                editFileName.textContent = 'Pilih file atau drag & drop di sini';
            }
        }
    });

    // ===============================
    // DRAG & DROP
    // ===============================
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(evt => {
        editLabel.addEventListener(evt, preventDefaults, false);
    });

    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }

    ['dragenter', 'dragover'].forEach(evt => {
        editLabel.addEventListener(evt, () => {
            editLabel.style.borderColor = '#f8ca19';
            editLabel.style.background = 'rgba(248, 202, 25, 0.15)';
        });
    });

    ['dragleave', 'drop'].forEach(evt => {
        editLabel.addEventListener(evt, () => {
            editLabel.style.borderColor = 'rgba(248, 202, 25, 0.5)';
            editLabel.style.background = 'rgba(248, 202, 25, 0.05)';
        });
    });

    editLabel.addEventListener('drop', function (e) {
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            editFileInput.files = files;
            editFileInput.dispatchEvent(new Event('change', { bubbles: true }));
        }
    });

});
</script>
