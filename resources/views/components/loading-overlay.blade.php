{{-- resources/views/components/loading-overlay.blade.php --}}
<div 
    x-data="{ 
        loading: false,
    }"
    x-init="
        window.addEventListener('show-loading', () => { loading = true })
        window.addEventListener('hide-loading', () => { loading = false })
    "
    x-cloak
    x-show="loading"
    x-transition.opacity.duration.300ms
    class="fixed inset-0 flex items-center justify-center bg-gray-900 bg-opacity-70 z-50"
>
    <!-- Animasi Spinner -->
    <div class="flex flex-col items-center space-y-3">
        <svg class="animate-spin h-12 w-12 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
        </svg>
        <span class="text-white text-sm font-medium">Memuat...</span>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", () => {
    // Saat submit form
    document.querySelectorAll("form").forEach(form => {
        form.addEventListener("submit", () => {
            window.dispatchEvent(new Event('show-loading'));
        });
    });

    // Saat klik link
    document.querySelectorAll("a[href]").forEach(link => {
        link.addEventListener("click", e => {
            const href = link.getAttribute("href");

            // ❌ Abaikan link tertentu agar loading tidak nyangkut
            if (
                link.target === "_blank" ||
                href.startsWith("#") ||
                href.startsWith("javascript:") ||
                href.includes("/download") // <=== Tambahkan ini
            ) return;

            window.dispatchEvent(new Event('show-loading'));
        });
    });

    // Jika pakai Livewire
    document.addEventListener("livewire:load", () => {
        Livewire.hook("message.sent", () => window.dispatchEvent(new Event('show-loading')));
        Livewire.hook("message.processed", () => window.dispatchEvent(new Event('hide-loading')));
    });

    // Auto-hide spinner setelah halaman selesai load
    window.addEventListener("load", () => {
        window.dispatchEvent(new Event('hide-loading'));
    });
});
</script>
