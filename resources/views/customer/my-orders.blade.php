<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Saya - MB Bakery & Coffee</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Outfit', sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        }
        .poppins { font-family: 'Poppins', sans-serif; }
        
        .blue-gradient {
            background: linear-gradient(135deg, #1e293b 0%, #334155 50%, #1e293b 100%);
        }
        
        .light-blue-gradient {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        }
        
        .order-card {
            transition: all 0.3s ease;
        }
        
        .order-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }
        
        .status-badge {
            padding: 0.2rem 0.6rem;
            border-radius: 9999px;
            font-size: 0.7rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
        }
        
        .header-pattern {
            background-image: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%233b82f6' fill-opacity='0.05' fill-rule='evenodd'/%3E%3C/svg%3E");
            opacity: 0.3;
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
        
        .modal {
            transition: opacity 0.3s ease;
        }
        
        /* Compact styles */
        .compact-table th, .compact-table td {
            padding: 0.5rem 0.25rem;
        }
    </style>
</head>
<body class="min-h-screen">
    <!-- Header - Lebih kecil -->
    <header class="blue-gradient text-white shadow-lg sticky top-0 z-50 relative overflow-hidden">
        <div class="header-pattern absolute inset-0"></div>
        <div class="container mx-auto px-3 py-2 relative z-10">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <a href="javascript:history.back()" class="hover:opacity-80 transition-opacity">
                        <div class="bg-blue-100 p-1.5 rounded-lg">
                            <i class="fas fa-arrow-left text-blue-600 text-sm"></i>
                        </div>
                    </a>
                    <div>
                        <h1 class="text-base font-bold tracking-tight text-blue-50">Pesanan Saya</h1>
                        <p class="text-[10px] text-blue-100">Riwayat pesanan Anda</p>
                    </div>
                </div>
                <a href="{{ route('customer.order', ['table' => session('current_table', 1)]) }}" class="bg-blue-100 text-blue-900 px-3 py-1.5 rounded-lg font-semibold text-xs hover:bg-blue-200 transition flex items-center">
                    <i class="fas fa-plus mr-1 text-[10px]"></i>Pesan Baru
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content - Lebih kecil dan kompak -->
    <main class="container mx-auto px-3 py-4 max-w-2xl">
        @if($orders->isEmpty())
            <div class="text-center py-8">
                <div class="bg-white rounded-2xl p-6 shadow-lg max-w-sm mx-auto border border-blue-100">
                    <div class="bg-blue-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-receipt text-2xl text-blue-600"></i>
                    </div>
                    <h3 class="text-base font-bold text-slate-800 mb-1">Belum Ada Pesanan</h3>
                    <p class="text-xs text-slate-600 mb-4">Anda belum memiliki pesanan. Yuk, pesan menu favorit Anda!</p>
                    <a href="{{ route('customer.order', ['table' => session('current_table', 1)]) }}" 
                       class="inline-block light-blue-gradient text-white px-4 py-2 rounded-lg font-semibold text-xs hover:scale-105 transition-transform">
                        <i class="fas fa-coffee mr-1 text-xs"></i>Pesan Sekarang
                    </a>
                </div>
            </div>
        @else
            <div class="space-y-3">
                @foreach($orders as $order)
                    <div class="order-card bg-white rounded-xl shadow-md overflow-hidden border border-blue-100"> 
                        <!-- Header Order - Lebih kecil -->
                        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 px-3 py-2 border-b border-blue-200 flex justify-between items-center">
                                <span class="text-xs text-blue-700 font-medium">
                                    <i class="far fa-calendar-alt mr-1"></i>{{ $order->created_at->format('d M Y H:i') }}
                                </span>
                            <div class="flex items-center space-x-2">
                                    <button onclick="openDeleteModal({{ $order->id }})" 
                                            class="text-red-500 hover:text-red-700 hover:bg-red-50 p-1 rounded-full transition-colors"
                                            title="Batalkan pesanan">
                                        <i class="fas fa-trash-alt text-sm"></i>
                                    </button>
                            </div>
                        </div>
                        
                        <!-- Order Items - Lebih kecil dan kompak -->
                        <div class="p-3">
                            <table class="w-full text-xs compact-table">
                                <thead class="text-[10px] text-blue-600 border-b border-blue-200">
                                    <tr>
                                        <th class="text-left py-1">Menu</th>
                                        <th class="text-center py-1">Jumlah</th>
                                        <th class="text-right py-1">Harga</th>
                                        <th class="text-right py-1">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-blue-100">
                                    @foreach($order->orderItems as $item)
                                    <tr>
                                        <td class="py-1.5 font-medium truncate max-w-[120px]" title="{{ $item->menu->name }}">{{ $item->menu->name }}</td>
                                        <td class="text-center py-1.5">{{ $item->quantity }}</td>
                                        <td class="text-right py-1.5">Rp{{ number_format($item->price, 0, ',', '.') }}</td>
                                        <td class="text-right py-1.5 font-semibold">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                @if($order->notes)
                                <tfoot class="border-t border-blue-200">
                                    <tr>
                                        <td colspan="4" class="pt-1.5 text-[10px] text-slate-600">
                                            <i class="fas fa-sticky-note mr-1 text-blue-500 text-[8px]"></i>
                                            {{ $order->notes }}
                                        </td>
                                    </tr>
                                </tfoot>
                                @endif
                            </table>
                            
                            <!-- Total - Lebih kecil -->
                            <div class="mt-2 pt-2 border-t border-blue-200 flex justify-between items-center">
                                <span class="text-xs font-semibold text-blue-800">Total</span>
                                <span class="text-xs font-bold text-white light-blue-gradient px-3 py-1 rounded-lg">
                                    Rp{{ number_format($order->total_price, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </main>

    <!-- Modal Konfirmasi Hapus - Lebih kecil -->
    <div id="deleteModal" class="modal fixed inset-0 bg-gray-900 bg-opacity-50 hidden items-center justify-center z-50" style="display: none;">
        <div class="bg-white rounded-xl p-4 max-w-sm mx-4 shadow-xl transform transition-all">
            <div class="text-center">
                <div class="bg-red-100 w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-exclamation-triangle text-xl text-red-600"></i>
                </div>
                <h3 class="text-base font-bold text-slate-800 mb-1">Hapus Pesanan</h3>
                <p class="text-xs text-slate-600 mb-1">Apakah Anda yakin ingin menghapus pesanan ini?</p>
                <p class="text-[10px] text-slate-500 mb-4">Tindakan ini tidak dapat dibatalkan.</p>
                
                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="flex space-x-2">
                        <button type="button" onclick="closeDeleteModal()" 
                                class="flex-1 px-3 py-2 bg-gray-100 text-gray-700 rounded-lg text-xs font-semibold hover:bg-gray-200 transition">
                            Batal
                        </button>
                        <button type="submit" 
                                class="flex-1 px-3 py-2 bg-red-600 text-white rounded-lg text-xs font-semibold hover:bg-red-700 transition">
                            Ya, Hapus
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openDeleteModal(orderId) {
            const modal = document.getElementById('deleteModal');
            const form = document.getElementById('deleteForm');
            form.action = `/my-orders/${orderId}`;
            modal.style.display = 'flex';
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }
        
        function closeDeleteModal() {
            const modal = document.getElementById('deleteModal');
            modal.style.display = 'none';
            modal.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }
        
        window.onclick = function(event) {
            const modal = document.getElementById('deleteModal');
            if (event.target === modal) {
                closeDeleteModal();
            }
        }
        
        @if(session('success'))
            const toast = document.createElement('div');
            toast.className = 'toast fixed top-20 left-1/2 -translate-x-1/2 light-blue-gradient text-white px-4 py-2 rounded-xl shadow-lg z-50 font-semibold text-xs border border-blue-300';
            toast.innerHTML = '<i class="fas fa-check-circle mr-1 text-xs"></i>{{ session('success') }}';
            document.body.appendChild(toast);
            setTimeout(() => toast.remove(), 3000);
        @endif

        @if(session('error'))
            const errorToast = document.createElement('div');
            errorToast.className = 'toast fixed top-20 left-1/2 -translate-x-1/2 bg-red-500 text-white px-4 py-2 rounded-xl shadow-lg z-50 font-semibold text-xs border border-red-300';
            errorToast.innerHTML = '<i class="fas fa-exclamation-circle mr-1 text-xs"></i>{{ session('error') }}';
            document.body.appendChild(errorToast);
            setTimeout(() => errorToast.remove(), 3000);
        @endif
    </script>
</body>
</html>