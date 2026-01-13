<div>
    <!-- Breadcrumb & Search Section -->
    <div class="mb-6 px-5">
        <!-- Breadcrumb -->
        <nav class="flex text-sm text-gray-600 mb-4 mt-4" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-2">
                <li>
                    <a href="{{ route('admin.dashboard') }}" class="text-blue-600 hover:underline flex items-center">
                        <i class="fas fa-home mr-1"></i> Dashboard
                    </a>
                </li>
                <li class="flex items-center">
                    <i class="fas fa-angle-right mx-2 text-gray-400"></i>
                    <span class="font-medium text-gray-700">Pengguna</span>
                </li>
            </ol>
        </nav>

        <!-- Search Section -->
        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
            <input type="text" wire:model.live="search"
                placeholder="🔍 Cari pengguna..."
                class="w-full max-w-md px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-400 focus:border-blue-400 focus:outline-none transition">
        </div>
    </div>

    <!-- Table Header -->
    <div class="flex items-center justify-between px-6 py-4 bg-gradient-to-r from-blue-500 to-purple-600 shadow-lg">
        <h2 class="text-lg font-bold text-white flex items-center">
            <i class="fas fa-users w-5 mr-2"></i>
            Table Pengguna
        </h2>
        <button onclick="openModal()"
            class="px-4 py-2 bg-yellow-400 hover:bg-yellow-500 text-gray-800 font-semibold rounded-lg shadow-md hover:shadow-lg transition duration-150 flex items-center">
            <i class="fas fa-plus mr-2"></i>
            Tambah Pengguna
        </button>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm text-gray-700 border-collapse">
            <thead class="bg-gray-200 text-gray-800 uppercase text-xs font-semibold">
                <tr>
                    <th class="px-4 py-3 text-center border-b-2 border-gray-300 w-16">No</th>
                    <th class="px-4 py-3 text-left border-b-2 border-gray-300">Nama Lengkap</th>
                    <th class="px-4 py-3 text-left border-b-2 border-gray-300">Email</th>
                    <th class="px-4 py-3 text-center border-b-2 border-gray-300 w-32">Role</th>
                    <th class="px-4 py-3 text-left border-b-2 border-gray-300">Unit Kerja</th>
                    <th class="px-4 py-3 text-center border-b-2 border-gray-300 w-56">Action</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse ($users as $user)
                    <tr class="hover:bg-blue-50 transition duration-100">
                        <td class="px-4 py-4 text-center align-middle font-medium text-gray-700">
                            {{ $loop->iteration + ($users->currentPage() - 1) * $users->perPage() }}
                        </td>
                        <td class="px-4 py-4 align-middle">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center mr-3">
                                    <i class="fas fa-user"></i>
                                </div>
                                <span class="text-gray-800 font-medium">{{ $user->name }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-4 align-middle text-gray-700">
                            {{ $user->email }}
                        </td>
                        <td class="px-4 py-4 text-center align-middle capitalize text-gray-700">
                            {{ $user->role }}
                        </td>
                        <td class="px-4 py-4 align-middle text-gray-700">
                            {{ $user->unitKerja->nama ?? '-' }}
                        </td>
                        <td class="px-4 py-4 text-center align-middle">
                            <div class="flex items-center justify-center gap-2">
                                <button onclick="openEditModal(
                                    '{{ $user->id }}',
                                    '{{ e($user->name) }}',
                                    '{{ e($user->email) }}',
                                    '{{ e($user->role) }}',
                                    '{{ $user->unit_kerja_id }}'
                                )"
                                class="px-3 py-1.5 bg-yellow-400 hover:bg-yellow-500 text-gray-800 text-xs font-medium rounded-md shadow transition duration-150 flex items-center"
                                title="Edit Pengguna">
                                    <i class="fas fa-edit mr-1"></i> Edit
                                </button>

                                <button type="button"
                                    onclick="confirmDelete('{{ $user->id }}', '{{ $user->name }}')"
                                    class="px-3 py-1.5 bg-red-500 hover:bg-red-600 text-white text-xs font-medium rounded-md shadow transition duration-150 flex items-center"
                                    title="Hapus Pengguna">
                                    <i class="fas fa-trash mr-1"></i> Hapus
                                </button>

                                <!-- Hidden delete form -->
                                <form id="delete-form-{{ $user->id }}" action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="hidden">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center justify-center text-gray-400">
                                <i class="fas fa-inbox text-5xl mb-3"></i>
                                <p class="text-sm font-medium">Belum ada data pengguna</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
        {{ $users->links('livewire::pagination-links') }}
    </div>

    <!-- Modals -->
    @include('admin.users.create')
    @include('admin.users.edit')

    <!-- Script -->
    <script>
        /* ===============================
        MODAL CREATE
        ================================ */
        function openModal() {
            const modal = document.getElementById('modalUser');
            const box   = modal.querySelector('.modal-box');

            modal.style.display = 'flex';
            setTimeout(() => box.style.transform = 'scale(1)', 10);
        }

        function closeModal() {
            const modal = document.getElementById('modalUser');
            const box   = modal.querySelector('.modal-box');

            box.style.transform = 'scale(0.95)';
            setTimeout(() => modal.style.display = 'none', 200);
        }

        /* ===============================
        MODAL EDIT
        ================================ */
        function openEditModal(id, name, email, role, unit_kerja_id) {
            const modal = document.getElementById('modalEdit');
            const box   = modal.querySelector('.modal-box');

            document.getElementById('edit_id').value = id ?? '';
            document.getElementById('edit_name').value = name ?? '';
            document.getElementById('edit_email').value = email ?? '';
            document.getElementById('edit_role').value = role ?? '';
            document.getElementById('edit_unit_kerja_id').value = unit_kerja_id ?? '';

            const form = document.getElementById('formEdit');
            form.action = '/admin/users/update/' + id;

            modal.style.display = 'flex';
            setTimeout(() => box.style.transform = 'scale(1)', 10);
        }

        function closeEditModal() {
            const modal = document.getElementById('modalEdit');
            const box   = modal.querySelector('.modal-box');

            box.style.transform = 'scale(0.95)';
            setTimeout(() => modal.style.display = 'none', 200);
        }

        // === Klik di luar kotak modal untuk menutup ===
        function attachOverlayHandlers() {
            const modalUser = document.getElementById('modalUser');
            if (modalUser && !modalUser._overlayAttached) {
                modalUser.addEventListener('click', function (e) {
                    if (e.target === modalUser) closeModal();
                });
                modalUser._overlayAttached = true;
            }

            const modalEdit = document.getElementById('modalEdit');
            if (modalEdit && !modalEdit._overlayAttached) {
                modalEdit.addEventListener('click', function (e) {
                    if (e.target === modalEdit) closeEditModal();
                });
                modalEdit._overlayAttached = true;
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            attachOverlayHandlers();
        });

        document.addEventListener('livewire:load', function () {
            attachOverlayHandlers();

            if (window.Livewire && Livewire.hook) {
                Livewire.hook('message.processed', () => {
                    attachOverlayHandlers();
                });
            }
        });
    </script>
</div>
