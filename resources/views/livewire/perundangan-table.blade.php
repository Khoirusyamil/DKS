
<div>
    <div class="flex items-center justify-between mb-1 mt-5 px-5">
    <!-- Breadcrumb -->
    <nav class="flex text-sm text-gray-600 mb-3" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-2 ">
            <li>
                <a href="{{ route('admin.dashboard') }}" class="text-blue-600 hover:underline flex items-center">
                    <i class="fas fa-home mr-1"></i> Dashboard
                </a>
            </li>
            <li class="flex items-center">
                <i class="fas fa-angle-right mx-2"></i>
                <span class="font-medium text-gray-700">Buku Perundangan</span>
            </li>
        </ol>
    </nav>
    <!-- Search -->
    <!-- Filter Section -->
    <div class="mb-4 flex items-center space-x-2">
        <!-- Dari bulan -->
        <input type="text" id="monthFrom"
            wire:model.live="monthFrom"
            placeholder="Dari Bulan"
            class="px-3 py-2 border rounded-lg text-sm focus:ring-2 focus:ring-blue-400 focus:outline-none w-36">

        <!-- Sampai bulan -->
        <input type="text" id="monthTo"
            wire:model.live="monthTo"
            placeholder="Sampai Bulan"
            class="px-3 py-2 border rounded-lg text-sm focus:ring-2 focus:ring-blue-400 focus:outline-none w-36">

        <!-- Tombol Reset -->
        <button type="button"
                wire:click="resetFilter"
                class="p-2 bg-white-300 hover:bg-white-400 text-black-800 rounded-lg">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                    d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15">
                </path>
            </svg>
        </button>

        <!-- Text Search -->
        <input type="text" wire:model.live="search"
            placeholder="🔍 Cari..."
            class="w-50 px-3 py-2 border rounded-lg text-sm focus:ring-2 focus:ring-blue-400 focus:outline-none">
    </div>

    <script>
        // Flatpickr dengan plugin month select (YYYY-MM)
        flatpickr("#monthFrom", {
            dateFormat: "Y-m",
            plugins: [new monthSelectPlugin({ shorthand: true, dateFormat: "Y-m", theme: "light" })]
        });

        flatpickr("#monthTo", {
            dateFormat: "Y-m",
            plugins: [new monthSelectPlugin({ shorthand: true, dateFormat: "Y-m", theme: "light" })]
        });
    </script>
    
</div>

    <div class="flex items-center justify-between px-6 py-4 bg-gradient-to-r from-blue-500 to-purple-600">
        <h2 class="text-lg font-bold text-white">📘 Table Buku Perundangan</h2>
        <button onclick="openModal()"
           class="px-4 py-2 bg-yellow-400 hover:bg-yellow-500 text-gray-800 font-small rounded-lg shadow transition pl-3">
        ➕ Tambah Perundangan 
        </button>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
    <table class="min-w-full text-sm text-left text-gray-600 border border-gray-200 rounded-lg ">
        <thead class="bg-gray-300 text-black uppercase text-xs">
            <tr>
                <th class="px-4 py-3 text-center w-12">NO</th>
                <th class="px-4 py-3 w-55 text-center">Satuan Kerja</th>
                <th class="px-4 py-3 w-55 text-center">Nama Kegiatan</th>
                <th class="px-4 py-3 w-15 text-center">Tahun Kegiatan</th>
                <th class="px-4 py-3 w-55 text-center">Judul Buku Perundangan</th>
                <th class="px-4 py-3 w-55 text-center">Tahun Terbit</th>
                <th class="px-4 py-3 w-25 text-center">File</th>
                <th class="px-4 py-3 w-50 text-center">Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 bg-white">
            @forelse ($perundangan as $row)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3 text-center align-middle">
                        {{ $loop->iteration + ($perundangan->currentPage() - 1) * $perundangan->perPage() }}
                    </td>
                    <td class="px-4 py-3 font-medium text-gray-800 max-w-[150px] whitespace-normal break-words align-middle">
                        {{ $row->pjk_satuan_kerja }}
                    </td>
                    <td class="px-4 py-3 max-w-[180px] whitespace-normal break-words align-middle">
                        {{ $row->nama_kegiatan }}
                    </td>
                    <td class="px-4 py-3 text-center whitespace-nowrap align-middle">
                        {{ \Carbon\Carbon::createFromDate($row->tahun, $row->bulan, 1)->translatedFormat('M Y') }}
                    </td>
                    <td class="px-4 py-3 max-w-[220px] whitespace-normal break-words align-middle">
                        {{ $row->judul_kegiatan }}
                    </td>
                    <td class="px-4 py-3 text-center max-w-[220px] whitespace-normal break-words align-middle">
                        {{ $row->terbit }}
                    </td>
                    <td class="px-4 py-3 text-center align-middle">
                        @if($row->file)
                            <button
                                class="inline-flex items-center px-2 py-1 bg-blue-500 hover:bg-blue-600 text-white text-xs rounded-md shadow transition view-btn"
                                data-id="{{ $row->id }}"
                                data-name="{{ e($row->file) }}"
                                data-ext="{{ strtolower(pathinfo($row->file, PATHINFO_EXTENSION)) }}"
                            >
                                <i class="fas fa-file-text"></i>
                            </button>

                            <a href="{{ route('admin.perundangan.download', $row->id) }}"
                                class="inline-flex items-center px-2 py-1 bg-green-500 hover:bg-green-600 text-white text-xs rounded-md shadow transition">
                                <i class="fas fa-file-download"></i>
                            </a>
                        @else
                            <span class="text-gray-400 text-xs italic">Tidak ada</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-center align-middle space-x-2">
                        <button onclick="openEditModal(
                            '{{ $row->id }}',
                            '{{ e($row->pjk_satuan_kerja) }}',
                            '{{ e($row->nama_kegiatan) }}',
                            '{{ e($row->judul_kegiatan) }}',
                            '{{ $row->tahun }}',
                            '{{ $row->bulan }}',
                            '{{ $row->terbit }}',
                            '{{ $row->file }}'
                        )"
                        class="inline-flex items-center px-3 py-1 bg-yellow-400 hover:bg-yellow-500 text-gray-800 text-xs font-medium rounded-md shadow transition">
                            <i class="fas fa-edit mr-1"></i> Edit
                        </button>

                        <button type="button"
                            onclick="confirmDelete('{{ $row->id }}', '{{ $row->judul_kegiatan }}')"
                            class="inline-flex items-center px-3 py-1 bg-red-500 hover:bg-red-600 text-white text-xs font-medium rounded-md shadow transition">
                            <i class="fas fa-trash mr-1"></i> Hapus
                        </button>

                        <!-- Hidden form untuk delete -->
                        <form id="delete-form-{{ $row->id }}" action="{{ route('admin.perundangan.destroy', $row->id) }}" method="POST" class="hidden">
                            @csrf
                            @method('DELETE')
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                        Belum ada data perundangan
                    </td>
                </tr>
            @endforelse
        </tbody>

    </table>
