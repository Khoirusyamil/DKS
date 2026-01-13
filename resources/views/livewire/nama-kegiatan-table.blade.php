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
                    <span class="font-medium text-gray-700">Nama Kegiatan</span>
                </li>
            </ol>
        </nav>

        <!-- Search Section -->
        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
            <input type="text" wire:model.live="search"
                placeholder="🔍 Cari nama kegiatan..."
                class="w-full max-w-md px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-400 focus:border-blue-400 focus:outline-none transition">
        </div>
    </div>

    <!-- Table Header -->
    <div class="flex items-center justify-between px-6 py-4 bg-gradient-to-r from-blue-500 to-purple-600 shadow-lg">
        <h2 class="text-lg font-bold text-white flex items-center">
            <i class="fas fa-tag mr-2 ml-2"></i>
            Table Nama Kegiatan
        </h2>
        <button onclick="openModal()"
            class="px-4 py-2 bg-yellow-400 hover:bg-yellow-500 text-gray-800 font-semibold rounded-lg shadow-md hover:shadow-lg transition duration-150 flex items-center">
            <i class="fas fa-plus mr-2"></i>
            Tambah Nama Kegiatan
        </button>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm text-gray-700 border-collapse">
            <thead class="bg-gray-200 text-gray-800 uppercase text-xs font-semibold">
                <tr>
                    <th class="px-4 py-3 text-center border-b-2 border-gray-300 w-20">NO</th>
                    <th class="px-4 py-3 text-left border-b-2 border-gray-300">Nama Kegiatan</th>
                    <th class="px-4 py-3 text-center border-b-2 border-gray-300 w-56">Action</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse ($nama_kegiatan as $row)
                    <tr class="hover:bg-blue-50 transition duration-100">
                        <td class="px-4 py-4 text-center align-middle font-medium text-gray-700">
                            {{ $loop->iteration + ($nama_kegiatan->currentPage() - 1) * $nama_kegiatan->perPage() }}
                        </td>
                        <td class="px-4 py-4 align-middle">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center mr-3">
                                    <i class="fas fa-tag"></i>
                                </div>
                                <span class="text-gray-800 font-medium">{{ $row->nama }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-4 text-center align-middle">
                            <div class="flex items-center justify-center gap-2">
                                <button onclick="openEditModal(
                                    '{{ $row->id }}',
                                    '{{ e($row->nama) }}'
                                )"
                                class="px-3 py-1.5 bg-yellow-400 hover:bg-yellow-500 text-gray-800 text-xs font-medium rounded-md shadow transition duration-150 flex items-center"
                                title="Edit Nama Kegiatan">
                                    <i class="fas fa-edit mr-1"></i> Edit
                                </button>

                                <button type="button"
                                    onclick="confirmDelete('{{ $row->id }}', '{{ $row->nama }}')"
                                    class="px-3 py-1.5 bg-red-500 hover:bg-red-600 text-white text-xs font-medium rounded-md shadow transition duration-150 flex items-center"
                                    title="Hapus Nama Kegiatan">
                                    <i class="fas fa-trash mr-1"></i> Hapus
                                </button>

                                <!-- Hidden form untuk delete -->
                                <form id="delete-form-{{ $row->id }}" action="{{ route('admin.nama_kegiatan.destroy', $row->id) }}" method="POST" class="hidden">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center justify-center text-gray-400">
                                <i class="fas fa-inbox text-5xl mb-3"></i>
                                <p class="text-sm font-medium">Belum ada data nama kegiatan</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
        {{ $nama_kegiatan->links('livewire::pagination-links') }}
    </div>

    <!-- Modals -->
    @include('admin.nama_kegiatan.create')
    @include('admin.nama_kegiatan.edit')

    <!-- Script -->
    <script>
        // === Buka/Tutup Modal Create ===
        function openModal() {
            const modal = document.getElementById('modalNamaKegiatan');
            const box = modal.querySelector('.modal-box');
            modal.style.display = 'flex';
            setTimeout(() => box.style.transform = 'scale(1)', 10);
        }

        function closeModal() {
            const modal = document.getElementById('modalNamaKegiatan');
            const box = modal.querySelector('.modal-box');
            box.style.transform = 'scale(0.95)';
            setTimeout(() => modal.style.display = 'none', 200);
        }

        // === Buka/Tutup Modal Edit ===
        function openEditModal(id, nama) {
            const editId   = document.getElementById('edit_id');
            const editNama = document.getElementById('edit_nama');
            const form     = document.getElementById('formEdit');
            const modal    = document.getElementById('modalEdit');
            const box      = modal?.querySelector('.modal-box');

            if (!editId || !editNama || !form || !modal || !box) {
                return console.error('Edit modal elements not found', {
                    editId, editNama, form, modal, box
                });
            }

            // Isi data
            editId.value   = id ?? '';
            editNama.value = nama ?? '';

            // Set action form
            form.action = `/admin/nama_kegiatan/update/${id}`;

            // 🔥 Tampilkan modal (CSS internal)
            modal.style.display = 'flex';
            setTimeout(() => {
                box.style.transform = 'scale(1)';
            }, 10);
        }

        function closeEditModal() {
            const modal = document.getElementById('modalEdit');
            const box   = modal?.querySelector('.modal-box');

            if (!modal || !box) return;

            box.style.transform = 'scale(0.95)';
            setTimeout(() => {
                modal.style.display = 'none';
            }, 200);
        }

        // === Klik di luar kotak modal untuk menutup ===
        function attachOverlayHandlers() {
            const modalCreate = document.getElementById('modalNamaKegiatan');
            if (modalCreate && !modalCreate._overlayAttached) {
                modalCreate.addEventListener('click', function (e) {
                    if (e.target === modalCreate) closeModal();
                });
                modalCreate._overlayAttached = true;
            }

            const modalEdit = document.getElementById('modalEdit');
            if (modalEdit && !modalEdit._overlayAttached) {
                modalEdit.addEventListener('click', function (e) {
                    if (e.target === modalEdit) closeEditModal();
                });
                modalEdit._overlayAttached = true;
            }
        }

        // === Jalankan saat load dan setelah Livewire re-render ===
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