{{-- Modal Edit Jenis Dokumen --}}
<div id="modalEdit"
     class="modal-overlay"
     onclick="closeEditModal()">

    <div class="modal-box" onclick="event.stopPropagation()">

        <!-- Header -->
        <div class="modal-header">
            <h3>✏️ Edit Jenis Dokumen</h3>
            <button type="button" onclick="closeEditModal()">&times;</button>
        </div>

        <!-- Form -->
        <form id="formEdit"
              method="POST"
              class="modal-form">
            @csrf
            @method('PUT')

            <input type="hidden" name="id" id="edit_id">

            <div class="form-group">
                <label>
                    <i class="fas fa-file-alt"></i> Jenis Dokumen
                </label>
                <input type="text"
                       name="nama"
                       id="edit_nama"
                       class="form-control"
                       required>
            </div>

            <!-- Action Buttons -->
            <div class="modal-actions">
                <button type="button"
                        class="btn-back"
                        onclick="closeEditModal()">
                    Back
                </button>
                <button type="submit"
                        class="btn-submit">
                    Update
                </button>
            </div>
        </form>
    </div>
</div>
