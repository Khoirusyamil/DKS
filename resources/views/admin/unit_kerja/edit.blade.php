{{-- ================= MODAL EDIT UNIT KERJA ================= --}}
<div id="modalEditUnitKerja" class="modal-overlay" onclick="closeEditModal()">
    <div class="modal-box" onclick="event.stopPropagation()">

        <!-- Header -->
        <div class="modal-header">
            <h3>
                <i class="fas fa-edit mr-2"></i>
                Edit Unit Kerja
            </h3>
            <button type="button" onclick="closeEditModal()">&times;</button>
        </div>

        <!-- Form -->
        <form id="formEdit"
              method="POST"
              class="modal-form">
            @csrf
            @method('PUT')

            <input type="hidden" id="edit_id" name="id">

            <!-- ID ORG -->
            <div class="form-group">
                <label>
                    <i class="fas fa-id-badge mr-1"></i> ID Org
                </label>
                <input type="number"
                       name="id_org"
                       id="edit_id_org"
                       class="form-control"
                       placeholder="Contoh: 53000"
                       required>
            </div>

            <!-- KODE ORG -->
            <div class="form-group">
                <label>
                    <i class="fas fa-code mr-1"></i> Kode Org
                </label>
                <input type="text"
                       name="kode_org"
                       id="edit_kode_org"
                       class="form-control"
                       placeholder="Contoh: 530000"
                       required>
            </div>

            <!-- NAMA -->
            <div class="form-group">
                <label>
                    <i class="fas fa-project-diagram mr-1"></i> Nama Unit Kerja
                </label>
                <input type="text"
                       name="nama"
                       id="edit_nama"
                       class="form-control"
                       placeholder="Masukkan Nama Unit Kerja..."
                       required>
            </div>

            <!-- Action -->
            <div class="modal-actions">
                <button type="button"
                        class="btn-back"
                        onclick="closeEditModal()">
                    Batal
                </button>
                <button type="submit"
                        class="btn-submit">
                    Update
                </button>
            </div>

        </form>
    </div>
</div>
