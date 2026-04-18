<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') - Makan Yuk</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#1e3a8a',
                        }
                    },
                    fontFamily: {
                        poppins: ['Poppins', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body { font-family: 'Poppins', sans-serif; }
        .sidebar-link { transition: all 0.2s ease; }
        .sidebar-link:hover, .sidebar-link.active {
            background: rgba(255,255,255,0.15);
            padding-left: 1.5rem;
        }
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #2563eb; border-radius: 10px; }

        .toast-container { position: fixed; top: 20px; right: 20px; z-index: 9999; }
        .toast {
            padding: 1rem 1.5rem;
            border-radius: 12px;
            color: white;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 280px;
            margin-bottom: 10px;
            animation: slideIn 0.3s ease;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        .toast-success { background: linear-gradient(135deg, #10b981, #059669); }
        .toast-error { background: linear-gradient(135deg, #ef4444, #dc2626); }
        .toast-warning { background: linear-gradient(135deg, #f59e0b, #d97706); }
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
    </style>

    @stack('styles')
</head>

<body class="bg-gray-100" x-data="{ sidebarOpen: true }">

    <!-- Toast -->
    <div class="toast-container" id="toastContainer"></div>

    <div class="flex h-screen overflow-hidden">

        <!-- SIDEBAR -->
        <aside :class="sidebarOpen ? 'w-64' : 'w-20'"
               class="bg-gradient-to-b from-blue-800 via-blue-700 to-blue-900 text-white flex-shrink-0 transition-all duration-300 overflow-y-auto flex flex-col">

            <!-- Logo -->
            <div class="p-4 border-b border-white/10">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center flex-shrink-0">
                        <span class="text-xl">🍽️</span>
                    </div>
                    <div x-show="sidebarOpen" x-transition>
                        <h1 class="font-bold text-lg leading-tight">
                            <span class="text-yellow-400">Makan</span> Yuk
                        </h1>
                        <p class="text-blue-200 text-xs">Admin Panel</p>
                    </div>
                </div>
            </div>

            <!-- Admin Info -->
            <div x-show="sidebarOpen" class="p-4 border-b border-white/10">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-yellow-400 rounded-xl flex items-center justify-center font-bold text-blue-900">
                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                    </div>
                    <div x-show="sidebarOpen">
                        <p class="text-sm font-semibold truncate">{{ auth()->user()->name ?? 'Admin' }}</p>
                        <p class="text-blue-300 text-xs">Administrator</p>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="p-3 flex-1">
                <div class="space-y-1">

                    <p x-show="sidebarOpen" class="text-blue-300 text-xs font-semibold uppercase px-3 py-2">Main Menu</p>

                    <a href="{{ route('admin.dashboard') }}"
                       class="sidebar-link flex items-center gap-3 px-3 py-3 rounded-xl {{ request()->routeIs('admin.dashboard') ? 'active bg-white/15' : '' }}">
                        <i class="fas fa-tachometer-alt w-5 text-center text-blue-200"></i>
                        <span x-show="sidebarOpen" class="text-sm font-medium">Dashboard</span>
                    </a>

                    <a href="{{ route('admin.orders') }}"
                       class="sidebar-link flex items-center gap-3 px-3 py-3 rounded-xl {{ request()->routeIs('admin.orders*') ? 'active bg-white/15' : '' }}">
                        <i class="fas fa-receipt w-5 text-center text-blue-200"></i>
                        <span x-show="sidebarOpen" class="text-sm font-medium">Pesanan</span>
                        @php $pendingOrders = \App\Models\Order::where('status', 'pending')->count(); @endphp
                        @if($pendingOrders > 0)
                        <span x-show="sidebarOpen" class="ml-auto bg-red-500 text-white text-xs px-2 py-0.5 rounded-full">
                            {{ $pendingOrders }}
                        </span>
                        @endif
                    </a>

                    <p x-show="sidebarOpen" class="text-blue-300 text-xs font-semibold uppercase px-3 py-2 mt-4">Kelola Menu</p>

                    <a href="{{ route('admin.categories') }}"
                       class="sidebar-link flex items-center gap-3 px-3 py-3 rounded-xl {{ request()->routeIs('admin.categories*') ? 'active bg-white/15' : '' }}">
                        <i class="fas fa-list w-5 text-center text-blue-200"></i>
                        <span x-show="sidebarOpen" class="text-sm font-medium">Kategori</span>
                    </a>

                    <a href="{{ route('admin.menus') }}"
                       class="sidebar-link flex items-center gap-3 px-3 py-3 rounded-xl {{ request()->routeIs('admin.menus*') ? 'active bg-white/15' : '' }}">
                        <i class="fas fa-utensils w-5 text-center text-blue-200"></i>
                        <span x-show="sidebarOpen" class="text-sm font-medium">Menu Makanan</span>
                    </a>

                    <a href="{{ route('admin.tables') }}"
                       class="sidebar-link flex items-center gap-3 px-3 py-3 rounded-xl {{ request()->routeIs('admin.tables*') ? 'active bg-white/15' : '' }}">
                        <i class="fas fa-chair w-5 text-center text-blue-200"></i>
                        <span x-show="sidebarOpen" class="text-sm font-medium">Kelola Meja</span>
                    </a>

                    <p x-show="sidebarOpen" class="text-blue-300 text-xs font-semibold uppercase px-3 py-2 mt-4">Laporan</p>

                    <a href="{{ route('admin.users') }}"
                       class="sidebar-link flex items-center gap-3 px-3 py-3 rounded-xl {{ request()->routeIs('admin.users*') ? 'active bg-white/15' : '' }}">
                        <i class="fas fa-users w-5 text-center text-blue-200"></i>
                        <span x-show="sidebarOpen" class="text-sm font-medium">Data Pengguna</span>
                    </a>

                    <a href="{{ route('admin.reports') }}"
                       class="sidebar-link flex items-center gap-3 px-3 py-3 rounded-xl {{ request()->routeIs('admin.reports*') ? 'active bg-white/15' : '' }}">
                        <i class="fas fa-chart-bar w-5 text-center text-blue-200"></i>
                        <span x-show="sidebarOpen" class="text-sm font-medium">Laporan</span>
                    </a>

                    <a href="{{ route('admin.settings') }}"
                       class="sidebar-link flex items-center gap-3 px-3 py-3 rounded-xl {{ request()->routeIs('admin.settings*') ? 'active bg-white/15' : '' }}">
                        <i class="fas fa-gear w-5 text-center text-blue-200"></i>
                        <span x-show="sidebarOpen" class="text-sm font-medium">Pengaturan</span>
                    </a>
                </div>
            </nav>

            <!-- Logout -->
            <div class="p-3 border-t border-white/10">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="sidebar-link w-full flex items-center gap-3 px-3 py-3 rounded-xl hover:bg-red-500/20 transition-all text-left">
                        <i class="fas fa-right-from-bracket w-5 text-center text-red-300"></i>
                        <span x-show="sidebarOpen" class="text-sm font-medium text-red-300">Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <div class="flex-1 flex flex-col overflow-hidden">

            <!-- Top Bar Admin -->
            <header class="bg-white shadow-sm border-b border-gray-200 flex-shrink-0">
                <div class="flex items-center justify-between px-6 h-16">
                    <div class="flex items-center gap-4">
                        <!-- Toggle Sidebar -->
                        <button @click="sidebarOpen = !sidebarOpen"
                                class="p-2 hover:bg-gray-100 rounded-xl transition-colors">
                            <i class="fas fa-bars text-gray-600"></i>
                        </button>

                        <!-- Breadcrumb -->
                        <div class="hidden md:flex items-center gap-2 text-sm text-gray-500">
                            <span>Admin</span>
                            <i class="fas fa-chevron-right text-xs"></i>
                            <span class="text-blue-600 font-medium">@yield('page-title', 'Dashboard')</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <!-- Notification Bell -->
                        <button class="relative p-2 hover:bg-gray-100 rounded-xl transition-colors">
                            <i class="fas fa-bell text-gray-600"></i>
                            @if($pendingOrders > 0)
                            <span class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full"></span>
                            @endif
                        </button>

                        <!-- View Website -->
                        <a href="{{ route('home') }}" target="_blank"
                           class="flex items-center gap-2 px-4 py-2 bg-blue-50 text-blue-600 rounded-xl text-sm font-medium hover:bg-blue-100 transition-colors">
                            <i class="fas fa-external-link"></i>
                            <span class="hidden md:block">Lihat Website</span>
                        </a>

                        <!-- User Info -->
                        <div class="flex items-center gap-2 pl-3 border-l border-gray-200">
                            <div class="w-9 h-9 bg-blue-600 rounded-xl flex items-center justify-center text-white font-bold text-sm">
                                {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                            </div>
                            <div class="hidden md:block">
                                <p class="text-sm font-semibold text-gray-700">{{ auth()->user()->name ?? 'Admin' }}</p>
                                <p class="text-xs text-gray-400">Administrator</p>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 overflow-y-auto p-6">
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        function showToast(message, type = 'success') {
            const container = document.getElementById('toastContainer');
            const toast = document.createElement('div');
            const icons = { success: 'fa-check-circle', error: 'fa-times-circle', warning: 'fa-exclamation-triangle' };
            toast.className = `toast toast-${type}`;
            toast.innerHTML = `<i class="fas ${icons[type]}"></i><span>${message}</span>`;
            container.appendChild(toast);
            setTimeout(() => toast.remove(), 4000);
        }

        @if(session('success'))
            showToast("{{ session('success') }}", 'success');
        @endif
        @if(session('error'))
            showToast("{{ session('error') }}", 'error');
        @endif
    </script>

    @stack('scripts')
</body>
</html>