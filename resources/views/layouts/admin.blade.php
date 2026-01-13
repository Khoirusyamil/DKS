{{-- resources/views/layouts/admin.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @livewireStyles
    @stack('styles')
    <title>@yield('title', 'Dashboard Admin')</title>
    <link rel="icon" href="{{ asset('image/logoBPS3.png') }}" type="image/png">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Chart.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Flatpicker -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/style.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script> {{-- Bahasa Indonesia --}}
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/index.js"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- jQuery UI CSS -->
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">

    <!-- jQuery UI JS -->
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
    
    <link rel="stylesheet" href="{{ asset('css/docx-custom.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://unpkg.com/mammoth/mammoth.browser.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
    
        .sidebar-item:hover {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transform: translateX(4px);
            transition: all 0.3s ease;
        }
        
        .sidebar-item.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-right: 4px solid #fbbf24;
        }
        
        .content-card {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            background-size: 200% 200%;
            animation: gradientShift 6s ease infinite;
        }
        
        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        
        .dashboard-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
            transition: all 0.3s ease;
        }
        
        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(102, 126, 234, 0.4);
        }

        /* Fix scrolling issues */
        body, html {
            height: 100%;
            overflow: hidden;
        }
        
        .main-content {
            height: 100vh;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }
        
        .content-area {
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
            margin-top: 15px;
        }
        
        .sidebar {
            height: 100vh;
            overflow-y: auto;
            overflow-x: hidden;
        }
        
        /* Custom scrollbar */
        .content-area::-webkit-scrollbar,
        .sidebar::-webkit-scrollbar {
            width: 6px;
        }
        
        .content-area::-webkit-scrollbar-track,
        .sidebar::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        
        .content-area::-webkit-scrollbar-thumb,
        .sidebar::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 3px;
        }
        
        .content-area::-webkit-scrollbar-thumb:hover,
        .sidebar::-webkit-scrollbar-thumb:hover {
            background: #555;
        }
        #docxContent * {
            max-width: 100% !important;
            box-sizing: border-box;
        }

        #docxContent table {
            width: 100% !important;
        }

        #docxContent img {
            max-width: 100%;
            height: auto;
        }
    </style>
