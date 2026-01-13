<!-- Modal Preview -->
<div id="modalViewDokumentasi" 
     class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 transition-opacity duration-300">
    
    <div id="modalContent" 
         class="bg-white w-11/12 md:w-4/5 lg:w-3/4 h-[85vh] rounded-xl shadow-2xl flex flex-col relative transition-all duration-300 transform scale-95 cursor-default">

        <!-- Header (Draggable area) -->
        <div id="modalHeader" 
             class="cursor-move flex bg-gradient-to-r from-blue-500 to-purple-600 justify-between items-center px-4 py-3 rounded-t-xl select-none">
            <h3 class="font-semibold text-white text-lg truncate">
                📃 Preview File: <span id="fileName" class="font-normal"></span>
            </h3>
            <div class="flex items-center space-x-3">
                <!-- Tombol Maximize/Minimize -->
                <button onclick="toggleFullscreen()" 
                        class="text-white hover:text-gray-200 focus:outline-none">
                    <i id="fullscreenIcon" class="fas fa-expand"></i>
                </button>
                <!-- Tombol Close -->
                <button onclick="closeViewModal()" 
                        class="text-white hover:text-gray-200 focus:outline-none">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>

        <!-- Isi -->
        <div class="flex-1 flex justify-center items-center bg-gray-50 overflow-hidden rounded-b-xl">

            <!-- PDF viewer (JANGAN DIUBAH) -->
            <div id="fileViewer" class="w-full h-full flex justify-center items-center">
                <iframe id="filePreviewFrame"
                        src=""
                        class="w-full h-full border-0 rounded-b-xl shadow-inner block">
                </iframe>
            </div>

            <!-- DOCX viewer (DIUBAH DI SINI) -->
            <div id="docxContainer"
                class="hidden w-full h-full overflow-auto bg-gray-100 rounded-b-xl flex justify-center py-6">

                <!-- WRAPPER BARU -->
                <div id="docxContent"
                    class="bg-white shadow-lg p-8 w-full max-w-[900px] rounded">
                    <!-- isi DOCX masuk ke sini -->
                </div>

            </div>
        </div>

    </div>
</div>

<script>
// ===== DRAGGABLE MODAL =====
(function() {
    const modal = document.getElementById('modalContent');
    const header = document.getElementById('modalHeader');
    let isDragging = false, offsetX = 0, offsetY = 0;

    header.addEventListener('mousedown', (e) => {
        isDragging = true;
        const rect = modal.getBoundingClientRect();
        offsetX = e.clientX - rect.left;
        offsetY = e.clientY - rect.top;
        modal.style.transition = 'none';
        modal.style.position = 'absolute';
        modal.style.zIndex = '100';
    });

    document.addEventListener('mousemove', (e) => {
        if (!isDragging) return;
        const x = e.clientX - offsetX;
        const y = e.clientY - offsetY;
        modal.style.left = `${x}px`;
        modal.style.top = `${y}px`;
    });

    document.addEventListener('mouseup', () => {
        isDragging = false;
        modal.style.transition = 'transform 0.2s ease, opacity 0.2s ease';
    });
})();

// ===== FULLSCREEN TOGGLE =====
function toggleFullscreen() {
    const modal = document.getElementById('modalContent');
    const icon = document.getElementById('fullscreenIcon');

    if (modal.classList.contains('w-11/12')) {
        modal.classList.remove('w-11/12', 'md:w-4/5', 'lg:w-3/4', 'h-[85vh]', 'rounded-xl');
        modal.classList.add('w-full', 'h-full', 'rounded-none');
        icon.classList.remove('fa-expand');
        icon.classList.add('fa-compress');
        modal.style.top = '0';
        modal.style.left = '0';
        modal.style.transform = 'none';
        modal.style.position = 'fixed';
    } else {
        modal.classList.add('w-11/12', 'md:w-4/5', 'lg:w-3/4', 'h-[85vh]', 'rounded-xl');
        modal.classList.remove('w-full', 'h-full', 'rounded-none');
        icon.classList.add('fa-expand');
        icon.classList.remove('fa-compress');
        modal.style.top = '';
        modal.style.left = '';
        modal.style.position = 'relative';
        modal.style.margin = 'auto';
    }
}

// ===== OPEN & CLOSE =====
function closeViewModal() {
    const modalOverlay = document.getElementById('modalViewDokumentasi');
    const frame = document.getElementById('filePreviewFrame');
    if (frame) frame.src = ""; // reset file
    modalOverlay.classList.add('hidden');
    modalOverlay.classList.remove('flex');
}
</script>
