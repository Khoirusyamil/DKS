<div>
    <!-- Breadcrumb & Filter Section -->
    <div class="mb-6 px-5">
        <!-- Breadcrumb -->
        <nav class="flex text-sm text-gray-600 mb-4 mt-4" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-2">
                <li>
                    <a href="{{ route('user.dashboard') }}" class="text-blue-600 hover:underline flex items-center">
                        <i class="fas fa-home mr-1"></i> Dashboard
                    </a>
                </li>
                <li class="flex items-center">
                    <i class="fas fa-angle-right mx-2 text-gray-400"></i>
                    <span class="font-medium text-gray-700">Cari Data</span>
                </li>
            </ol>
        </nav>

        <!-- Filter Section -->
        <div class="flex items-center gap-3 bg-gray-50 p-4 rounded-lg border border-gray-200">
            <!-- Text Search -->
            <div class="flex-1">
                <input type="text" wire:model.live="search"
                    placeholder="🔍 Cari Data..."
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-400 focus:border-blue-400 focus:outline-none transition">
            </div>
            <!-- Dari bulan -->
            <div class="flex-1 max-w-[180px]">
                <input type="text" id="monthFrom"
                    wire:model.live="monthFrom"
                    placeholder="Dari Bulan"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-400 focus:border-blue-400 focus:outline-none transition">
            </div>

            <!-- Sampai bulan -->
            <div class="flex-1 max-w-[180px]">
                <input type="text" id="monthTo"
                    wire:model.live="monthTo"
                    placeholder="Sampai Bulan"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-400 focus:border-blue-400 focus:outline-none transition">
            </div>

            <!-- Tombol Reset -->
            <button type="button"
                wire:click="resetFilter"
                onclick="resetFilters()"
                title="Reset Filter"
                class="p-2 bg-white hover:bg-gray-100 border border-gray-300 text-gray-700 rounded-lg transition duration-150 shadow-sm hover:shadow">
                
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                        d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15">
                    </path>
                </svg>
            </button>

        </div>
    </div>

    <!-- Table Header -->
    <div class="flex items-center justify-between px-6 py-4 bg-gradient-to-r from-blue-500 to-purple-600 shadow-lg">
        <h2 class="text-lg font-bold text-white flex items-center">
            <i class="fas fa-search mr-2"></i>
            Table Pencarian
            <span class="ml-3 px-3 py-1 bg-white/20 rounded-full text-sm">
                {{ $dokumentasi->total() }} data
            </span>
        </h2>
    </div>

    <!-- Table -->
    <!-- Table Container dengan Scroll Vertikal & Horizontal -->
    <div class="overflow-x-auto overflow-y-auto max-h-[70vh] rounded-lg border border-gray-200 shadow-sm">
        <table class="min-w-[1000px] w-full text-sm text-gray-700 border-collapse">
            <thead class="bg-gray-100 text-gray-800 uppercase text-xs font-semibold sticky top-0 z-10">
                <tr>
                    <th class="px-5 py-3 text-center border-b border-gray-300 whitespace-nowrap">No</th>
                    <th class="px-5 py-3 text-center border-b border-gray-300 whitespace-nowrap">Unit Kerja</th>
                    <th class="px-5 py-3 text-center border-b border-gray-300 whitespace-nowrap">Nama Kegiatan</th>
                    <th class="px-5 py-3 text-center border-b border-gray-300 whitespace-nowrap">Periode</th>
                    <th class="px-5 py-3 text-center border-b border-gray-300 whitespace-nowrap">Judul Dokumentasi</th>
                    <th class="px-5 py-3 text-center border-b border-gray-300 whitespace-nowrap">Tahun Terbit</th>
                    <th class="px-5 py-3 text-center border-b border-gray-300 whitespace-nowrap">Jenis Dokumen</th>
                    <th class="px-5 py-3 text-center border-b border-gray-300 whitespace-nowrap">Pengguna</th>
                    <th class="px-5 py-3 text-center border-b border-gray-300 whitespace-nowrap">Action</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse ($dokumentasi as $row)
                    <tr class="hover:bg-blue-50 transition duration-100">
                        <td class="px-4 py-3 text-center font-medium text-gray-700">
                            {{ $loop->iteration + ($dokumentasi->currentPage() - 1) * $dokumentasi->perPage() }}
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="inline-block px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs font-medium">
                                {{ $row->unitKerja->nama ?? '-' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center break-words max-w-[200px]">{{ $row->namaKegiatan->nama ?? '-' }}</td>
                        <td class="px-4 py-3 text-center whitespace-nowrap">
                            {{ \Carbon\Carbon::createFromDate($row->tahun, $row->bulan, 1)->translatedFormat('M Y') }}
                        </td>
                        <td class="px-4 py-3 text-center break-words max-w-[200px]">{{ $row->judul_kegiatan }}</td>
                        <td class="px-4 py-3 text-center">{{ $row->tahun_terbit }}</td>
                        <td class="px-4 py-3 text-center">
                            <span class="inline-block px-2 py-1 bg-purple-100 text-purple-800 rounded text-xs font-medium">
                                {{ $row->jenisDokumen->nama ?? '-' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex justify-center items-center">
                                <i class="fas fa-user-circle text-gray-400 mr-1"></i>
                                {{ $row->users->name ?? '-' }}
                            </div>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex justify-center gap-2">
                                <button
                                    class="detail-btn p-2 bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white rounded-lg text-xs font-medium shadow-md hover:shadow-lg transform hover:scale-105 transition-all duration-200"
                                    data-id="{{ $row->id }}"
                                    data-unit="{{ $row->unitKerja->nama ?? '-' }}"
                                    data-kegiatan="{{ $row->namaKegiatan->nama ?? '-' }}"
                                    data-periode="{{ \Carbon\Carbon::createFromDate($row->tahun, $row->bulan, 1)->translatedFormat('M Y') }}"
                                    data-judul="{{ $row->judul_kegiatan }}"
                                    data-tahun="{{ $row->tahun_terbit }}"
                                    data-jenis="{{ $row->jenisDokumen->nama ?? '-' }}"
                                    data-user="{{ $row->users->name ?? '-' }}"
                                    data-file="{{ $row->file ?? '' }}"
                                    data-created="{{ $row->created_at ? $row->created_at->format('d M Y H:i') : '-' }}"
                                    data-updated="{{ $row->updated_at ? $row->updated_at->format('d M Y H:i') : '-' }}"
                                    title="Lihat Detail">
                                    <i class="fas fa-info-circle"></i> Detail
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="px-6 py-8 text-center text-gray-400">
                            <i class="fas fa-inbox text-5xl mb-3"></i>
                            <p class="text-sm font-medium">Belum ada data dokumentasi</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <input type="hidden" id="viewRouteTemplate" value="{{ route('admin.dokumentasi.view', ':id') }}">
        <input type="hidden" id="downloadRouteTemplate" value="{{ route('admin.dokumentasi.download', ':id') }}">
    </div>

    <!-- Pagination -->
    <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
        {{ $dokumentasi->links('livewire::pagination-links') }}
    </div>

    <!-- Modals -->
    @include('user.pencarian.view')
    @include('user.pencarian.detail')

    <!-- Custom Scrollbar Style -->
    <style>
        .custom-scrollbar::-webkit-scrollbar {
            width: 8px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 10px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #555;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes slideUp {
            from { 
                opacity: 0;
                transform: translateY(20px);
            }
            to { 
                opacity: 1;
                transform: translateY(0);
            }
        }
        .animate-fadeIn {
            animation: fadeIn 0.3s ease-out;
        }
        .animate-slideUp {
            animation: slideUp 0.3s ease-out;
        }
    </style>

    <!-- Scripts -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // ✅ Inisialisasi Flatpickr dengan pengecekan elemen
        const initFlatpickr = (selector) => {
            const el = document.querySelector(selector);
            if (!el) return;
            flatpickr(el, {
                dateFormat: "Y-m",
                plugins: [new monthSelectPlugin({ shorthand: true, dateFormat: "Y-m", theme: "light" })]
            });
        };

        initFlatpickr("#monthFrom");
        initFlatpickr("#monthTo");
        initFlatpickr("#edit_periode");

        window.resetFilters = function () {
            document.querySelectorAll("input[type='text']").forEach(i => i.value = "");
            document.querySelectorAll("select").forEach(s => s.selectedIndex = 0);

            if (flatpickrInstances["#monthFrom"]) flatpickrInstances["#monthFrom"].clear();
            if (flatpickrInstances["#monthTo"]) flatpickrInstances["#monthTo"].clear();
            if (flatpickrInstances["#edit_periode"]) flatpickrInstances["#edit_periode"].clear();

            if (window.Livewire) {
                Livewire.emit('resetFilters');
            }
        };
        
        // ✅ Integrasi dengan Livewire
        document.addEventListener('livewire:load', function() {
            attachOverlayHandlers();
            if (window.Livewire && Livewire.hook) {
                Livewire.hook('message.processed', (message, component) => {
                    attachOverlayHandlers();
                    initFlatpickr("#monthFrom");
                    initFlatpickr("#monthTo");
                    initFlatpickr("#edit_periode");
                    bindViewButtons();
                    bindDetailButtons();
                });
            }
        });

        // ✅ View modal functions
        const bindViewButtons = () => {
            document.querySelectorAll(".view-btn").forEach(btn => {
                btn.onclick = () => {
                    openViewModal(btn.dataset.id, btn.dataset.name, btn.dataset.ext);
                };
            });
        };

        function openViewModal(id, fileName, extension) {
            const fileNameEl = document.getElementById('fileName');
            if (fileNameEl) fileNameEl.textContent = fileName;

            const fileUrl = `/admin/dokumentasi/${id}/view`;
            const viewer = document.getElementById('fileViewer');
            const docxContainer = document.getElementById('docxContainer');
            const modal = document.getElementById('modalViewDokumentasi');

            if (!viewer || !docxContainer || !modal) return;

            viewer.innerHTML = "";
            docxContainer.innerHTML = "";
            docxContainer.style.display = "none";

            if (extension === "pdf") {
                const iframe = document.createElement('iframe');
                iframe.src = fileUrl;
                iframe.width = "100%";
                iframe.height = "600px";
                iframe.style.border = "none";
                viewer.appendChild(iframe);
            } else if (extension === "doc" || extension === "docx") {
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
            modal.classList.add('flex');
        }

        window.closeViewModal = function() {
            const modal = document.getElementById('modalViewDokumentasi');
            const frame = document.querySelector('#fileViewer iframe');
            if (frame) frame.src = "";
            if (modal) modal.classList.add('hidden');
        };

        // ✅ Detail modal functions
        const bindDetailButtons = () => {
            document.querySelectorAll(".detail-btn").forEach(btn => {
                btn.onclick = () => {
                    openDetailModal(btn.dataset);
                };
            });
        };

        function openDetailModal(data) {
            document.getElementById('detail_unit').textContent = data.unit || '-';
            document.getElementById('detail_kegiatan').textContent = data.kegiatan || '-';
            document.getElementById('detail_periode').textContent = data.periode || '-';
            document.getElementById('detail_judul').textContent = data.judul || '-';
            document.getElementById('detail_tahun').textContent = data.tahun || '-';
            document.getElementById('detail_jenis').textContent = data.jenis || '-';
            document.getElementById('detail_user').textContent = data.user || '-';
            document.getElementById('detail_file').textContent = data.file || 'Tidak ada file';
            document.getElementById('detail_created').textContent = data.created || '-';
            document.getElementById('detail_updated').textContent = data.updated || '-';

            const downloadLink = document.getElementById('detail_download_link');
            const viewLink = document.getElementById('detail_view_link');

            if (data.file && data.id) {
                // Download
                const dlTemplate = document.getElementById('downloadRouteTemplate').value;
                downloadLink.href = dlTemplate.replace(':id', data.id);
                downloadLink.classList.remove('hidden');

                // View
                const viewTemplate = document.getElementById('viewRouteTemplate').value;
                viewLink.href = viewTemplate.replace(':id', data.id);
                viewLink.classList.remove('hidden');

            } else {
                downloadLink.classList.add('hidden');
                viewLink.classList.add('hidden');
            }

            const modal = document.getElementById('modalDetailDokumentasi');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }


        window.closeDetailModal = function() {
            const modal = document.getElementById('modalDetailDokumentasi');
            modal.classList.remove('flex');
            modal.classList.add('hidden');
        };

        // Close modal saat klik di luar
        document.getElementById('modalDetailDokumentasi')?.addEventListener('click', function(e) {
            if (e.target === this) {
                closeDetailModal();
            }
        });

        // ✅ Bind tombol saat awal
        bindViewButtons();
        bindDetailButtons();
    });
    </script>

</div>