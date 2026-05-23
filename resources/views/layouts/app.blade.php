<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Inventory') — StokPro</title>
    
    <!-- Tailwind CSS & FontAwesome -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: { 50:'#eff6ff',100:'#dbeafe',500:'#3b82f6',600:'#2563eb',700:'#1d4ed8',800:'#1e40af',900:'#1e3a8a' }
                    }
                }
            }
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    
    <!-- Alpine.js Core -->
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <style>
        [x-cloak] { display: none !important; }
        
        /* Utilitas Scrollbar */
        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
        
        /* Animasi */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in { animation: fadeIn 0.3s ease-out; }

        /* Komponen Kustom Reusable */
        .sidebar-link {
            display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem 1rem; 
            border-radius: 0.5rem; color: #cbd5e1; font-size: 0.875rem; font-weight: 500;
            transition: all 0.2s; whitespace: nowrap;
        }
        .sidebar-link:hover { background-color: rgba(255,255,255,0.1); color: #ffffff; }
        .sidebar-link.active { background-color: #2563eb; color: #ffffff; box-shadow: 0 10px 15px -3px rgba(37,99,235,0.3); }
        .sidebar-link i { width: 1.25rem; text-align: center; flex-shrink: 0; }
        
        .badge { display: inline-flex; align-items: center; justify-content: center; padding: 0.25rem 0.625rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600; }
        .badge-success { background-color: #d1fae5; color: #065f46; }
        .badge-danger { background-color: #fee2e2; color: #991b1b; }
        .badge-warning { background-color: #fef3c7; color: #92400e; }
        .badge-info { background-color: #dbeafe; color: #1e40af; }
        
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; padding: 0.625rem 1rem; border-radius: 0.5rem; font-size: 0.875rem; font-weight: 600; transition: all 0.2s; }
        .btn-primary { background-color: #2563eb; color: #ffffff; }
        .btn-primary:hover { background-color: #1d4ed8; }
        .btn-secondary { background-color: #f1f5f9; color: #334155; }
        .btn-secondary:hover { background-color: #e2e8f0; }
    </style>
</head>
<!-- Inisialisasi State Ganda: desktopOpen untuk layar besar, mobileOpen untuk layar kecil -->
<body class="bg-slate-50 font-sans antialiased text-slate-800" x-data="{ desktopOpen: true, mobileOpen: false }">

<div class="flex h-screen overflow-hidden relative">
    
    <!-- Sidebar Overlay (Hanya aktif di Mobile) -->
    <div x-show="mobileOpen" 
         x-transition:opacity
         class="fixed inset-0 bg-slate-900/60 z-40 md:hidden" 
         @click="mobileOpen = false" x-cloak>
    </div>

    <!-- Sidebar Komponen -->
    <!-- Lebar dikontrol dinamis: md:w-64 (buka) atau md:w-20 (tutup mini) -->
    <aside class="fixed md:relative h-screen bg-gradient-to-b from-slate-900 to-slate-800 flex flex-col flex-shrink-0 transition-all duration-300 z-50"
           :class="{
                'w-64': mobileOpen || desktopOpen,
                'md:w-20': !desktopOpen,
                'translate-x-0': mobileOpen,
                '-translate-x-full md:translate-x-0': !mobileOpen
           }">

        <!-- Logo / Brand (Berfungsi sebagai pemicu toggle sidebar) -->
        <div class="flex items-center justify-between gap-3 px-5 py-5 border-b border-white/10 select-none">
            <!-- Klik logo untuk menyembunyikan/memunculkan teks menu di desktop -->
            <div class="flex items-center gap-3 cursor-pointer group" @click="desktopOpen = !desktopOpen">
                <div class="w-9 h-9 bg-gradient-to-br from-primary-500 to-primary-600 rounded-lg flex items-center justify-center shadow-lg shadow-primary-500/20 transform group-hover:scale-105 transition-transform">
                    <i class="fa-solid fa-boxes-stacked text-white text-lg"></i>
                </div>
                <!-- Teks Logo tersembunyi halus jika mode mini aktif -->
                <span class="text-white font-bold text-lg tracking-wide transition-opacity duration-200"
                      x-show="desktopOpen" x-transition:enter.delay.100ms>StokPro</span>
            </div>
            <!-- Tombol Close (Hanya muncul di Mobile) -->
            <button class="md:hidden text-slate-400 hover:text-white p-1 transition-colors" @click="mobileOpen = false">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
        </div>

        <!-- Navigation Links -->
        <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto scrollbar-hide">
            <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" title="Dashboard">
                <i class="fa-solid fa-gauge-high"></i>
                <span x-show="desktopOpen" x-transition>Dashboard</span>
            </a>
            <a href="{{ route('items.index') }}" class="sidebar-link {{ request()->routeIs('items.*') ? 'active' : '' }}" title="Manajemen Item">
                <i class="fa-solid fa-box"></i>
                <span x-show="desktopOpen" x-transition>Manajemen Item</span>
            </a>
            <a href="{{ route('stock.index') }}" class="sidebar-link {{ request()->routeIs('stock.*') ? 'active' : '' }}" title="Pergerakan Stok">
                <i class="fa-solid fa-arrows-rotate"></i>
                <span x-show="desktopOpen" x-transition>Pergerakan Stok</span>
                @php $pendingCount = \App\Models\StockMovement::where('status','pending')->count() @endphp
                @if($pendingCount > 0 && auth()->user()->isAdmin())
                    <span :class="desktopOpen ? 'ml-auto px-2 py-0.5' : 'absolute top-2 right-2 w-2 h-2 p-0 text-[0px]'" class="bg-red-500 text-white text-xs font-bold rounded-full">{{ $pendingCount }}</span>
                @endif
            </a>
            <a href="{{ route('reports.index') }}" class="sidebar-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" title="Laporan">
                <i class="fa-solid fa-chart-line"></i>
                <span x-show="desktopOpen" x-transition>Laporan</span>
            </a>
            
            @if(auth()->user()->isAdmin())
            <div class="pt-4 pb-2 px-4 mt-2 transition-all" x-show="desktopOpen">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-widest">Admin</span>
            </div>
            <!-- Pembatas garis horizontal tipis saat sidebar mengecil -->
            <div class="border-t border-white/5 my-2 mx-2" x-show="!desktopOpen"></div>

            <a href="{{ route('users.index') }}" class="sidebar-link {{ request()->routeIs('users.*') ? 'active' : '' }}" title="Manajemen User">
                <i class="fa-solid fa-users"></i>
                <span x-show="desktopOpen" x-transition>Manajemen User</span>
            </a>
            @endif
        </nav>

        <!-- User Profile & Logout -->
        <div class="px-3 py-4 border-t border-white/10 space-y-2 bg-slate-900/40">
            <div class="flex items-center gap-3 px-2 py-2 rounded-lg bg-white/5 justify-center md:justify-start">
                <div class="w-9 h-9 bg-gradient-to-br from-primary-500 to-primary-600 rounded-full flex items-center justify-center text-white text-sm font-bold flex-shrink-0">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0" x-show="desktopOpen" x-transition>
                    <p class="text-white text-sm font-semibold truncate">{{ auth()->user()->name }}</p>
                    <p class="text-slate-400 text-xs capitalize truncate">{{ auth()->user()->role }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="w-full">
                @csrf
                <button type="submit" class="sidebar-link w-full text-left hover:bg-red-500/10 hover:text-red-400 transition-colors" title="Keluar">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span x-show="desktopOpen">Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden transition-all duration-300">
        
        <!-- Topbar -->
        <header class="bg-white border-b border-slate-200 px-4 sm:px-6 py-4 flex items-center justify-between gap-4 flex-shrink-0 shadow-sm">
            <div class="flex items-center gap-3 min-w-0">
                <!-- Hamburger Menu Mobile (Memicu mobileOpen) -->
                <button class="md:hidden text-slate-600 hover:text-slate-900 p-1 -ml-1 transition-colors" @click="mobileOpen = true">
                    <i class="fa-solid fa-bars text-xl"></i>
                </button>
                
                <!-- Tombol Expand / Collapse Tambahan untuk Desktop (Muncul jika sidebar sedang menciut) -->
                <button class="hidden md:inline-block text-slate-400 hover:text-slate-600 p-1 transition-colors mr-1" @click="desktopOpen = !desktopOpen">
                    <i class="fa-solid" :class="desktopOpen ? 'fa-indent' : 'fa-outdent'"></i>
                </button>

                <div class="min-w-0">
                    <h1 class="text-lg sm:text-2xl font-bold text-slate-900 truncate">@yield('page-title', 'Dashboard')</h1>
                    @hasSection('breadcrumb')
                    <p class="text-xs text-slate-500 mt-0.5 hidden sm:block">@yield('breadcrumb')</p>
                    @endif
                </div>
            </div>
            <div class="flex items-center gap-4 flex-shrink-0">
                <span class="hidden sm:inline-block text-sm font-medium text-slate-500 bg-slate-100 px-3 py-1.5 rounded-lg">
                    {{ now()->isoFormat('dddd, D MMMM Y') }}
                </span>
            </div>
        </header>

        <!-- Flash Messages Container -->
        <div class="px-4 sm:px-6 pt-4 pb-0 space-y-3 flex-shrink-0 overflow-y-auto max-h-40 scrollbar-hide">
            @if(session('success'))
                <div class="alert alert-success bg-emerald-50 border border-emerald-200 text-emerald-800 p-4 rounded-lg text-sm flex items-start gap-3 animate-fade-in">
                    <i class="fa-solid fa-circle-check text-lg mt-0.5 flex-shrink-0 text-emerald-600"></i>
                    <div>
                        <p class="font-semibold">Sukses</p>
                        <p class="text-xs sm:text-sm text-emerald-700/90">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger bg-red-50 border border-red-200 text-red-800 p-4 rounded-lg text-sm flex items-start gap-3 animate-fade-in">
                    <i class="fa-solid fa-circle-xmark text-lg mt-0.5 flex-shrink-0 text-red-600"></i>
                    <div>
                        <p class="font-semibold">Kesalahan</p>
                        <p class="text-xs sm:text-sm text-red-700/90">{{ session('error') }}</p>
                    </div>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger bg-red-50 border border-red-200 text-red-800 p-4 rounded-lg text-sm flex items-start gap-3 animate-fade-in">
                    <i class="fa-solid fa-exclamation-circle text-lg mt-0.5 flex-shrink-0 text-red-600"></i>
                    <div class="flex-1 min-w-0">
                        <p class="font-semibold mb-1">Validasi gagal</p>
                        <ul class="list-disc list-inside space-y-0.5 text-xs sm:text-sm text-red-700/90">
                            @foreach($errors->all() as $e)
                                <li class="truncate">{{ $e }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif
        </div>

        <!-- Main Content Scroll Area -->
        <main class="flex-1 overflow-y-auto focus:outline-none">
            <div class="p-4 sm:p-6 container mx-auto">
                @yield('content')
            </div>
        </main>
    </div>
</div>

@stack('scripts')
</body>
</html>