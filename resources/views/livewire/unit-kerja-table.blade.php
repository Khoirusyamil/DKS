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
                    <span class="font-medium text-gray-700">Unit Kerja</span>
                </li>
            </ol>
        </nav>

        <!-- Search -->
        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
            <input type="text"
                wire:model.debounce.300ms="search"
                placeholder="🔍 Cari ID / Kode / Nama Unit Kerja..."
                class="w-full max-w-md px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-400 focus:border-blue-400 focus:outline-none transition">
        </div>
    </div>

    <!-- Header -->
    <div class="flex items-center justify-between px-6 py-4 bg-gradient-to-r from-blue-500 to-purple-600 shadow-lg">
        <h2 class="text-lg font-bold text-white flex items-center">
            <i class="fas fa-project-diagram ml-2 mr-2"></i>
            Tabel Unit Kerja
        </h2>

        <button onclick="openModal()"
            class="px-4 py-2 bg-yellow-400 hover:bg-yellow-500 text-gray-800 font-semibold rounded-lg shadow flex items-center">
            <i class="fas fa-plus mr-2"></i>
            Tambah Unit Kerja
        </button>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm text-gray-700 border-collapse">
            <thead class="bg-gray-200 text-xs font-semibold uppercase">
                <tr>
                    <th class="px-4 py-3 text-center border-b w-16">No</th>
                    <th class="px-4 py-3 text-left border-b w-32">ID ORG</th>
                    <th class="px-4 py-3 text-left border-b w-32">KODE ORG</th>
                    <th class="px-4 py-3 text-left border-b">NAMA UNIT KERJA</th>
                    <th class="px-4 py-3 text-center border-b w-56">Action</th>
                </tr>
            </thead>

            <tbody class="bg-white divide-y">
                @forelse ($unit_kerja as $row)
                <tr class="hover:bg-blue-50 transition">
                    <td class="px-4 py-3 text-center font-medium">
                        {{ $loop->iteration + ($unit_kerja->currentPage() - 1) * $unit_kerja->perPage() }}
                    </td>

                    <td class="px-4 py-3 font-mono">{{ $row->id_org }}</td>
                    <td class="px-4 py-3 font-mono">{{ $row->kode_org }}</td>

                    <td class="px-4 py-3 font-medium text-gray-800">
                        {{ $row->nama }}
                    </td>

                    <td class="px-4 py-3 text-center">
                        <div class="flex justify-center gap-2">

                            <!-- EDIT -->
                            <button
                                onclick="openEditModal(
                                    '{{ $row->id }}',
                                    '{{ $row->id_org }}',
                                    '{{ $row->kode_org }}',
                                    '{{ e($row->nama) }}'
                                )"
                                class="px-3 py-1.5 bg-yellow-400 hover:bg-yellow-500 text-gray-800 text-xs rounded shadow flex items-center">
                                <i class="fas fa-edit mr-1"></i> Edit
                            </button>

                            <!-- DELETE -->
                            <button
                                onclick="confirmDelete('{{ $row->id }}','{{ e($row->nama) }}')"
                                class="px-3 py-1.5 bg-red-500 hover:bg-red-600 text-white text-xs rounded shadow flex items-center">
                                <i class="fas fa-trash mr-1"></i> Hapus
                            </button>

                            <form id="delete-form-{{ $row->id }}"
                                  action="{{ route('admin.unit_kerja.destroy', $row->id) }}"
                                  method="POST" class="hidden">
                                @csrf
                                @method('DELETE')
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="py-12 text-center text-gray-400">
                        <i class="fas fa-inbox text-5xl mb-3"></i>
                        <p>Belum ada data unit kerja</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="px-6 py-4 bg-gray-50 border-t">
        {{ $unit_kerja->links('livewire::pagination-links') }}
    </div>

    <!-- Modal Create -->
    @include('admin.unit_kerja.create')

    <!-- Modal Edit -->
    @include('admin.unit_kerja.edit')

    <!-- SCRIPT -->
    <script>
        function openModal() {
            const modal = document.getElementById('modalUnitKerja');
            const box = modal.querySelector('.modal-box');
            modal.style.display = 'flex';
            setTimeout(() => box.style.transform = 'scale(1)', 10);
        }

        function closeModal() {
            const modal = document.getElementById('modalUnitKerja');
            const box = modal.querySelector('.modal-box');
            box.style.transform = 'scale(0.95)';
            setTimeout(() => modal.style.display = 'none', 200);
        }

        function openEditModal(id, id_org, kode_org, nama) {
            const modal = document.getElementById('modalEditUnitKerja');
            const box   = modal.querySelector('.modal-box');

            document.getElementById('edit_id').value       = id;
            document.getElementById('edit_id_org').value   = id_org;
            document.getElementById('edit_kode_org').value = kode_org;
            document.getElementById('edit_nama').value     = nama;

            document.getElementById('formEdit').action = `/admin/unit_kerja/update/${id}`;

            modal.style.display = 'flex';
            setTimeout(() => box.style.transform = 'scale(1)', 10);
        }

        function closeEditModal() {
            const modal = document.getElementById('modalEditUnitKerja');
            const box = modal.querySelector('.modal-box');
            box.style.transform = 'scale(0.95)';
            setTimeout(() => modal.style.display = 'none', 200);
        }

        // === Klik di luar kotak modal untuk menutup ===
        function attachOverlayHandlers() {
            const modalCreate = document.getElementById('modalUnitKerja');
            if (modalCreate && !modalCreate._overlayAttached) {
                modalCreate.addEventListener('click', function (e) {
                    if (e.target === modalCreate) closeModal();
                });
                modalCreate._overlayAttached = true;
            }

            const modalEdit = document.getElementById('modalEditUnitKerja');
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
