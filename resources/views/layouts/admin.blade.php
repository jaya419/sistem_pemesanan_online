<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') - MB Bakery & Coffee</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        
        body {
            font-family: 'Inter', sans-serif;
        }
        
        .sidebar-item {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }
        
        .sidebar-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 0;
            background: linear-gradient(90deg, #3b82f6, #2563eb);
            transition: width 0.3s ease;
        }
        
        .sidebar-item.active::before {
            width: 4px;
        }
        
        .sidebar-item.active {
            background: linear-gradient(90deg, rgba(59, 130, 246, 0.15), transparent);
            color: #3b82f6;
        }
        
        .sidebar-item:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateX(4px);
        }
        
        .sidebar-item.active:hover {
            background: linear-gradient(90deg, rgba(59, 130, 246, 0.2), transparent);
        }
        
        .notification-badge {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
        
        @keyframes pulse {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: .5;
            }
        }
        
        .card-shadow {
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
        
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .glass-effect {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
        }

        .stat-card {
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px -8px rgba(0, 0, 0, 0.15);
        }

        .menu-icon {
            transition: all 0.3s ease;
        }

        .sidebar-item:hover .menu-icon {
            transform: scale(1.1);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 to-gray-100">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside class="w-64 bg-gradient-to-b from-gray-900 via-gray-800 to-gray-900 text-white flex flex-col shadow-2xl relative">
            <!-- Logo Header -->
            <div class="p-4 border-b border-gray-700/50">
                <div class="flex items-center space-x-2">
                    <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg p-2 shadow-lg">
                        <i class="fas fa-utensils text-base"></i>
                    </div>
                    <div>
                        <h1 class="text-base font-bold">MB Bakery & Coffee</h1>
                        <p class="text-xs text-gray-400">Admin</p>
                    </div>
                </div>
            </div>
            
            <!-- Navigation -->
            <nav class="flex-1 p-3 overflow-y-auto">
                <div class="space-y-1">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center px-3 py-2.5 rounded-lg sidebar-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }} group">
                        <div class="flex items-center flex-1">
                            <i class="fas fa-home text-sm mr-3 menu-icon"></i>
                            <span class="font-medium text-sm">Dashboard</span>
                        </div>
                        <i class="fas fa-chevron-right text-xs opacity-0 group-hover:opacity-100 transition-opacity"></i>
                    </a>
                    
                    <a href="{{ route('admin.menus.index') }}" class="flex items-center px-3 py-2.5 rounded-lg sidebar-item {{ request()->routeIs('admin.menus.*') ? 'active' : '' }} group">
                        <div class="flex items-center flex-1">
                            <i class="fas fa-burger text-sm mr-3 menu-icon"></i>
                            <span class="font-medium text-sm">Menu</span>
                        </div>
                        <i class="fas fa-chevron-right text-xs opacity-0 group-hover:opacity-100 transition-opacity"></i>
                    </a>
                    
                    <a href="{{ route('admin.tables.index') }}" class="flex items-center px-3 py-2.5 rounded-lg sidebar-item {{ request()->routeIs('admin.tables.*') ? 'active' : '' }} group">
                        <div class="flex items-center flex-1">
                            <i class="fas fa-table text-sm mr-3 menu-icon"></i>
                            <span class="font-medium text-sm">Meja & QR Code</span>
                        </div>
                        <i class="fas fa-chevron-right text-xs opacity-0 group-hover:opacity-100 transition-opacity"></i>
                    </a>
                    
                    <!-- Pesanan Aktif -->
                    <a href="{{ route('admin.orders.index') }}" class="flex items-center px-3 py-2.5 rounded-lg sidebar-item {{ request()->routeIs('admin.orders.index') ? 'active' : '' }} group">
                        <div class="flex items-center flex-1">
                            <i class="fas fa-receipt text-sm mr-3 menu-icon"></i>
                            <span class="font-medium text-sm">Daftar Pesanan</span>
                        </div>
                        <i class="fas fa-chevron-right text-xs opacity-0 group-hover:opacity-100 transition-opacity"></i>
                    </a>
                </div>
                
                <!-- Quick Stats in Sidebar - Hanya Pendapatan -->
                <div class="mt-6 p-3 bg-gradient-to-br from-blue-600/20 to-purple-600/20 rounded-lg border border-blue-500/30 backdrop-blur-sm">
                    <h3 class="text-xs font-semibold mb-2 text-blue-300 flex items-center">
                        <i class="fas fa-chart-line mr-1.5 text-xs"></i>
                        Status Hari Ini
                    </h3>
                    <div class="space-y-1.5">
                        <div class="flex justify-between items-center p-1.5 bg-white/5 rounded-lg">
                            <div class="flex items-center">
                                <div class="bg-green-500/20 rounded p-1 mr-2">
                                    <i class="fas fa-money-bill-wave text-green-400 text-xs"></i>
                                </div>
                                <span class="text-xs text-gray-300">Pendapatan</span>
                            </div>
                            <span class="text-sm font-bold text-green-400 bg-green-500/20 px-2 py-0.5 rounded-full">
                                Rp {{ number_format($totalRevenue ?? 0, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </div>
            </nav>  
            
            <!-- Logout Section -->
            <div class="p-3 border-t border-gray-700/50 bg-gray-900/50">
                <button type="button" onclick="confirmLogout()" class="w-full flex items-center px-3 py-2.5 rounded-lg hover:bg-red-500/20 transition-all duration-300 group border border-transparent hover:border-red-500/50">
                    <i class="fas fa-sign-out-alt mr-2 text-sm text-red-400 group-hover:text-red-300"></i>
                    <span class="font-medium text-sm group-hover:text-red-300">Logout</span>
                </button>
                
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                    @csrf
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Header -->
            <header class="bg-white shadow-sm border-b border-gray-200">
                <div class="px-6 py-3 flex justify-between items-center">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800 flex items-center">
                            <span class="bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">@yield('page-title')</span>
                        </h1>
                        <p class="text-xs text-gray-500 mt-0.5 flex items-center">
                            <i class="far fa-calendar mr-1.5 text-xs"></i>
                            Dashboard Admin
                        </p>
                    </div>
                    
                    <div class="flex items-center space-x-3">
                        
                        <!-- User Profile -->
                        <div class="flex items-center space-x-2 pl-3 border-l border-gray-200">
                            <div class="text-right">
                                <span class="block font-semibold text-gray-800 text-xs">{{ Auth::user()->name }}</span>
                                <span class="block text-xs text-gray-500">Admin</span>
                            </div>
                            <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center text-white font-bold text-base shadow-lg ring-2 ring-blue-100 fas fa-user">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Content -->
            <main class="flex-1 overflow-y-auto p-5 bg-gradient-to-br from-gray-50 to-blue-50/30">
                @if(session('success'))
                    <div class="bg-gradient-to-r from-green-50 to-emerald-50 border-l-4 border-green-500 text-green-800 px-4 py-3 rounded-lg mb-4 flex items-center shadow-sm">
                        <div class="bg-green-500 rounded-lg p-2 mr-3">
                            <i class="fas fa-check-circle text-white text-base"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-sm">Berhasil!</p>
                            <p class="text-xs text-green-700">{{ session('success') }}</p>
                        </div>
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-gradient-to-r from-red-50 to-rose-50 border-l-4 border-red-500 text-red-800 px-4 py-3 rounded-lg mb-4 flex items-center shadow-sm">
                        <div class="bg-red-500 rounded-lg p-2 mr-3">
                            <i class="fas fa-exclamation-triangle text-white text-base"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-sm">Error!</p>
                            <p class="text-xs text-red-700">{{ session('error') }}</p>
                        </div>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <!-- Logout Confirmation Modal -->
    <div id="logout-modal" class="fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center hidden z-50 transition-all">
        <div class="bg-white rounded-xl shadow-2xl p-6 w-80 transform transition-all">
            <div class="flex items-center mb-4">
                <div class="bg-red-100 rounded-full p-3 mr-3">
                    <i class="fas fa-exclamation-triangle text-red-600 text-lg"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-800">Konfirmasi Logout</h3>
            </div>
            
            <p class="text-gray-600 text-sm mb-6">Apakah Anda yakin ingin keluar dari sistem?</p>
            
            <div class="flex justify-end space-x-2">
                <button type="button" onclick="closeLogoutModal()" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition duration-200 font-semibold text-sm">
                    Batal
                </button>
                <button type="button" onclick="performLogout()" class="px-4 py-2 bg-gradient-to-r from-red-500 to-red-600 text-white rounded-lg hover:from-red-600 hover:to-red-700 transition duration-200 font-semibold flex items-center shadow-lg text-sm">
                    <i class="fas fa-sign-out-alt mr-2 text-sm"></i> Logout
                </button>
            </div>
        </div>
    </div>

    <audio id="notification-sound" preload="auto">
        <source src="{{ asset('sounds/' . (env('ORDER_NOTIFICATION_SOUND', 'notification.mp3'))) }}" type="audio/mpeg">
    </audio>

    <script>
        function confirmLogout() {
            document.getElementById('logout-modal').classList.remove('hidden');
        }

        function closeLogoutModal() {
            document.getElementById('logout-modal').classList.add('hidden');
        }

        function performLogout() {
            document.getElementById('logout-form').submit();
        }

        document.getElementById('logout-modal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeLogoutModal();
            }
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeLogoutModal();
            }
        });

        let lastOrderCount = 0;
        let lastOrderId = 0;

        // Fungsi putar suara
        function playNotificationSound() {
            const audio = document.getElementById('notification-sound');
            if (audio) {
                audio.currentTime = 0;
                audio.play().catch(e => console.log("Audio play prevented:", e));
            }
        }

        // Cek pesanan baru setiap 8 detik
        setInterval(function() {
            fetch("{{ route('admin.orders.index') }}?ajax=1&_=" + new Date().getTime())
                .then(response => response.json())
                .then(data => {
                    const currentCount = data.total;
                    const latestId = data.latest_id;

                    // Jika ada pesanan baru (jumlah bertambah atau ID lebih baru)
                    if (currentCount > lastOrderCount || latestId > lastOrderId) {
                        playNotificationSound();

                        // Tampilkan notifikasi visual
                        document.body.insertAdjacentHTML('beforeend', `
                            <div class="fixed top-4 right-4 bg-green-600 text-white px-6 py-4 rounded-2xl shadow-2xl z-50 animate-pulse flex items-center gap-3">
                                <i class="fas fa-bell text-2xl"></i>
                                <div>
                                    <div class="font-bold">Pesanan Baru Masuk!</div>
                                    <div class="text-sm opacity-90">Memuat halaman...</div>
                                </div>
                            </div>
                        `);

                        lastOrderCount = currentCount;
                        lastOrderId = latestId;

                        setTimeout(() => {
                            window.location.reload();
                        }, 2000);
                    }
                })
                .catch(err => console.log("Polling error:", err));
        }, 8000);

        fetch("{{ route('admin.orders.index') }}?ajax=1")
            .then(response => response.json())
            .then(data => {
                lastOrderCount = data.total;
                lastOrderId = data.latest_id;
            })
            .catch(err => console.log("Initial data error:", err));
    </script>

    @yield('scripts')
</body>
</html>