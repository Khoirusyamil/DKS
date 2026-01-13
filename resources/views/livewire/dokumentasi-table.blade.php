<div>
    <!-- Breadcrumb & Filter Section -->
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
                    <span class="font-medium text-gray-700">Dokumentasi</span>
                </li>
            </ol>
        </nav>

        <!-- Filter Section -->
        <div class="flex items-center gap-3 bg-gray-50 p-4 rounded-lg border border-gray-200">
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

            <!-- Text Search -->
            <div class="flex-1 max-w-[280px] ml-auto">
                <input type="text" wire:model.live="search"
                    placeholder="🔍 Cari dokumentasi..."
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-400 focus:border-blue-400 focus:outline-none transition">
            </div>
        </div>
    </div>

    <!-- Table Header -->
    <div class="flex items-center justify-between px-6 py-4 bg-gradient-to-r from-blue-500 to-purple-600 shadow-lg">
        <h2 class="text-lg font-bold text-white flex items-center">
            <i class="fas fa-folder-open mr-2"></i>
            Table Dokumentasi
        </h2>

        <div class="flex items-center gap-2">
            <!-- ================= IMPORT ================= -->
            <label
                class="cursor-pointer"
                wire:loading.attr="disabled"
                wire:target="excelFile"
            >
                <input
                    type="file"
                    wire:model="excelFile"
                    accept=".xlsx,.xls,.csv"
                    class="hidden"
                >

                <span
                    class="px-4 py-2 bg-green-400 hover:bg-green-500
                        text-gray-800 font-semibold rounded-lg shadow-md
                        hover:shadow-lg transition duration-150 flex items-center">
                    <i class="fas fa-file-import mr-2"></i>
                    Import
                </span>
            </label>

            <!-- LOADING IMPORT -->
            <span
                wire:loading
                wire:target="excelFile"
                class="text-sm text-white italic"
            >
                Mengimpor...
            </span>

            <!-- ================= EXPORT ================= -->
            <button
                wire:click="export"
                wire:loading.attr="disabled"
                wire:target="export,excelFile"
                class="px-4 py-2 bg-blue-400 hover:bg-blue-500
                    text-gray-800 font-semibold rounded-lg shadow-md
                    hover:shadow-lg transition duration-150 flex items-center">
                <i class="fas fa-file-export mr-2"></i>
                Export
            </button>

            <!-- ================= TAMBAH ================= -->
            <button
                type="button"
                onclick="openModal()"
                class="px-4 py-2 bg-yellow-400 hover:bg-yellow-500
                    text-gray-800 font-semibold rounded-lg shadow-md
                    hover:shadow-lg transition duration-150 flex items-center">
                <i class="fas fa-plus mr-2"></i>
                Tambah Dokumentasi
            </button>
        </div>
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
                    <th class="px-5 py-3 text-center border-b border-gray-300 whitespace-nowrap">File</th>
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
                            @if($row->file)
                                <div class="flex justify-center gap-2">
                                    <button
                                        class="p-2 bg-blue-500 hover:bg-blue-600 text-white rounded-md text-xs view-btn"
                                        data-id="{{ $row->id }}"
                                        data-name="{{ e($row->file) }}"
                                        data-ext="{{ strtolower(pathinfo($row->file, PATHINFO_EXTENSION)) }}"
                                        title="Lihat File">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <a href="{{ route('admin.dokumentasi.download', $row->id) }}"
                                    class="p-2 bg-green-500 hover:bg-green-600 text-white rounded-md text-xs"
                                    title="Download File">
                                    <i class="fas fa-download"></i>
                                    </a>
                                </div>
                            @else
                                <span class="text-gray-400 italic text-xs">Tidak ada</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="inline-block px-2 py-1 bg-purple-100 text-purple-800 rounded text-xs font-medium">
                                {{ $row->jenisDokumen->nama ?? '-' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex justify-center items-center">
                                <i class="fas fa-admin-circle text-gray-400 mr-1"></i>
                                {{ $row->users->name ?? '-' }}
                            </div>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex justify-center gap-2">
                                <button
                                    onclick="openEditModal(
                                        '{{ $row->id }}',
                                        '{{ $row->unit_kerja_id }}',
                                        '{{ $row->nama_kegiatan_id }}',
                                        `{{ e($row->judul_kegiatan) }}`,
                                        '{{ $row->tahun }}',
                                        '{{ $row->bulan }}',
                                        '{{ $row->tahun_terbit }}',
                                        '{{ $row->file }}',
                                        '{{ $row->jenis_dokumen_id }}',
                                        '{{ $row->user_id }}'
                                    )"
                                    class="px-3 py-1 bg-yellow-400 hover:bg-yellow-500 text-gray-800 rounded-md text-xs flex items-center"
                                    title="Edit Dokumentasi">
                                    <i class="fas fa-edit mr-1"></i> Edit
                                </button>

                                <button type="button"
                                    onclick="confirmDelete('{{ $row->id }}', '{{ $row->judul_kegiatan }}', '{{ route('admin.dokumentasi.destroy', $row->id) }}')"
                                    class="px-3 py-1 bg-red-500 hover:bg-red-600 text-white rounded-md text-xs flex items-center"
                                    title="Hapus Dokumentasi">
                                    <i class="fas fa-trash mr-1"></i> Hapus
                                </button>

                                <form id="delete-form-{{ $row->id }}"
                                    action="{{ route('admin.dokumentasi.destroy', $row->id) }}"
                                    method="POST"
                                    class="hidden">
                                    @csrf
                                    @method('DELETE')
                                </form>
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
    </div>



    <!-- Pagination -->
    <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
        {{ $dokumentasi->links('livewire::pagination-links') }}
    </div>

    <!-- Modals -->
    @include('admin.dokumentasi.create')
    @include('admin.dokumentasi.edit')
    @include('admin.dokumentasi.view')

    <!-- Scripts -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // ✅ Inisialisasi Flatpickr dengan pengecekan elemen
        const initFlatpickr = (selector) => {
            const el = document.querySelector(selector);
            if (!el) return; // hindari error jika elemen belum ada
            flatpickr(el, {
                dateFormat: "Y-m",
                plugins: [new monthSelectPlugin({ shorthand: true, dateFormat: "Y-m", theme: "light" })]
            });
        };

        initFlatpickr("#monthFrom");
        initFlatpickr("#monthTo");
        initFlatpickr("#edit_periode");

        window.resetFilters = function () {
            // input text
            document.querySelectorAll("input[type='text']").forEach(i => i.value = "");

            // select
            document.querySelectorAll("select").forEach(s => s.selectedIndex = 0);

            // flatpickr values
            if (flatpickrInstances["#monthFrom"]) flatpickrInstances["#monthFrom"].clear();
            if (flatpickrInstances["#monthTo"]) flatpickrInstances["#monthTo"].clear();
            if (flatpickrInstances["#edit_periode"]) flatpickrInstances["#edit_periode"].clear();

            // trigger Livewire reset (jika pakai wire:model)
            if (window.Livewire) {
                Livewire.emit('resetFilters');
            }
        };
        
        // ✅ Modal Create
        window.openModal = function () {
            const modal = document.getElementById('modalDokumentasi');
            const box = modal.querySelector('.modal-box');
            modal.style.display = 'flex';
            setTimeout(() => box.style.transform = 'scale(1)', 10);
        };

        window.closeModal = function () {
            const modal = document.getElementById('modalDokumentasi');
            const box = modal.querySelector('.modal-box');
            box.style.transform = 'scale(0.95)';
            setTimeout(() => modal.style.display = 'none', 200);
        };

        // ✅ Modal Edit
        window.openEditModal = function (
            id,
            unit_kerja_id,
            nama_kegiatan_id,
            judul_kegiatan,
            tahun,
            bulan,
            tahun_terbit,
            file,
            jenis_dokumen_id,
            user_id
        ) {
            const form = document.getElementById('formEdit');
            if (!form) return console.error("Form edit tidak ditemukan");

            form.action = `/admin/dokumentasi/update/${id}`;

            // Isi data form
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_unit_kerja_id').value = unit_kerja_id;
            document.getElementById('edit_nama_kegiatan_id').value = nama_kegiatan_id;
            document.getElementById('edit_judul_kegiatan').value = judul_kegiatan;
            document.getElementById('edit_periode').value = `${tahun}-${bulan}`;
            document.getElementById('edit_tahun_terbit').value = tahun_terbit;
            document.getElementById('edit_jenis_dokumen_id').value = jenis_dokumen_id;
            document.getElementById('edit_user_id').value = user_id;

            // File lama
            const fileOld = document.getElementById('edit_file_old');
            const fileInput = document.getElementById('editFileInput');
            const fileName  = document.getElementById('editFileName');

            if (fileOld) {
                if (file) {
                    fileOld.innerHTML = `
                        <i class="fas fa-file-alt mr-1"></i>
                        <span>File lama:</span>
                        <span class="font-medium">${file}</span>
                    `;
                    fileOld.classList.remove('hidden');
                } else {
                    fileOld.textContent = '';
                    fileOld.classList.add('hidden');
                }
            }
            // 🔥 TAMPILKAN MODAL (CSS INTERNAL)
            const modal = document.getElementById('modalEdit');
            const box = modal.querySelector('.modal-box');
            modal.style.display = 'flex';

            setTimeout(() => {
                box.style.transform = 'scale(1)';
            }, 10);

            // Re-init flatpickr
            if (typeof initFlatpickr === 'function') {
                initFlatpickr("#edit_periode");
            }
        };

        window.closeEditModal = function () {
            const modal = document.getElementById('modalEdit');
            if (!modal) return;

            const box = modal.querySelector('.modal-box');
            box.style.transform = 'scale(0.95)';

            setTimeout(() => {
                modal.style.display = 'none';
            }, 200);
        };

        // ✅ Overlay handler (klik di luar modal)
        const attachOverlayHandlers = () => {
            ['modalDokumentasi', 'modalEdit'].forEach(id => {
                const modal = document.getElementById(id);
                if (modal && !modal._overlayAttached) {
                    modal.addEventListener('click', function(e) {
                        if (e.target === modal) modal.classList.add('hidden');
                    });
                    modal._overlayAttached = true;
                }
            });
        };

        attachOverlayHandlers();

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
                });
            }
        });

        /* =========================
        VIEW MODAL (REVISI FIX)
        ========================= */

        const bindViewButtons = () => {
            document.querySelectorAll(".view-btn").forEach(btn => {
                btn.onclick = () => {
                    openViewModal(
                        btn.dataset.id,
                        btn.dataset.name,
                        btn.dataset.ext
                    );
                };
            });
        };

        function openViewModal(id, fileName, extension) {

            const modal = document.getElementById('modalViewDokumentasi');
            const fileNameEl = document.getElementById('fileName');

            const fileViewer = document.getElementById('fileViewer');
            const iframe = document.getElementById('filePreviewFrame');

            const docxContainer = document.getElementById('docxContainer');
            const docxContent = document.getElementById('docxContent');

            if (!modal || !fileViewer || !iframe || !docxContainer || !docxContent) {
                console.error('Elemen view modal tidak lengkap');
                return;
            }

            const fileUrl = `/admin/dokumentasi/${id}/view`;

            // reset
            iframe.src = '';
            docxContent.innerHTML = '';

            fileNameEl.textContent = fileName;

            // ===== PDF =====
            if (extension === 'pdf') {
                fileViewer.classList.remove('hidden');
                docxContainer.classList.add('hidden');
                iframe.src = fileUrl;
            }

            // ===== DOCX =====
            else if (extension === 'doc' || extension === 'docx') {
                fileViewer.classList.add('hidden');
                docxContainer.classList.remove('hidden');

                docxContent.innerHTML = `
                    <p class="text-center text-gray-400">
                        Memuat dokumen Word...
                    </p>
                `;

                fetch(fileUrl)
                    .then(res => res.arrayBuffer())
                    .then(buffer => mammoth.convertToHtml({ arrayBuffer: buffer }))
                    .then(result => {
                        docxContent.innerHTML = result.value;
                    })
                    .catch(err => {
                        console.error(err);
                        docxContent.innerHTML = `
                            <p class="text-red-500 text-center">
                                Gagal memuat dokumen Word
                            </p>
                        `;
                    });
            }

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        window.closeViewModal = function () {
            const modal = document.getElementById('modalViewDokumentasi');
            const iframe = document.getElementById('filePreviewFrame');
            const docxContent = document.getElementById('docxContent');

            if (iframe) iframe.src = '';
            if (docxContent) docxContent.innerHTML = '';

            modal.classList.add('hidden');
            modal.classList.remove('flex');
        };

        // bind awal
        bindViewButtons();
    });
</script>

</div>