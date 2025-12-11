<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Makanan - Meja {{ $tableData->table_number }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Outfit', sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        }
        .poppins { font-family: 'Poppins', sans-serif; }
        
        .menu-card {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            backdrop-filter: blur(10px);
        }
        .menu-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 35px -10px rgba(59, 130, 246, 0.25);
        }
        
        .menu-card.unavailable {
            opacity: 0.6;
            filter: grayscale(0.3);
        }
        
        .menu-card.unavailable:hover {
            transform: none;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        
        .blue-gradient {
            background: linear-gradient(135deg, #1e293b 0%, #334155 50%, #1e293b 100%);
        }
        
        .light-blue-gradient {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(59, 130, 246, 0.4);
        }
        
        .btn-secondary {
            background: linear-gradient(135deg, #64748b, #475569);
            transition: all 0.3s ease;
        }
        .btn-secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(100, 116, 139, 0.4);
        }
        
        .price-tag {
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            color: white;
            font-weight: 600;
            padding: 0.25rem 0.5rem;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(59, 130, 246, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.3);
            font-size: 0.65rem;
            letter-spacing: 0.3px;
            line-height: 1;
            display: flex;
            align-items: center;
            height: 22px;
        }

        .unavailable-tag {
            background: linear-gradient(135deg, #6b7280, #4b5563);
            color: white;
            font-weight: 600;
            padding: 0.25rem 0.5rem;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(107, 114, 128, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.3);
            font-size: 0.65rem;
            letter-spacing: 0.3px;
            line-height: 1;
            display: flex;
            align-items: center;
            height: 22px;
        }

        .status-badge {
            padding: 0.25rem 0.5rem;
            border-radius: 8px;
            font-size: 0.65rem;
            font-weight: 600;
            line-height: 1;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
            display: flex;
            align-items: center;
            height: 22px;
        }
        .toast {
            animation: slideDown 0.4s ease forwards, fadeOut 0.5s ease 2.5s forwards;
        }
        @keyframes slideDown {
            from { transform: translateY(-100%); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        @keyframes fadeOut {
            to { transform: translateY(-20px); opacity: 0; }
        }
        
        .floating-button {
            animation: float 6s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        
        .coffee-bean {
            position: absolute;
            opacity: 0.1;
            animation: rotate 20s linear infinite;
        }
        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        .quantity-btn {
            width: 26px; /* Lebih kecil dari 32px */
            height: 26px; /* Lebih kecil dari 32px */
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            transition: all 0.3s ease;
            font-size: 0.75rem; /* Font lebih kecil */
        }
        
        .quantity-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        
        .selected-item {
            border: 2px solid #3b82f6;
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
        }
        
        .cart-badge {
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
        
        .unavailable-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.7);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 1rem;
            z-index: 10;
        }
        
        .category-section {
            margin-bottom: 3rem;
        }
        
        .category-title {
            position: relative;
            display: inline-block;
            margin-bottom: 1.5rem;
        }
        
        .category-divider {
            height: 3px;
            background: linear-gradient(90deg, transparent, #3b82f6, transparent);
            margin: 0.5rem 0 1.5rem 0;
        }
        
        .card-gradient {
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
        }
        
        .header-pattern {
            background-image: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%233b82f6' fill-opacity='0.05' fill-rule='evenodd'/%3E%3C/svg%3E");
            opacity: 0.4;
        }

        /* Font styling improvements */
        .menu-title {
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            letter-spacing: -0.025em;
        }
        
        .menu-description {
            font-family: 'Outfit', sans-serif;
            font-weight: 400;
            line-height: 1.5;
        }
        
        .category-heading {
            font-family: 'Poppins', sans-serif;
            font-weight: 600; /* Sedikit lebih ringan */
            letter-spacing: -0.025em;
            font-size: 1rem; /* Ukuran font lebih kecil lagi */
            color: #6b7280; /* Warna abu-abu */
            opacity: 0.7; /* Lebih transparan */
            text-align: left; /* Posisi kiri */
            width: 100%; /* Lebar penuh */
            margin-bottom: 1rem; /* Jarak bawah */          
            letter-spacing: 0.05em; /* Spasi huruf lebih longgar */
        }
        
        .main-heading {
            font-family: 'Poppins', sans-serif;
            font-weight: 800;
            letter-spacing: -0.025em;
        }

        /* Quantity controls styling */
        .quantity-container {
            display: flex;
            align-items: center;
            space-x: 0.5rem; /* Jarak lebih kecil */
            background: #f0f9ff; /* Warna background lebih soft */
            border-radius: 1.5rem; /* Border radius lebih kecil */
            padding: 0.25rem; /* Padding lebih kecil */
        }
        
        .quantity-display {
            font-size: 0.8rem; /* Font lebih kecil */
            font-weight: 600;
            width: 1.5rem; /* Lebar lebih kecil */
            text-align: center;
            color: #1e293b;
        }

                /* Responsive quantity buttons */
        @media (max-width: 640px) {
            .quantity-btn {
                width: 22px;
                height: 22px;
                font-size: 0.7rem;
            }
            
            .price-tag, .unavailable-tag, .status-badge {
                font-size: 0.6rem; /* Diperkecil dari 0.65rem */
                padding: 0.2rem 0.4rem; /* Diperkecil dari 0.3rem 0.6rem */
                height: 20px; /* Diperkecil dari 22px */
            }
            
            .category-heading {
                font-size: 0.9rem;
            }
            
            .quantity-display {
                font-size: 0.75rem;
                width: 1.25rem;
            }
            
            .quantity-container {
                space-x: 0.25rem;
                padding: 0.2rem;
            }
        }
    </style>
</head>
<body class="min-h-screen">
    <!-- Header Premium -->
    <header class="blue-gradient text-white shadow-2xl sticky top-0 z-50 relative overflow-hidden">
        <div class="header-pattern absolute inset-0"></div>
        <i class="fas fa-mug-hot coffee-bean text-6xl" style="top: -15px; right: -15px;"></i>
        <i class="fas fa-bread-slice coffee-bean text-5xl" style="bottom: -10px; left: -10px; animation-delay: -10s;"></i>
        
        <div class="container mx-auto px-4 py-4 relative z-10">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="bg-blue-100 p-2.5 rounded-xl shadow-lg">
                        <i class="fas fa-coffee text-2xl text-blue-600"></i>
                    </div>
                    <div>
                        <h1 class="main-heading text-xl font-bold tracking-tight text-blue-50">MB Bakery & Coffee</h1>
                        <p class="text-xs text-blue-100 flex items-center mt-0.5">
                            <i class="fas fa-map-marker-alt mr-1"></i>
                            Meja <span class="font-bold ml-1">{{ $tableData->table_number }}</span>
                        </p>
                    </div>
                </div>
                <div id="cart-summary" class="hidden">
                    <div class="bg-blue-100 text-blue-900 px-3 py-1.5 rounded-lg font-semibold text-xs shadow-lg flex items-center space-x-2">
                        <i class="fas fa-shopping-basket"></i>
                        <span id="cart-count">0</span>
                        <span>item</span>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Menu Grid -->
    <main class="container mx-auto px-4 py-8 max-w-5xl">        
        <!-- Section Makanan -->
        <div class="category-section">
            <div class="mb-1">
                <h4 class="category-heading">
                    Daftar Makanan
                </h4>
                <!-- Divider dihapus -->
            </div>
            
            <!-- Grid Makanan -->
            <div class="grid grid-cols-2 gap-3 sm:gap-4 md:gap-6 lg:grid-cols-3" id="food-container">
                @php
                    $makananMenus = $menus->where('category', 'makanan');
                @endphp
                
                @if($makananMenus->count() > 0)
                    @foreach($makananMenus as $menu)
                    <div class="menu-card card-gradient rounded-2xl sm:rounded-3xl overflow-hidden shadow-lg sm:shadow-xl border-2 border-blue-100 relative 
                        {{ !$menu->is_available ? 'unavailable' : '' }}" 
                        id="menu-card-{{ $menu->id }}">
                        
                        <!-- Overlay untuk menu yang tidak tersedia -->
                        @if(!$menu->is_available)
                        <div class="unavailable-overlay">
                            <div class="text-center text-white p-4">
                                <i class="fas fa-times-circle text-3xl mb-2"></i>
                                <p class="font-bold text-sm">Menu Habis</p>
                                <p class="text-xs opacity-90 mt-1">Tidak tersedia</p>
                            </div>
                        </div>
                        @endif
                        
                        <div class="relative">
                            @if($menu->image)
                                <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}"
                                     class="w-full h-36 sm:h-48 md:h-52 object-cover {{ !$menu->is_available ? 'opacity-70' : '' }}">
                            @else
                                <div class="bg-gradient-to-br from-blue-50 to-blue-100 h-36 sm:h-48 md:h-52 flex items-center justify-center relative overflow-hidden {{ !$menu->is_available ? 'opacity-70' : '' }}">
                                    <i class="fas fa-burger text-7xl sm:text-9xl text-blue-200 absolute opacity-30"></i>
                                    <i class="fas fa-image text-5xl sm:text-7xl text-blue-300 relative z-10"></i>
                                </div>
                            @endif

                            <!-- Badge Container yang Sejajar -->
                            <div class="absolute top-3 left-3 right-3 flex justify-between items-center">
                                <!-- Badge Status -->
                                <div>
                                    @if($menu->is_available)
                                        <span class="status-badge bg-green-500 text-white">
                                            <i class="fas fa-check mr-1"></i>Tersedia
                                        </span>
                                    @else
                                        <span class="status-badge bg-red-500 text-white">
                                            <i class="fas fa-times mr-1"></i>Habis
                                        </span>
                                    @endif
                                </div>

                                <!-- Badge Harga -->
                                <div class="{{ $menu->is_available ? 'price-tag' : 'unavailable-tag' }}">
                                    Rp {{ number_format($menu->price, 0, ',', '.') }}
                                </div>
                            </div>
                        </div>
                        
                        <div class="p-3 sm:p-4 md:p-6 {{ !$menu->is_available ? 'opacity-80' : '' }}">
                            <h3 class="menu-title text-base sm:text-lg md:text-xl text-slate-800 mb-1 sm:mb-2 line-clamp-1">{{ $menu->name }}</h3>
                            <p class="menu-description text-slate-600 text-xs sm:text-sm leading-relaxed mb-3 sm:mb-4 md:mb-5 line-clamp-2">{{ $menu->description }}</p>
                            
                            <!-- Quantity Controls -->
                            <div class="flex items-center justify-between">
                                <span class="text-xs sm:text-sm font-semibold text-slate-700">Jumlah:</span>
                                <div class="flex items-center space-x-1 sm:space-x-2 md:space-x-2 bg-blue-50 rounded-full p-1 {{ !$menu->is_available ? 'opacity-50' : '' }}">
                                    <button type="button" 
                                        onclick="{{ $menu->is_available ? "updateQuantity({$menu->id}, -1)" : "showUnavailableToast()" }}" 
                                        class="quantity-btn bg-blue-200 text-blue-900 hover:bg-blue-300 transition"
                                        {{ !$menu->is_available ? 'disabled' : '' }}>
                                        −
                                    </button>
                                    <span id="quantity-{{ $menu->id }}" class="quantity-display">0</span>
                                    <button type="button" 
                                        onclick="{{ $menu->is_available ? "updateQuantity({$menu->id}, 1)" : "showUnavailableToast()" }}" 
                                        class="quantity-btn light-blue-gradient text-white hover:opacity-90 transition"
                                        {{ !$menu->is_available ? 'disabled' : '' }}>
                                        +
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                @else
                    <div class="col-span-full text-center py-8">
                        <div class="bg-blue-50 rounded-2xl p-6 border-2 border-blue-200">
                            <i class="fas fa-burger text-4xl text-blue-400 mb-3"></i>
                            <p class="text-blue-700 font-medium">Belum ada menu makanan</p>
                            <p class="text-blue-600 text-sm mt-1">Menu makanan akan segera tersedia</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Section Minuman -->
        <div class="category-section">
            <div class="mb-1">
                <h4 class="category-heading">
                    Daftar Minuman
                </h4>
                <!-- Divider dihapus -->
            </div>
            
            <!-- Grid Minuman -->
            <div class="grid grid-cols-2 gap-3 sm:gap-4 md:gap-6 lg:grid-cols-3" id="drink-container">
                @php
                    $minumanMenus = $menus->where('category', 'minuman');
                @endphp
                
                @if($minumanMenus->count() > 0)
                    @foreach($minumanMenus as $menu)
                    <div class="menu-card card-gradient rounded-2xl sm:rounded-3xl overflow-hidden shadow-lg sm:shadow-xl border-2 border-blue-100 relative 
                        {{ !$menu->is_available ? 'unavailable' : '' }}" 
                        id="menu-card-{{ $menu->id }}">
                        
                        <!-- Overlay untuk menu yang tidak tersedia -->
                        @if(!$menu->is_available)
                        <div class="unavailable-overlay">
                            <div class="text-center text-white p-4">
                                <i class="fas fa-times-circle text-3xl mb-2"></i>
                                <p class="font-bold text-sm">Menu Habis</p>
                                <p class="text-xs opacity-90 mt-1">Tidak tersedia</p>
                            </div>
                        </div>
                        @endif
                        
                        <div class="relative">
                            @if($menu->image)
                                <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}"
                                     class="w-full h-36 sm:h-48 md:h-52 object-cover {{ !$menu->is_available ? 'opacity-70' : '' }}">
                            @else
                                <div class="bg-gradient-to-br from-blue-50 to-blue-100 h-36 sm:h-48 md:h-52 flex items-center justify-center relative overflow-hidden {{ !$menu->is_available ? 'opacity-70' : '' }}">
                                    <i class="fas fa-mug-hot text-7xl sm:text-9xl text-blue-200 absolute opacity-30"></i>
                                    <i class="fas fa-image text-5xl sm:text-7xl text-blue-300 relative z-10"></i>
                                </div>
                            @endif

                            <!-- Badge Container yang Sejajar -->
                            <div class="absolute top-3 left-3 right-3 flex justify-between items-center">
                                <!-- Badge Status -->
                                <div>
                                    @if($menu->is_available)
                                        <span class="status-badge bg-green-500 text-white">
                                            <i class="fas fa-check mr-1"></i>Tersedia
                                        </span>
                                    @else
                                        <span class="status-badge bg-red-500 text-white">
                                            <i class="fas fa-times mr-1"></i>Habis
                                        </span>
                                    @endif
                                </div>

                                <!-- Badge Harga -->
                                <div class="{{ $menu->is_available ? 'price-tag' : 'unavailable-tag' }}">
                                    Rp {{ number_format($menu->price, 0, ',', '.') }}
                                </div>
                            </div>
                        </div>
                        
                        <div class="p-3 sm:p-4 md:p-6 {{ !$menu->is_available ? 'opacity-80' : '' }}">
                            <h3 class="menu-title text-base sm:text-lg md:text-xl text-slate-800 mb-1 sm:mb-2 line-clamp-1">{{ $menu->name }}</h3>
                            <p class="menu-description text-slate-600 text-xs sm:text-sm leading-relaxed mb-3 sm:mb-4 md:mb-5 line-clamp-2">{{ $menu->description }}</p>
                            
                            <!-- Quantity Controls -->
                            <div class="flex items-center justify-between">
                                <span class="text-xs sm:text-sm font-semibold text-slate-700">Jumlah:</span>
                                <div class="flex items-center space-x-1 sm:space-x-2 md:space-x-2 bg-blue-50 rounded-full p-1 {{ !$menu->is_available ? 'opacity-50' : '' }}">
                                    <button type="button" 
                                        onclick="{{ $menu->is_available ? "updateQuantity({$menu->id}, -1)" : "showUnavailableToast()" }}" 
                                        class="quantity-btn bg-blue-200 text-blue-900 hover:bg-blue-300 transition"
                                        {{ !$menu->is_available ? 'disabled' : '' }}>
                                        −
                                    </button>
                                    <span id="quantity-{{ $menu->id }}" class="quantity-display">0</span>
                                    <button type="button" 
                                        onclick="{{ $menu->is_available ? "updateQuantity({$menu->id}, 1)" : "showUnavailableToast()" }}" 
                                        class="quantity-btn light-blue-gradient text-white hover:opacity-90 transition"
                                        {{ !$menu->is_available ? 'disabled' : '' }}>
                                        +
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                @else
                    <div class="col-span-full text-center py-8">
                        <div class="bg-blue-50 rounded-2xl p-6 border-2 border-blue-200">
                            <i class="fas fa-mug-hot text-4xl text-blue-400 mb-3"></i>
                            <p class="text-blue-700 font-medium">Belum ada menu minuman</p>
                            <p class="text-blue-600 text-sm mt-1">Menu minuman akan segera tersedia</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
        
        <!-- Continue Button - Selalu muncul di bawah menu -->
        <div class="mt-8 sm:mt-12 flex justify-center">
            <button id="continue-button" onclick="continueToReview()" 
                    class="btn-primary text-white px-6 py-3 rounded-xl shadow-xl text-base font-semibold relative hover:scale-105 transition-transform flex items-center justify-center w-full max-w-sm">
                <i class="fas fa-arrow-right mr-2"></i>
                <span>Lanjutkan Pesanan</span>
                <span id="continue-badge" class="absolute -top-2 -right-2 bg-red-500 text-white text-xs font-bold rounded-full w-6 h-6 flex items-center justify-center shadow-lg border-2 border-white cart-badge">0</span>
            </button>
        </div>
    </main>

    <!-- Hidden Form for Submission -->
    <form id="review-form" method="POST" action="{{ route('customer.review') }}" class="hidden">
        @csrf
        <input type="hidden" name="table_id" value="{{ $tableData->id }}">
        <div id="form-items-container"></div>
    </form>

    <script>
        let cart = [];
        const tableId = {{ $tableData->id }};

        function updateQuantity(menuId, delta) {
            const menuElement = document.getElementById(`menu-card-${menuId}`);
            const quantityElement = document.getElementById(`quantity-${menuId}`);
            let currentQuantity = parseInt(quantityElement.textContent) || 0;
            
            currentQuantity += delta;
            
            if (currentQuantity < 0) currentQuantity = 0;
            
            quantityElement.textContent = currentQuantity;
            
            // Update cart
            const existingItem = cart.find(item => item.menu_id === menuId);
            
            if (currentQuantity === 0) {
                // Remove from cart
                cart = cart.filter(item => item.menu_id !== menuId);
                menuElement.classList.remove('selected-item');
            } else {
                // Add or update in cart
                if (existingItem) {
                    existingItem.quantity = currentQuantity;
                } else {
                    const menuName = menuElement.querySelector('h3').textContent;
                    const menuPrice = parseInt(menuElement.querySelector('.price-tag, .unavailable-tag').textContent.replace(/[^\d]/g, ''));
                    cart.push({
                        menu_id: menuId,
                        name: menuName,
                        price: menuPrice,
                        quantity: currentQuantity
                    });
                }
                menuElement.classList.add('selected-item');
            }
            
            updateCartDisplay();
        }

        function updateCartDisplay() {
            const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
            const cartSummary = document.getElementById('cart-summary');
            const cartCount = document.getElementById('cart-count');
            const continueBadge = document.getElementById('continue-badge');
            
            if (totalItems > 0) {
                cartSummary.classList.remove('hidden');
                cartCount.textContent = totalItems;
                continueBadge.textContent = totalItems;
            } else {
                cartSummary.classList.add('hidden');
                continueBadge.textContent = '0';
            }
        }

        function continueToReview() {
            if (cart.length === 0) {
                showToast('Silakan pilih menu terlebih dahulu!');
                return;
            }
            
            // Populate form items
            const formItemsContainer = document.getElementById('form-items-container');
            formItemsContainer.innerHTML = '';
            
            cart.forEach((item, index) => {
                const menuIdInput = document.createElement('input');
                menuIdInput.type = 'hidden';
                menuIdInput.name = `items[${index}][menu_id]`;
                menuIdInput.value = item.menu_id;
                formItemsContainer.appendChild(menuIdInput);
                
                const quantityInput = document.createElement('input');
                quantityInput.type = 'hidden';
                quantityInput.name = `items[${index}][quantity]`;
                quantityInput.value = item.quantity;
                formItemsContainer.appendChild(quantityInput);
            });
            
            // Submit form
            document.getElementById('review-form').submit();
        }

        function showUnavailableToast() {
            showToast('Menu ini sedang tidak tersedia!');
        }

        function showToast(msg) {
            const toast = document.createElement('div');
            toast.className = 'toast fixed top-24 left-1/2 -translate-x-1/2 light-blue-gradient text-white px-6 py-3 rounded-2xl shadow-2xl z-50 font-semibold text-sm border-2 border-blue-300';
            toast.innerHTML = `<i class="fas fa-info-circle mr-2"></i>${msg}`;
            document.body.appendChild(toast);
            setTimeout(() => toast.remove(), 3000);
        }

        // Initialize
        updateCartDisplay();

        // Show success/error messages
        @if(session('success'))
            showToast('{{ session('success') }}');
        @endif

        @if(session('error'))
            showToast('{{ session('error') }}');
        @endif

        // Debug info untuk testing
        console.log('Makanan Menus:', @json($menus->where('category', 'makanan')));
        console.log('Minuman Menus:', @json($menus->where('category', 'minuman')));
        console.log('Available Menus:', @json($menus->where('is_available', true)));
        console.log('Unavailable Menus:', @json($menus->where('is_available', false)));
    </script>
</body>
</html>