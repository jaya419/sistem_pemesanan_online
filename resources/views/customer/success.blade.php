<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Pesanan #{{ $orderData->id }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { -webkit-tap-highlight-color: transparent; }
        
        body {
            font-family: 'Outfit', sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            min-height: 100vh;
        }
        
        .poppins { font-family: 'Poppins', sans-serif; }
        
        .status-card {
            transition: all 0.3s ease;
            border-radius: 16px;
            overflow: hidden;
        }
        
        .blue-gradient {
            background: linear-gradient(135deg, #1e293b 0%, #334155 50%, #1e293b 100%);
        }
        
        .light-blue-gradient {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        }
        
        .header-pattern {
            background-image: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%233b82f6' fill-opacity='0.05' fill-rule='evenodd'/%3E%3C/svg%3E");
            opacity: 0.4;
        }

        .main-heading {
            font-family: 'Poppins', sans-serif;
            font-weight: 800;
            letter-spacing: -0.025em;
        }

        .floating-icon {
            animation: float 3s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-6px); }
        }
        
        .pulse-glow {
            animation: pulse-glow 2s ease-in-out infinite alternate;
        }
        
        @keyframes pulse-glow {
            from { box-shadow: 0 0 10px rgba(59, 130, 246, 0.5); }
            to { box-shadow: 0 0 20px rgba(59, 130, 246, 0.8); }
        }
        
        .slide-up {
            animation: slideUp 0.6s ease-out;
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
        
        .scroll-container {
            scrollbar-width: thin;
            scrollbar-color: #3b82f6 #f1f5f9;
        }
        
        .scroll-container::-webkit-scrollbar {
            width: 4px;
        }
        
        .scroll-container::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 8px;
        }
        
        .scroll-container::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            border-radius: 8px;
        }
        
        .coffee-bean {
            position: absolute;
            opacity: 0.08;
            animation: rotate 25s linear infinite;
        }
        
        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        .checkmark-circle {
            animation: checkmark 0.8s ease-in-out;
        }
        
        @keyframes checkmark {
            0% { transform: scale(0) rotate(0deg); }
            50% { transform: scale(1.2) rotate(180deg); }
            100% { transform: scale(1) rotate(360deg); }
        }

        .price-tag {
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            color: white;
            font-weight: 600;
            padding: 0.25rem 0.6rem;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(59, 130, 246, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.3);
            font-size: 0.65rem;
            letter-spacing: 0.2px;
            line-height: 1;
            display: flex;
            align-items: center;
            height: 20px;
        }
    </style>