</div>


    <!-- Pagination -->
    <div class="px-6 py-4 border-t border-gray-200">
        {{ $perundangan->links('vendor.pagination.tailwind') }}
    </div>

    <!-- Modal dibungkus di dalam root div ini juga -->
    @include('admin.perundangan.create')
    @include('admin.perundangan.edit')
    @include('admin.perundangan.view')

    <!-- Script juga masuk di dalam root div -->
    <script>
        function openModal() {
            document.getElementById('modalPerundangan').classList.remove('hidden');
            document.getElementById('modalPerundangan').classList.add('flex');
        }

        function closeModal() {
            document.getElementById('modalPerundangan').classList.add('hidden');
            document.getElementById('modalPerundangan').classList.remove('flex');
        }

        
        function openEditModal(id, pjk, nama, judul, tahun, bulan, terbit, file) {
        document.getElementById('edit_id').value = id;
        document.getElementById('edit_pjk').value = pjk;
        document.getElementById('edit_nama').value = nama;
        document.getElementById('edit_judul').value = judul;
        document.getElementById('edit_terbit').value = terbit;

        // Gabungkan tahun & bulan ke format YYYY-MM
        if (tahun && bulan) {
            bulan = bulan.toString().padStart(2, '0');
            document.getElementById('edit_tanggal').value = `${tahun}-${bulan}`;
        } else {
            document.getElementById('edit_tanggal').value = "";
        }

        // Set action form
        let form = document.getElementById('formEdit');
        form.action = "/admin/perundangan/update/" + id;

        // Tampilkan file lama (jika ada)
        let fileInfo = document.getElementById('edit_file_old');
        if (file) {
            fileInfo.innerHTML = `File saat ini: <a href="/admin/perundangan/download/${id}" target="_blank" class="text-blue-600 underline">${file}</a>`;
            fileInfo.classList.remove('hidden');
        } else {
            fileInfo.classList.add('hidden');
        }

        // Tampilkan modal
        document.getElementById('modalEdit').classList.remove('hidden');
    }

    function closeEditModal() {
        document.getElementById('modalEdit').classList.add('hidden');
    }

    function bindViewButtons() {
        document.querySelectorAll(".view-btn").forEach(btn => {
            btn.onclick = () => {
                openViewModal(btn.dataset.id, btn.dataset.name, btn.dataset.ext);
            };
        });
    }

    document.addEventListener("DOMContentLoaded", bindViewButtons);

    // untuk Livewire agar binding terpasang lagi setelah re-render
    document.addEventListener('livewire:load', () => {
        bindViewButtons();
        if (window.Livewire) {
            Livewire.hook('message.processed', bindViewButtons);
        }
    });


    function openViewModal(id, fileName, extension) {
        document.getElementById('fileName').textContent = fileName;

        const fileUrl = `/admin/perundangan/${id}/view`;
        const viewer = document.getElementById('fileViewer');
        const docxContainer = document.getElementById('docxContainer');
        const modal = document.getElementById('modalViewPerundangan');

        // Reset kontainer
        viewer.innerHTML = "";
        docxContainer.innerHTML = "";
        docxContainer.style.display = "none";

        if (extension === "pdf") {
            const iframe = document.createElement('iframe');
            iframe.id = "filePreviewFrame"; // supaya konsisten dengan closeViewModal
            iframe.src = fileUrl;
            iframe.width = "100%";
            iframe.height = "600px";
            iframe.style.border = "none";
            viewer.appendChild(iframe);
        } 
        else if (extension === "doc" || extension === "docx") {
            fetch(fileUrl)
                .then(res => res.blob())
                .then(blob => {
                    docxContainer.style.display = "block";
                    window.docx.renderAsync(blob, docxContainer, null, {
                        className: "docx",
                        inWrapper: true,
                    });
                })
                .catch(err => {
                    docxContainer.innerHTML = "<p class='text-red-500'>Gagal memuat dokumen Word.</p>";
                    console.error(err);
                });
        }

        modal.classList.remove('hidden');
        modal.classList.add('flex'); // tambahkan supaya tampil
    }

    function closeViewModal() {
        const modal = document.getElementById('modalViewPerundangan');
        const frame = document.getElementById('filePreviewFrame');

        if (frame) {
            frame.src = ""; // reset iframe biar tidak nge-load terus
        }

        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
    </script>
</div>
