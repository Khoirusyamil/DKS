{{-- Modal Edit Pengguna --}}
<div id="modalEdit" class="modal-overlay" onclick="closeEditModal()">
    <div class="modal-box" onclick="event.stopPropagation()">

        <!-- Header -->
        <div class="modal-header">
            <h3>✏️ Edit Pengguna</h3>
            <button type="button" onclick="closeEditModal()">&times;</button>
        </div>

        <!-- Form -->
        <form id="formEdit" method="POST" class="modal-form">
            @csrf
            @method('PUT')

            <input type="hidden" name="id" id="edit_id">

            <div class="form-group">
                <label><i class="fas fa-user w-5"></i>Nama Lengkap</label>
                <input type="text" name="name" id="edit_name" required>
            </div>

            <div class="form-group">
                <label><i class="fas fa-envelope w-5"></i>Email</label>
                <input type="email" name="email" id="edit_email" required>
            </div>

            <div class="form-group">
                <label><i class="fas fa-lock w-5"></i>Password (Opsional)</label>
                <input type="password"
                       name="password"
                       placeholder="Kosongkan jika tidak ingin mengubah password">
            </div>

            <div class="form-group">
                <label><i class="fas fa-user-cog w-5"></i>Role</label>
                <select name="role" id="edit_role" required>
                    <option value="">-- Pilih Role --</option>
                    <option value="admin">Admin</option>
                    <option value="user">User</option>
                </select>
            </div>

            <div class="form-group">
                <label><i class="fas fa-project-diagram w-5"></i>Unit Kerja</label>
                <select name="unit_kerja_id" id="edit_unit_kerja_id" required>
                    <option value="">-- Pilih Unit Kerja --</option>
                    @foreach($unitKerja as $unit)
                        <option value="{{ $unit->id }}">{{ $unit->nama }}</option>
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