</head>
<body class="min-h-screen">
    <div class="container mx-auto px-4 py-4 max-w-md">
        <!-- Success Header -->
        <div class="status-card bg-white shadow-lg mb-4 slide-up border-2 border-blue-100">
            <!-- Header with Blue Theme -->
            <div class="blue-gradient p-4 text-center relative overflow-hidden">
                <div class="header-pattern absolute inset-0"></div>
                <i class="fas fa-mug-hot coffee-bean text-6xl" style="top: -15px; right: -15px;"></i>
                <i class="fas fa-bread-slice coffee-bean text-5xl" style="bottom: -10px; left: -10px; animation-delay: -10s;"></i>
                
                <div class="relative z-10">
                    <div class="bg-blue-100 rounded-full w-12 h-12 flex items-center justify-center mx-auto mb-2 shadow-lg floating-icon checkmark-circle">
                        @if($orderData->status_bayar === 'sudah_bayar')
                            <i class="fas fa-check-circle text-2xl text-green-600"></i>
                        @else
                            <i class="fas fa-utensils text-2xl text-blue-600"></i>
                        @endif
                    </div>
                    <h1 class="main-heading text-lg font-bold text-blue-50 mb-1">
                        @if($orderData->status_bayar === 'sudah_bayar')
                            Terima Kasih!
                        @else
                            Pesanan Diterima!
                        @endif
                    </h1>
                    <p class="text-blue-100 text-xs">
                        @if($orderData->status_bayar === 'sudah_bayar')
                            Pembayaran telah diterima
                        @else
                            Jangan lupa bayar dikasir yaa!
                        @endif
                    </p>
                </div>
            </div>

            <!-- Order Info -->
            <div class="p-3">                
                @if($orderData->customer_name)
                <div class="bg-blue-50 rounded-xl p-2 mb-2 border-l-2 border-blue-500 shadow-sm">
                    <div class="flex items-start">
                        <i class="fas fa-user text-blue-600 mt-0.5 mr-2 text-xs"></i>
                        <div>
                            <p class="text-blue-700 text-xs font-semibold mb-0.5">Nama</p>
                            <p class="text-blue-900 text-xs">{{ $orderData->customer_name }}</p>
                        </div>
                    </div>
                </div>
                @endif

                @if($orderData->notes)
                <div class="bg-blue-50 rounded-xl p-2 border-l-2 border-blue-500 shadow-sm">
                    <div class="flex items-start">
                        <i class="fas fa-sticky-note text-blue-600 mt-0.5 mr-2 text-xs"></i>
                        <div>
                            <p class="text-blue-700 text-xs font-semibold mb-0.5">Catatan</p>
                            <p class="text-blue-900 text-xs">{{ $orderData->notes }}</p>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- Order Details -->
        <div class="status-card bg-white shadow-lg p-3 mb-3 slide-up border-2 border-blue-100" style="animation-delay: 0.3s;">
            <div class="flex items-center mb-2">
                <div class="blue-gradient rounded-xl w-8 h-8 flex items-center justify-center mr-2 shadow-md">
                    <i class="fas fa-shopping-bag text-white text-sm"></i>
                </div>
                <h3 class="poppins text-base font-bold text-slate-800">Ringkasan Pesanan</h3>
            </div>
            
            <div class="space-y-1.5 mb-2 max-h-32 overflow-y-auto scroll-container pr-1">
                @foreach($orderData->orderItems as $item)
                <div class="flex justify-between items-center p-1.5 bg-blue-50 rounded-lg border border-blue-200 shadow-sm hover:shadow-md transition">
                    <div class="flex-1">
                        <h4 class="font-semibold text-slate-800 text-xs">{{ $item->menu->name }}</h4>
                        <p class="text-xs text-slate-600 mt-0.5 flex items-center">
                            <i class="fas fa-times mr-1 text-xs"></i>
                            {{ $item->quantity }} × Rp {{ number_format($item->price, 0, ',', '.') }}
                        </p>
                    </div>
                    <div class="price-tag text-white ml-1 text-xs">
                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                    </div>
                </div>
                @endforeach
            </div>

            <div class="border-t border-blue-300 pt-2">
                <div class="light-blue-gradient rounded-xl p-2 shadow-md border border-blue-300">
                    <div class="flex justify-between items-center">
                        <span class="text-xs font-bold text-white flex items-center">
                            <i class="fas fa-coins mr-1"></i>
                            Total Bayar
                        </span>
                        <span class="poppins text-lg font-bold text-white">
                            Rp {{ number_format($orderData->total_price, 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-col gap-1.5 slide-up" style="animation-delay: 0.75s;">
            <a href="{{ route('customer.order', $orderData->table_id) }}" 
               class="light-blue-gradient text-white py-2.5 rounded-xl font-semibold text-center active:opacity-90 transition shadow-lg hover:shadow-xl flex items-center justify-center border border-blue-600 text-sm">
                <i class="fas fa-plus-circle mr-1.5"></i>
                Pesan Menu Lain
            </a>
        </div>
    </div>

    <script>
        window.onload = function() {
            window.scrollTo(0, 0);
        };

        // Interactive card effects
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.status-card');
            cards.forEach(card => {
                card.addEventListener('click', function(e) {
                    if (!e.target.closest('button') && !e.target.closest('a')) {
                        this.style.transform = 'scale(0.98)';
                        setTimeout(() => {
                            this.style.transform = 'scale(1)';
                        }, 150);
                    }
                });
            });
        });
    </script>
</body>
</html>