</head>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
    function confirmDelete(id, judul) {
        Swal.fire({
            title: 'Yakin ingin menghapus?',
            html: `Anda akan menghapus <b style="color:red">"${judul}"</b>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            backdrop: `rgba(0,0,0,0.6)`
        }).then((result) => {
            if (result.isConfirmed) {
                const form = document.getElementById('delete-form-' + id);
                if (form) {
                    form.submit();
                } else {
                    console.error(`Form dengan ID 'delete-form-${id}' tidak ditemukan. Tidak bisa menghapus.`);
                    // Opsional: Tampilkan pesan error ke user
                    Swal.fire('Error', 'Form tidak ditemukan. Coba refresh halaman.', 'error');
                }
            }
        });
    }
    </script>
<body class="bg-gray-50">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <aside class="sidebar w-64 bg-gradient-to-b from-gray-800 to-gray-900 text-white shadow-xl flex-shrink-0">
            <!-- Logo Section -->
            <div class="p-6 border-b border-gray-700">
                <div class="flex items-center space-x-3">
                    <!-- Kotak dengan rounded -->
                    <div class="w-10 h-10 rounded-lg overflow-hidden flex items-center justify-center bg-white shadow">
                        <img src="{{ asset('image/logoBPS.png') }}" 
                            alt="Logo" 
                            class="w-full h-full object-contain">
                    </div>
                    <div>
                        <h1 class="text-xl font-bold">Admin Dashboard</h1>
                        <p class="text-gray-400 text-sm">Kelola Dokumentasi</p>
                    </div>
                </div>
            </div>

            <!-- Navigation Menu -->
            <nav class="mt-6 px-4 pb-24">
                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('admin.dashboard') }}" 
                           class="sidebar-item flex items-center space-x-3 p-3 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <i class="fas fa-home w-5"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    
                    <li>
                        <a href="{{ route('admin.unit_kerja') }}" 
                           class="sidebar-item flex items-center space-x-3 p-3 rounded-lg {{ request()->routeIs('admin.unit_kerja*') ? 'active' : '' }}">
                            <i class="fas fa-project-diagram w-5"></i>
                            <span>Unit Kerja</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.nama_kegiatan') }}" 
                           class="sidebar-item flex items-center space-x-3 p-3 rounded-lg {{ request()->routeIs('admin.nama_kegiatan*') ? 'active' : '' }}">
                            <i class="fas fa-tag w-5"></i>
                            <span>Nama Kegiatan</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.jenis_dokumen') }}" 
                           class="sidebar-item flex items-center space-x-3 p-3 rounded-lg {{ request()->routeIs('admin.jenis_dokumen*') ? 'active' : '' }}">
                            <i class="fas fa-file-alt w-5"></i>
                            <span>Jenis Dokumen</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.dokumentasi') }}" 
                           class="sidebar-item flex items-center space-x-3 p-3 rounded-lg {{ request()->routeIs('admin.dokumentasi*') ? 'active' : '' }}">
                            <i class="fas fa-folder-open w-5"></i>
                            <span>Data Dokumentasi</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.users') }}" 
                           class="sidebar-item flex items-center space-x-3 p-3 rounded-lg {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
                            <i class="fas fa-users w-5"></i>
                            <span>Daftar Pengguna</span>
                        </a>
                    </li>
                </ul>
            </nav>

            <!-- User Profile Section -->
            <div class="absolute bottom-0 left-0 w-64 p-4 border-t border-gray-700 bg-gradient-to-b from-gray-800 to-gray-900">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-r from-green-400 to-blue-500 rounded-full flex items-center justify-center">
                        <i class="fas fa-user text-white"></i>
                    </div>
                    <div>
                        <p class="font-medium">Administrator</p>
                        <p class="text-gray-400 text-sm">{{ Auth::user()->name }}</p>

                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content flex-1">
            <!-- Top Header -->
            <header class="bg-white shadow-sm border-b border-gray-200 px-6 py-4 flex-shrink-0">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">@yield('page-title', 'Dashboard')</h1>
                        <p class="text-gray-600">@yield('page-description', 'Selamat datang di panel administrasi')</p>
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        <!-- Notifications -->
                        <!-- <button class="relative p-2 text-gray-600 hover:text-gray-800 hover:bg-gray-100 rounded-lg transition-colors">
                            <i class="fas fa-bell"></i>
                            <span class="absolute -top-1 -right-1 w-3 h-3 bg-red-500 rounded-full"></span>
                        </button> -->
                        
                        <!-- Settings -->
                        <!-- <button class="p-2 text-gray-600 hover:text-gray-800 hover:bg-gray-100 rounded-lg transition-colors">
                            <i class="fas fa-cog"></i>
                        </button> -->
                        {{-- Activity Section --}}
                        @livewire('aktivitas-terbaru')
                        
                        <div>
                        <form action="{{ route('logout') }}" method="POST" class="w-full">
                            @csrf
                            <button type="submit" 
                                class="sidebar-item flex items-center space-x-3 px-4 py-2 rounded-lg 
                                    text-red-600 hover:text-white hover:bg-red-600 
                                    transition duration-200 w-full text-left">
                                <i class="fas fa-sign-out-alt w-5"></i>
                                <span>Logout</span>
                            </button>
                        </form>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <div class="content-area p-6">
                @yield('content')
            </div>
        </main>
    </div>

    {{-- Toast Notifications (Stack) --}}
    <div 
        x-data="{ toasts: [] }"
        x-init="
            @if(session('messages'))
                @foreach(session('messages') as $msg)
                    toasts.push({
                        id: Date.now() + Math.random(),
                        type: '{{ $msg['type'] }}',
                        text: '{{ $msg['text'] }}'
                    });
                @endforeach
            @endif
        "
        class="fixed top-5 right-5 space-y-3 z-50"
    >
        <template x-for="toast in toasts" :key="toast.id">
            <div 
                x-show="true"
                x-transition
                x-init="setTimeout(() => toasts = toasts.filter(t => t.id !== toast.id), 4000)"
                :class="toast.type === 'success' 
                    ? 'bg-green-500' 
                    : toast.type === 'error' 
                        ? 'bg-red-500' 
                        : 'bg-blue-500'"
                class="text-white px-5 py-3 rounded-xl shadow-lg flex items-center space-x-2"
            >
                <!-- Icon -->
                <template x-if="toast.type === 'success'">
                    <i class="fas fa-check-circle"></i>
                </template>
                <template x-if="toast.type === 'error'">
                    <i class="fas fa-times-circle"></i>
                </template>
                <template x-if="toast.type === 'info'">
                    <i class="fas fa-pen"></i>
                </template>

                <!-- Message -->
                <span x-text="toast.text"></span>
            </div>
        </template>
    </div>
    
    <x-loading-overlay />
    @livewireScripts
    @stack('scripts')

    <!-- Scripts -->
    <script>
        // Toggle mobile sidebar (if needed)
        function toggleSidebar() {
            // Add mobile sidebar toggle functionality
        }
        
        // Initialize tooltips or other interactive elements
        document.addEventListener('DOMContentLoaded', function() {
            // Add any initialization code here
        });
    </script>
    
    <!-- JSZip dulu -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"
            crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <!-- Baru docx-preview -->
    <script src="https://cdn.jsdelivr.net/npm/docx-preview@0.3.2/dist/docx-preview.min.js"
            crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('vendor/docx-preview/docx-preview.min.css') }}">

</body>
</html>