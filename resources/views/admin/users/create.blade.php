<style>
/* ===== Modal Overlay ===== */
.modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.5);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 50;
    padding: 1rem;
    transition: opacity .3s ease;
}

/* ===== Modal Box ===== */
.modal-box {
    background: #ffffff;
    width: 100%;
    max-width: 720px;
    border-radius: 20px;
    box-shadow: 0 20px 40px rgba(0,0,0,.2);
    overflow: hidden;
    transform: scale(.95);
    transition: all .3s ease;
}

/* ===== Modal Header ===== */
.modal-header {
    padding: 1rem 1.5rem;
    background: linear-gradient(90deg, #3b82f6, #8b5cf6);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.modal-header h3 {
    color: #fff;
    font-size: 1.1rem;
    font-weight: 700;
}

.modal-header button {
    background: none;
    border: none;
    font-size: 1.8rem;
    color: #fff;
    cursor: pointer;
}

/* ===== Modal Form ===== */
.modal-form {
    padding: 1.5rem;
    max-height: 80vh;
    overflow-y: auto;
}

.form-group {
    margin-bottom: 1rem;
}

.form-group label {
    display: block;
    font-size: .85rem;
    font-weight: 600;
    color: #374151;
    margin-bottom: .3rem;
}

.form-group input,
.form-group select {
    width: 100%;
    padding: .55rem .75rem;
    border-radius: 10px;
    border: 1px solid #d1d5db;
    font-size: .9rem;
}

.form-group input:focus,
.form-group select:focus {
    outline: none;
    border-color: #6366f1;
    box-shadow: 0 0 0 2px rgba(99,102,241,.3);
}

/* ===== Buttons ===== */
.modal-actions {
    display: flex;
    justify-content: flex-end;
    gap: .75rem;
    margin-top: 1.5rem;
}

.btn-back {
    padding: .5rem 1rem;
    background: #e5e7eb;
    color: #374151;
    border-radius: 10px;
    border: none;
    cursor: pointer;
}

.btn-back:hover {
    background: #d1d5db;
}

.btn-submit {
    padding: .5rem 1.25rem;
    background: #4f46e5;
    color: #fff;
    border-radius: 10px;
    border: none;
    cursor: pointer;
}

.btn-submit:hover {
    background: #4338ca;
}
</style>

<!-- Modal Create Pengguna -->
<div id="modalUser" class="modal-overlay">
    <div class="modal-box">

        <!-- Header -->
        <div class="modal-header">
            <h3>Tambah Pengguna</h3>
            <button onclick="closeModal()">&times;</button>
        </div>

        <!-- Form -->
        <form action="{{ route('admin.users.store') }}" method="POST" class="modal-form">
            @csrf

            <div class="form-group">
                <label><i class="fas fa-user w-5"></i>Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required>
            </div>

            <div class="form-group">
                <label><i class="fas fa-envelope w-5"></i>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required>
            </div>

            <div class="form-group">
                <label><i class="fas fa-lock w-5"></i>Password</label>
                <input type="password" name="password" required>
            </div>

            <div class="form-group">
                <label><i class="fas fa-user-cog w-5"></i>Role</label>
                <select name="role" required>
                    <option value="">-- Pilih Role --</option>
                    <option value="admin">Admin</option>
                    <option value="user">User</option>
                </select>
            </div>

            <div class="form-group">
                <label><i class="fas fa-project-diagram w-5"></i>Unit Kerja</label>
                <select name="unit_kerja_id" required>
                    <option value="">-- Pilih Unit Kerja --</option>
                    @foreach($unitKerja as $unit)
                        <option value="{{ $unit->id }}">{{ $unit->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="modal-actions">
                <button type="button" class="btn-back" onclick="closeModal()">Back</button>
                <button type="submit" class="btn-submit">Submit</button>
            </div>
        </form>
    </div>
</div>

