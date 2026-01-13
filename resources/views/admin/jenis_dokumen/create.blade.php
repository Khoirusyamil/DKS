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
    margin: 2rem 0;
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
    max-height: 80vh;
    overflow-y: auto;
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
    box-shadow: 0 4px 10px rgba(0,0,0,0.15);
}

.btn-submit:hover {
    background: #4338ca;
}
</style>

<!-- Modal Create Jenis Dokumen -->
<div id="modalJenisDokumen" class="modal-overlay" onclick="closeModal()">
    <div class="modal-box" onclick="event.stopPropagation()">

        <!-- Header -->
        <div class="modal-header">
            <h3>➕ Tambah Jenis Dokumen</h3>
            <button type="button" onclick="closeModal()">&times;</button>
        </div>

        <!-- Form -->
        <form action="{{ route('admin.jenis_dokumen.store') }}"
              method="POST"
              class="modal-form">
            @csrf

            <div class="form-group">
                <label>
                    <i class="fas fa-file-alt"></i> Jenis Dokumen
                </label>
                <input type="text"
                       name="nama"
                       value="{{ old('nama') }}"
                       placeholder="Masukkan Jenis Dokumen..."
                       class="form-control"
                       required>
            </div>

            <!-- Action Buttons -->
            <div class="modal-actions">
                <button type="button"
                        class="btn-back"
                        onclick="closeModal()">
                    Back
                </button>
                <button type="submit"
                        class="btn-submit">
                    Submit
                </button>
            </div>
        </form>
    </div>
</div>
