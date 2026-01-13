<style>
/* ===== MODAL OVERLAY ===== */
.modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.5);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 50;
    padding: 1rem;
}

/* ===== MODAL BOX ===== */
.modal-box {
    background: #ffffff;
    width: 100%;
    max-width: 640px;
    border-radius: 1.25rem;
    box-shadow: 0 25px 50px rgba(0,0,0,0.25);
    overflow: hidden;
    transform: scale(0.95);
    transition: all 0.3s ease;
}

/* ===== HEADER ===== */
.modal-header {
    padding: 1rem 1.5rem;
    background: linear-gradient(to right, #3b82f6, #8b5cf6);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.modal-header h3 {
    font-size: 1.125rem;
    font-weight: bold;
    color: #ffffff;
}

.modal-header button {
    background: none;
    border: none;
    color: #ffffff;
    font-size: 1.75rem;
    cursor: pointer;
}

/* ===== FORM ===== */
.modal-form {
    padding: 1.5rem;
}

.form-group {
    margin-bottom: 1.25rem;
}

.form-group label {
    display: block;
    font-size: 0.875rem;
    font-weight: 600;
    color: #374151;
    margin-bottom: 0.25rem;
}

.form-control {
    width: 100%;
    padding: 0.6rem 1rem;
    border: 1px solid #d1d5db;
    border-radius: 0.5rem;
    outline: none;
}

.form-control:focus {
    border-color: #6366f1;
    box-shadow: 0 0 0 2px rgba(99,102,241,0.4);
}

/* ===== BUTTONS ===== */
.modal-actions {
    display: flex;
    justify-content: flex-end;
    gap: 0.75rem;
    margin-top: 1.5rem;
}

.btn-back {
    padding: 0.5rem 1rem;
    background: #e5e7eb;
    color: #1f2937;
    border-radius: 0.5rem;
    border: none;
    cursor: pointer;
}

.btn-back:hover {
    background: #d1d5db;
}

.btn-submit {
    padding: 0.5rem 1.25rem;
    background: #4f46e5;
    color: #ffffff;
    border-radius: 0.5rem;
    border: none;
    cursor: pointer;
}

.btn-submit:hover {
    background: #4338ca;
}
</style>

<!-- ================= MODAL CREATE UNIT KERJA ================= -->
<div id="modalUnitKerja" class="modal-overlay" onclick="closeModal()">
    <div class="modal-box" onclick="event.stopPropagation()">

        <!-- Header -->
        <div class="modal-header">
            <h3>
                <i class="fas fa-plus-circle mr-2"></i>
                Tambah Unit Kerja
            </h3>
            <button type="button" onclick="closeModal()">&times;</button>
        </div>

        <!-- Form -->
        <form action="{{ route('admin.unit_kerja.store') }}"
              method="POST"
              class="modal-form">
            @csrf

            <!-- ID ORG -->
            <div class="form-group">
                <label>
                    <i class="fas fa-id-badge mr-1"></i> ID Org
                </label>
                <input type="number"
                       name="id_org"
                       value="{{ old('id_org') }}"
                       placeholder="Contoh: 53000"
                       class="form-control"
                       required>

            </div>

            <!-- KODE ORG -->
            <div class="form-group">
                <label>
                    <i class="fas fa-code mr-1"></i> Kode Org
                </label>
                <input type="text"
                       name="kode_org"
                       value="{{ old('kode_org') }}"
                       placeholder="Contoh: 53000"
                       class="form-control"
                       required>

            </div>

            <!-- NAMA -->
            <div class="form-group">
                <label>
                    <i class="fas fa-project-diagram mr-1"></i> Nama Unit Kerja
                </label>
                <input type="text"
                       name="nama"
                       value="{{ old('nama') }}"
                       placeholder="Masukkan Nama Unit Kerja..."
                       class="form-control"
                       required>
            </div>

            <!-- ACTION -->
            <div class="modal-actions">
                <button type="button" class="btn-back" onclick="closeModal()">
                    Batal
                </button>
                <button type="submit" class="btn-submit">
                    Simpan
                </button>
            </div>
        </form>

    </div>
</div>
