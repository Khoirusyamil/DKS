<!-- Modal Detail (Pop-up Interaktif) -->
    <div id="modalDetailDokumentasi" class="hidden fixed inset-0 z-50 items-center justify-center bg-black bg-opacity-50 backdrop-blur-sm animate-fadeIn">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-4xl mx-4 transform transition-all duration-300 animate-slideUp">
            <!-- Header Modal -->
            <div class="bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 px-6 py-5 rounded-t-2xl relative overflow-hidden">
                <div class="absolute top-0 right-0 w-40 h-40 bg-white opacity-10 rounded-full -mr-20 -mt-20"></div>
                <div class="absolute bottom-0 left-0 w-32 h-32 bg-white opacity-10 rounded-full -ml-16 -mb-16"></div>
                <div class="relative flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="bg-white bg-opacity-20 p-3 rounded-lg backdrop-blur-sm">
                            <i class="fas fa-file-alt text-white text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold text-white">Detail Dokumentasi</h3>
                            <p class="text-indigo-100 text-sm mt-1">Informasi lengkap dokumen</p>
                        </div>
                    </div>
                    <button onclick="closeDetailModal()" class="text-white hover:bg-white hover:bg-opacity-20 p-2 rounded-lg transition-all duration-200">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
            </div>

            <!-- Body Modal -->
            <div class="p-6 max-h-[70vh] overflow-y-auto custom-scrollbar">
                <!-- Grid Layout -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Card Info Items -->
                    <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl p-4 border border-blue-200 hover:shadow-lg transition-all duration-200 transform hover:scale-105">
                        <div class="flex items-start space-x-3">
                            <div class="bg-blue-500 p-2 rounded-lg">
                                <i class="fas fa-project-diagram text-white"></i>
                            </div>
                            <div class="flex-1">
                                <p class="text-xs text-blue-600 font-semibold uppercase tracking-wide">Unit Kerja</p>
                                <p id="detail_unit" class="text-gray-800 font-bold text-lg mt-1">-</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-xl p-4 border border-green-200 hover:shadow-lg transition-all duration-200 transform hover:scale-105">
                        <div class="flex items-start space-x-3">
                            <div class="bg-green-500 p-2 rounded-lg">
                                <i class="fas fa-tag text-white"></i>
                            </div>
                            <div class="flex-1">
                                <p class="text-xs text-green-600 font-semibold uppercase tracking-wide">Nama Kegiatan</p>
                                <p id="detail_kegiatan" class="text-gray-800 font-bold text-lg mt-1">-</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl p-4 border border-purple-200 hover:shadow-lg transition-all duration-200 transform hover:scale-105">
                        <div class="flex items-start space-x-3">
                            <div class="bg-purple-500 p-2 rounded-lg">
                                <i class="fas fa-hourglass-half text-white"></i>
                            </div>
                            <div class="flex-1">
                                <p class="text-xs text-purple-600 font-semibold uppercase tracking-wide">Periode</p>
                                <p id="detail_periode" class="text-gray-800 font-bold text-lg mt-1">-</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-pink-50 to-pink-100 rounded-xl p-4 border border-pink-200 hover:shadow-lg transition-all duration-200 transform hover:scale-105">
                        <div class="flex items-start space-x-3">
                            <div class="bg-pink-500 p-2 rounded-lg">
                                <i class="fas fa-calendar-alt text-white"></i>
                            </div>
                            <div class="flex-1">
                                <p class="text-xs text-pink-600 font-semibold uppercase tracking-wide">Tahun Terbit</p>
                                <p id="detail_tahun" class="text-gray-800 font-bold text-lg mt-1">-</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-indigo-50 to-indigo-100 rounded-xl p-4 border border-indigo-200 hover:shadow-lg transition-all duration-200 transform hover:scale-105">
                        <div class="flex items-start space-x-3">
                            <div class="bg-indigo-500 p-2 rounded-lg">
                                <i class="fas fa-file-alt text-white"></i>
                            </div>
                            <div class="flex-1">
                                <p class="text-xs text-indigo-600 font-semibold uppercase tracking-wide">Jenis Dokumen</p>
                                <p id="detail_jenis" class="text-gray-800 font-bold text-lg mt-1">-</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-orange-50 to-orange-100 rounded-xl p-4 border border-orange-200 hover:shadow-lg transition-all duration-200 transform hover:scale-105">
                        <div class="flex items-start space-x-3">
                            <div class="bg-orange-500 p-2 rounded-lg">
                                <i class="fas fa-user text-white"></i>
                            </div>
                            <div class="flex-1">
                                <p class="text-xs text-orange-600 font-semibold uppercase tracking-wide">Pengguna</p>
                                <p id="detail_user" class="text-gray-800 font-bold text-lg mt-1">-</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Judul Dokumentasi (Full Width) -->
                <div class="mt-6 bg-gradient-to-br from-yellow-50 to-amber-100 rounded-xl p-4 border border-yellow-200 hover:shadow-lg transition-all duration-200">
                    <div class="flex items-start space-x-3">
                        <div class="bg-yellow-500 p-2 rounded-lg">
                            <i class="fas fa-pen text-white"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-xs text-yellow-600 font-semibold uppercase tracking-wide">Judul Dokumentasi</p>
                            <p id="detail_judul" class="text-gray-800 font-bold text-base mt-1 leading-relaxed">-</p>
                        </div>
                    </div>
                </div>

                <!-- File Info -->
                <div class="mt-6 bg-gradient-to-br from-gray-50 to-gray-100 rounded-xl p-4 border border-gray-200">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="bg-gray-500 p-2 rounded-lg">
                                <i class="fas fa-folder text-white"></i>
                            </div>
                            <div>
                                <p class="text-xs text-gray-600 font-semibold uppercase tracking-wide">File Terlampir</p>
                                <p id="detail_file" class="text-gray-800 font-medium text-sm mt-1">-</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 flex-shrink-0">
                            <a id="detail_view_link"
                            target="_blank"
                            class="hidden px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded-lg shadow-md transition-all">
                            <i class="fas fa-eye mr-2"></i>view
                            </a>

                            <a id="detail_download_link"
                            class="hidden px-4 py-2 bg-gradient-to-r from-green-500 to-teal-500 text-white rounded-lg hover:from-green-600 hover:to-teal-600 transition-all duration-200 shadow-md hover:shadow-lg">
                            <i class="fas fa-download mr-2"></i>Download
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Timestamp Info -->
                <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="bg-gradient-to-br from-cyan-50 to-cyan-100 rounded-xl p-3 border border-cyan-200">
                        <p class="text-xs text-cyan-600 font-semibold uppercase tracking-wide mb-1">
                            <i class="far fa-clock mr-1"></i>Dibuat
                        </p>
                        <p id="detail_created" class="text-gray-700 font-medium text-sm">-</p>
                    </div>
                    <div class="bg-gradient-to-br from-teal-50 to-teal-100 rounded-xl p-3 border border-teal-200">
                        <p class="text-xs text-teal-600 font-semibold uppercase tracking-wide mb-1">
                            <i class="far fa-clock mr-1"></i>Diperbarui
                        </p>
                        <p id="detail_updated" class="text-gray-700 font-medium text-sm">-</p>
                    </div>
                </div>
            </div>

            <!-- Footer Modal -->
            <div class="bg-gray-50 px-6 py-4 rounded-b-2xl border-t border-gray-200 flex justify-end space-x-3">
                <button onclick="closeDetailModal()" class="px-6 py-2.5 bg-gray-500 hover:bg-gray-600 text-white rounded-lg font-medium transition-all duration-200 shadow-md hover:shadow-lg">
                    <i class="fas fa-times mr-2"></i>Tutup
                </button>
            </div>
        </div>
    </div>