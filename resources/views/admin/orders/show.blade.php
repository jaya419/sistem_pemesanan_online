@extends('layouts.admin')

@section('title', 'Detail Pesanan')
@section('page-title', 'Detail Pesanan Meja ' . $order->table->table_number)

@php
    $paidOtherOrders = $otherOrders->where('status_bayar', 'sudah_bayar');
    $hasPaidOtherOrders = $paidOtherOrders->count() > 0;
    $unpaidOtherOrders = $otherOrders->where('status_bayar', 'belum_bayar');
    $hasUnpaidOtherOrders = $unpaidOtherOrders->count() > 0;
    
    // Cek apakah semua pesanan sudah bayar
    $allOrdersPaid = $order->status_bayar == 'sudah_bayar' && !$hasUnpaidOtherOrders;
    
    // Gabungkan semua pesanan untuk riwayat (termasuk pesanan saat ini)
    $allOrdersHistory = collect([$order])->merge($otherOrders)->sortByDesc('created_at');
    
    // HITUNG TOTAL SEMUA PESANAN YANG SUDAH BAYAR
    $totalPaidOrders = $allOrdersHistory->where('status_bayar', 'sudah_bayar')->sum('total_price');

    // DEFINE SEMUA VARIABLE STATUS DI LEVEL ATAS
    $paymentColors = [
        'belum_bayar' => 'text-red-600',
        'sudah_bayar' => 'text-green-600'
    ];
    $paymentLabels = [
        'belum_bayar' => 'Belum Bayar',
        'sudah_bayar' => 'Sudah Bayar'
    ];
    
    // TAMBAHKAN VARIABLE UNTUK BADGE PAYMENT STATUS YANG SAMA DENGAN BADGE ORDER STATUS
    $paymentBadgeColors = [
        'belum_bayar' => 'bg-red-100 text-red-800 border-red-200',
        'sudah_bayar' => 'bg-green-100 text-green-800 border-green-200'
    ];
    
    $orderStatusColors = [
        'menunggu' => 'text-yellow-600',
        'selesai' => 'text-green-600'
    ];
    $orderStatusLabels = [
        'menunggu' => 'Menunggu',
        'selesai' => 'Selesai'
    ];
    $orderStatusBadgeColors = [
        'menunggu' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
        'selesai' => 'bg-green-100 text-green-800 border-green-200'
    ];
@endphp

@section('content')
<div class="grid grid-cols-1 gap-4">
    <!-- Order Details -->
    <div class="space-y-4">
        <!-- Order Info Card -->
        <div class="bg-white rounded-xl shadow-md p-4 border border-gray-200">
            <div class="flex items-center mb-4">
                <div class="bg-blue-100 rounded-lg p-2 mr-3">
                    <i class="fas fa-receipt text-blue-600 text-lg"></i>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-800">Detail Pesanan</h3>                    
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-2.5 mb-4">
                <div class="bg-blue-50 rounded-lg p-2.5 border border-blue-200">
                    <div class="flex items-center mb-1">
                        <i class="fas fa-table text-blue-500 mr-1.5 text-xs"></i>
                        <span class="text-gray-600 text-xs font-medium">Meja</span>
                    </div>
                    <p class="text-sm font-bold text-gray-800">Meja {{ $order->table->table_number }}</p>
                </div>
                
                <div class="bg-green-50 rounded-lg p-2.5 border border-green-200">
                    <div class="flex items-center mb-1">
                        <i class="fas fa-user text-green-500 mr-1.5 text-xs"></i>
                        <span class="text-gray-600 text-xs font-medium">Pelanggan</span>
                    </div>
                    <p class="text-sm font-bold text-gray-800">{{ $order->customer_name ?? 'Tidak ada nama' }}</p>
                </div>
            </div>

            @if($order->notes)
            <div class="bg-yellow-50 rounded-lg p-2.5 border-l-4 border-yellow-400 mb-4">
                <div class="flex items-start">
                    <i class="fas fa-sticky-note text-yellow-500 mt-0.5 mr-2 text-sm"></i>
                    <div>
                        <p class="text-gray-600 text-xs font-medium mb-0.5">Catatan Khusus</p>
                        <p class="text-gray-800 font-semibold text-xs">{{ $order->notes }}</p>
                    </div>
                </div>
            </div>
            @endif
            
            <!-- TAMPILAN NORMAL: Ketika masih ada yang belum bayar -->
            @if(!$allOrdersPaid)
                <!-- Current Order Items - Selalu tampilkan pesanan terbaru -->
                <div class="border-t pt-4">
                    <h4 class="text-base font-bold text-gray-800 mb-2.5 flex items-center">
                        <i class="fas fa-list-ul mr-2 text-blue-600"></i>
                        Pesanan saat ini
                    </h4>
                    
                    <div class="space-y-3">
                        <!-- Container untuk pesanan saat ini - sama seperti riwayat -->
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 hover:bg-blue-100 transition duration-200">
                            <div class="flex justify-between items-center mb-2">
                                <div class="flex items-center space-x-2">
                                    <span class="text-xs font-semibold text-gray-700">
                                        Pesanan #{{ $order->id }} - {{ $order->created_at->format('d/m/Y H:i') }}
                                    </span>
                                    <!-- Badge Status Pesanan -->
                                    <span class="inline-block px-2 py-1 rounded-full text-xs font-bold border {{ $orderStatusBadgeColors[$order->status_pesanan] }}">
                                        {{ $orderStatusLabels[$order->status_pesanan] }}
                                    </span>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <!-- Tombol Ubah Status Pesanan -->
                                    @if($order->status_pesanan == 'menunggu')
                                        <button onclick="updateSingleOrderStatus({{ $order->id }}, 'selesai')" 
                                                class="bg-green-500 text-white px-2 py-1 rounded-lg hover:bg-green-600 transition duration-300 text-xs font-semibold flex items-center">
                                            <i class="fas fa-check-circle mr-1 text-xs"></i>
                                            Ubah menjadi selesai
                                        </button>
                                    @else
                                        <button onclick="updateSingleOrderStatus({{ $order->id }}, 'menunggu')" 
                                                class="bg-yellow-500 text-white px-2 py-1 rounded-lg hover:bg-yellow-600 transition duration-300 text-xs font-semibold flex items-center">
                                            <i class="fas fa-clock mr-1 text-xs"></i>
                                            Kembali ke default
                                        </button>
                                    @endif

                                    <!-- TOMBOL CETAK STRUK DAPUR - SELALU AKTIF MESKIPUN BELUM BAYAR -->
                                    <button onclick="printKitchenReceipt({{ $order->id }})" 
                                            class="bg-purple-500 text-white px-2 py-1 rounded-lg hover:bg-purple-600 transition duration-300 text-xs font-semibold flex items-center">
                                        <i class="fas fa-receipt mr-1 text-xs"></i>
                                        Cetak menu ini
                                    </button>

                                    <!-- BADGE STATUS BAYAR -->
                                    <span class="inline-block px-2 py-1 rounded-full text-xs font-bold border {{ $paymentBadgeColors[$order->status_bayar] }}">
                                        {{ $paymentLabels[$order->status_bayar] }}
                                    </span>
                                </div>
                            </div>
                            
                            <!-- Order Items -->
                            <div class="space-y-1">
                                @foreach($order->orderItems as $item)
                                <div class="flex justify-between items-center p-2 bg-white rounded border border-blue-100">
                                    <div class="flex-1">
                                        <h6 class="font-semibold text-gray-800 text-sm">{{ $item->menu->name }}</h6>
                                        <p class="text-gray-600 text-xs">{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                                        @if($item->notes)
                                        <p class="text-xs text-orange-600 mt-1"><i class="fas fa-sticky-note mr-1"></i>{{ $item->notes }}</p>
                                        @endif
                                    </div>
                                    <div class="font-bold text-gray-600 text-sm">
                                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            
                            <!-- Total per pesanan -->
                            <div class="flex justify-between items-center p-2.5 bg-blue-100 rounded-lg border border-blue-300 mt-3">
                                <span class="font-semibold text-gray-800 text-sm">Harga:</span>
                                <span class="font-bold text-blue-700 text-sm">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Riwayat Pesanan - Semua pesanan kecuali yang terbaru -->
                @if($otherOrders->count() > 0)
                <div class="border-t pt-4 mt-4">
                    <h4 class="text-base font-bold text-gray-800 mb-2.5 flex items-center">
                        <i class="fas fa-history text-purple-600 mr-2"></i>
                        Pesanan sebelumnya
                    </h4>
                    <div class="space-y-3">
                        @foreach($otherOrders as $historyOrder)
                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-3 hover:bg-white transition duration-200">
                            <div class="flex justify-between items-center mb-2">
                                <div class="flex items-center space-x-2">
                                    <span class="text-xs font-semibold text-gray-700">
                                        Pesanan #{{ $historyOrder->id }} - {{ $historyOrder->created_at->format('d/m/Y H:i') }}
                                    </span>
                                    <!-- Badge Status Pesanan -->
                                    <span class="inline-block px-2 py-1 rounded-full text-xs font-bold border {{ $orderStatusBadgeColors[$historyOrder->status_pesanan] }}">
                                        {{ $orderStatusLabels[$historyOrder->status_pesanan] }}
                                    </span>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <!-- Tombol Ubah Status Pesanan -->
                                    @if($historyOrder->status_pesanan == 'menunggu')
                                        <button onclick="updateSingleOrderStatus({{ $historyOrder->id }}, 'selesai')" 
                                                class="bg-green-500 text-white px-2 py-1 rounded-lg hover:bg-green-600 transition duration-300 text-xs font-semibold flex items-center">
                                            <i class="fas fa-check-circle mr-1 text-xs"></i>
                                            Ubah menjadi selesai
                                        </button>
                                    @else
                                        <button onclick="updateSingleOrderStatus({{ $historyOrder->id }}, 'menunggu')" 
                                                class="bg-yellow-500 text-white px-2 py-1 rounded-lg hover:bg-yellow-600 transition duration-300 text-xs font-semibold flex items-center">
                                            <i class="fas fa-clock mr-1 text-xs"></i>
                                            Kembali ke default
                                        </button>
                                    @endif

                                    <!-- TOMBOL CETAK STRUK DAPUR - SELALU AKTIF MESKIPUN BELUM BAYAR -->
                                    <button onclick="printKitchenReceipt({{ $historyOrder->id }})" 
                                            class="bg-purple-500 text-white px-2 py-1 rounded-lg hover:bg-purple-600 transition duration-300 text-xs font-semibold flex items-center">
                                        <i class="fas fa-receipt mr-1 text-xs"></i>
                                        Cetak menu ini
                                    </button>


                                    <!-- BADGE STATUS BAYAR -->
                                    <span class="inline-block px-2 py-1 rounded-full text-xs font-bold border {{ $paymentBadgeColors[$historyOrder->status_bayar] }}">
                                        {{ $paymentLabels[$historyOrder->status_bayar] }}
                                    </span>
                                </div>
                            </div>
                            
                            <!-- Order Items -->
                            <div class="space-y-1">
                                @foreach($historyOrder->orderItems as $item)
                                <div class="flex justify-between items-center p-2 bg-white rounded border border-gray-100">
                                    <div class="flex-1">
                                        <h6 class="font-semibold text-gray-800 text-sm">{{ $item->menu->name }}</h6>
                                        <p class="text-gray-600 text-xs">{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                                    </div>
                                    <div class="font-bold text-gray-600 text-sm">
                                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            
                            <!-- Total per pesanan -->
                            <div class="flex justify-between items-center p-2.5 bg-green-100 rounded-lg border border-green-300 mt-3">
                                <span class="font-semibold text-gray-800 text-sm">Harga:</span>
                                <span class="font-bold text-green-700 text-sm">Rp {{ number_format($historyOrder->total_price, 0, ',', '.') }}</span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            @else
                <!-- TAMPILAN RIWAYAT: Ketika SEMUA pesanan sudah dibayar -->
                <div class="border-t pt-4">
                    <h4 class="text-base font-bold text-gray-800 mb-2.5 flex items-center">
                        <i class="fas fa-history text-green-600 mr-2"></i>
                        Riwayat Semua Pesanan
                    </h4>
                    <p class="text-gray-600 text-xs mb-3">Semua pesanan telah dibayar</p>
                    
                    <div class="space-y-3">
                        @foreach($allOrdersHistory as $historyOrder)
                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-3 hover:bg-white-100 transition duration-200">
                            <div class="flex justify-between items-center mb-2">
                                <div class="flex items-center space-x-2">
                                    <span class="text-xs font-semibold text-gray-700">
                                        Pesanan #{{ $historyOrder->id }} - {{ $historyOrder->created_at->format('d/m/Y H:i') }}
                                    </span>
                                    <!-- Badge Status Pesanan -->
                                    <span class="inline-block px-2 py-1 rounded-full text-xs font-bold border {{ $orderStatusBadgeColors[$historyOrder->status_pesanan] }}">
                                        {{ $orderStatusLabels[$historyOrder->status_pesanan] }}
                                    </span>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <!-- Tombol Ubah Status Pesanan -->
                                    @if($historyOrder->status_pesanan == 'menunggu')
                                        <button onclick="updateSingleOrderStatus({{ $historyOrder->id }}, 'selesai')" 
                                                class="bg-green-500 text-white px-2 py-1 rounded-lg hover:bg-green-600 transition duration-300 text-xs font-semibold flex items-center">
                                            <i class="fas fa-check-circle mr-1 text-xs"></i>
                                            Ubah menjadi selesai
                                        </button>
                                    @else
                                        <button onclick="updateSingleOrderStatus({{ $historyOrder->id }}, 'menunggu')" 
                                                class="bg-yellow-500 text-white px-2 py-1 rounded-lg hover:bg-yellow-600 transition duration-300 text-xs font-semibold flex items-center">
                                            <i class="fas fa-clock mr-1 text-xs"></i>
                                            Kembali ke default
                                        </button>
                                    @endif

                                    <!-- TOMBOL CETAK STRUK DAPUR - SELALU AKTIF -->
                                    <button onclick="printKitchenReceipt({{ $historyOrder->id }})" 
                                            class="bg-purple-500 text-white px-2 py-1 rounded-lg hover:bg-purple-600 transition duration-300 text-xs font-semibold flex items-center">
                                        <i class="fas fa-receipt mr-1 text-xs"></i>
                                        Cetak menu ini
                                    </button>

                                    <!-- BADGE STATUS BAYAR -->
                                    <span class="inline-block px-2 py-1 rounded-full text-xs font-bold border {{ $paymentBadgeColors[$historyOrder->status_bayar] }}">
                                        {{ $paymentLabels[$historyOrder->status_bayar] }}
                                    </span>
                                </div>
                            </div>
                            
                            <!-- Order Items -->
                            <div class="space-y-1">
                                @foreach($historyOrder->orderItems as $item)
                                <div class="flex justify-between items-center p-2 bg-white rounded border border-green-100">
                                    <div class="flex-1">
                                        <h6 class="font-semibold text-gray-800 text-sm">{{ $item->menu->name }}</h6>
                                        <p class="text-gray-600 text-xs">{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                                    </div>
                                    <div class="font-bold text-gray-600 text-sm">
                                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            
                            <!-- Total per pesanan -->
                            <div class="flex justify-between items-center p-2.5 bg-green-200 rounded-lg border border-green-300 mt-3">
                                <span class="font-semibold text-gray-800 text-sm">Total:</span>
                                <span class="font-bold text-green-800 text-sm">Rp {{ number_format($historyOrder->total_price, 0, ',', '.') }}</span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Total Price & Payment Calculator -->
            <div class="border-t mt-4 pt-4">
                <!-- Calculate total from all unpaid orders -->
                @php
                    $totalOtherOrders = $otherOrders->where('status_bayar', 'belum_bayar')->sum('total_price');
                    $grandTotal = $order->total_price + $totalOtherOrders;
                @endphp

                @if(!$allOrdersPaid)
                <!-- Hanya tampilkan total pembayaran jika masih ada yang belum bayar -->
                <div class="flex justify-between items-center bg-gradient-to-r from-orange-50 to-red-50 rounded-lg p-3 border border-orange-200 mb-4">
                    <span class="text-base font-bold text-gray-800">
                        Total Pembayaran
                    </span>
                    <span class="text-lg font-bold text-orange-600">Rp {{ number_format($grandTotal, 0, ',', '.') }}</span>
                </div>
                @else
                <!-- Tampilkan total semua pesanan yang sudah dibayar -->
                <div class="flex justify-between items-center bg-gradient-to-r from-green-50 to-blue-50 rounded-lg p-3 border border-green-200 mb-4">
                    <span class="text-base font-bold text-gray-800">
                        Total Semua Pesanan
                    </span>
                    <span class="text-lg font-bold text-green-600">Rp {{ number_format($totalPaidOrders, 0, ',', '.') }}</span>
                </div>
                @endif

                @if(!$allOrdersPaid)
                <!-- Cash Payment Calculator - Hanya tampilkan jika ada yang belum bayar -->
                <div class="bg-white rounded-lg shadow-md p-4 border border-blue-200">
                    <div class="flex items-center mb-4">
                        <div class="bg-blue-100 rounded-lg p-2 mr-2.5">
                            <i class="fas fa-calculator text-blue-600 text-lg"></i>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-gray-800">Pembayaran Tunai</h3>
                            <p class="text-gray-600 text-xs">Hitung uang kembalian untuk semua pesanan yang belum bayar</p>
                        </div>
                    </div>

                    <!-- Amount Paid Input -->
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-1.5 text-xs">Uang Diterima:</label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500 font-bold text-xs">Rp</span>
                            <input type="number" 
                                   id="amount_paid" 
                                   name="amount_paid" 
                                   placeholder="Masukkan jumlah uang"
                                   class="w-full pl-9 pr-3 py-2 text-sm border-2 border-gray-200 rounded-lg focus:border-blue-500 focus:outline-none transition duration-300 font-semibold"
                                   min="0"
                                   value=""
                                   oninput="calculateChange()">
                        </div>
                    </div>

                    <!-- Change Result -->
                    <div id="change_result" class="hidden mb-4">
                        <label class="block text-gray-700 font-bold mb-1.5 text-xs">Uang Kembalian:</label>
                        <div id="change_amount" class="bg-green-50 border-2 border-green-300 rounded-lg p-2.5 text-center">
                            <span class="text-lg font-bold text-green-600">Rp 0</span>
                        </div>
                    </div>

                    <!-- Insufficient Payment Warning -->
                    <div id="insufficient_warning" class="hidden mb-4">
                        <div class="bg-red-50 border border-red-200 rounded-lg p-2.5 text-center">
                            <i class="fas fa-exclamation-triangle text-red-500 mr-1.5 text-xs"></i>
                            <span class="text-red-600 font-semibold text-xs">Uang tidak cukup!</span>
                        </div>
                    </div>

                    <!-- Print Receipt Button -->
                    <div>
                        <button onclick="printReceipt()" 
                                class="w-full bg-blue-600 text-white px-3 py-2 rounded-lg hover:bg-blue-700 transition duration-300 font-semibold flex items-center justify-center text-xs">
                            <i class="fas fa-receipt mr-1.5"></i> 
                            @if($otherOrders->where('status_bayar', 'belum_bayar')->count() > 0)
                                Cetak Struk & Bayar Semua Pesanan
                            @else
                                Cetak Struk & Tandai Sudah Bayar
                            @endif
                        </button>
                    </div>
                </div>
                @endif

                <!-- Reset Payment Section -->
                @if($allOrdersPaid || $hasPaidOtherOrders)
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 text-center mt-4">    
                    <p class="text-yellow-700 font-semibold text-sm mb-2">
                        @if($allOrdersPaid)                                                        
                        @elseif($order->status_bayar == 'sudah_bayar' && $hasPaidOtherOrders)
                            Pesanan ini dan {{ $paidOtherOrders->count() }} pesanan lain dari <strong>{{ $order->customer_name ?? 'Tamu' }}</strong> sudah dibayar.
                        @elseif($order->status_bayar == 'sudah_bayar')
                            Pesanan ini dari <strong>{{ $order->customer_name ?? 'Tamu' }}</strong> sudah dibayar.        
                        @endif
                    </p>
                    <div class="flex gap-2 mt-2 justify-center">
                        <button onclick="resetPayment()" 
                                class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition duration-300 font-semibold flex items-center justify-center text-xs">
                            <i class="fas fa-undo mr-1.5"></i> Reset Pembayaran ini
                        </button>
                    </div>
                    <p class="text-yellow-600 text-xs mt-2">Hanya mereset pesanan dari pelanggan ini</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
    // Function untuk cetak struk dapur (bisa dilakukan meskipun belum bayar)
    function printKitchenReceipt(orderId) {
        // Show loading
        showNotification('Mempersiapkan struk dapur...', 'info');
        
        // Fetch data pesanan untuk struk dapur
        fetch(`/admin/orders/${orderId}/kitchen-receipt-data`)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    printKitchenReceiptForOrder(data.order);
                } else {
                    throw new Error(data.message || 'Gagal mengambil data struk');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Terjadi kesalahan: ' + error.message, 'error');
            });
    }

    // Function untuk mencetak struk dapur - VERSI SIMPLE UNTUK DAPUR
    function printKitchenReceiptForOrder(order) {
        const receiptContent = `
            <div class="receipt-print bg-white p-4 max-w-sm mx-auto font-mono text-sm">
                <div class="text-center mb-3">
                    <h2 class="text-lg font-bold">MB BAKERY & COFFEE</h2>
                    <p class="text-xs font-semibold">STRUK DAPUR - MEJA ${order.table.table_number}</p>
                    <p class="text-xs">${new Date().toLocaleDateString('id-ID')} ${new Date().toLocaleTimeString('id-ID')}</p>
                </div>
                
                <!-- Informasi Pelanggan -->
                <div class="border-b border-dashed border-gray-400 mb-2 pb-1">
                    <div class="text-xs">
                        <span class="font-semibold">Pelanggan:</span> ${order.customer_name || 'Tamu'}
                    </div>
                    <div class="text-xs">
                        <span class="font-semibold">Pesanan #:</span> ${order.id}
                    </div>
                    ${order.notes ? `
                    <div class="text-xs mt-1 bg-yellow-50 p-1 rounded">
                        <span class="font-semibold">Catatan:</span> ${order.notes}
                    </div>
                    ` : ''}
                </div>
                
                <!-- Daftar Menu untuk Dapur -->
                <div class="mb-2">
                    <div class="text-xs font-semibold mb-1 bg-gray-100 p-1 text-center">
                        DAFTAR PESANAN
                    </div>
                    ${order.order_items.map(item => `
                        <div class="border-b border-dashed border-gray-200 pb-1 mb-1">
                            <div class="flex justify-between text-xs mb-0.5">
                                <span class="font-semibold">${item.quantity}x ${item.menu.name}</span>                                
                            </div>
                            ${item.notes ? `
                            <div class="text-xs text-red-600 mb-0.5 font-semibold bg-red-50 p-1 rounded">
                                📝 Catatan: ${item.notes}
                            </div>
                            ` : ''}
                        </div>
                    `).join('')}
                </div>
                
                <div class="text-center text-xs mt-3 border-t border-dashed border-gray-400 pt-2">
                    <p class="font-semibold">--- UNTUK DAPUR ---</p>
                    <p>MB BAKERY & COFFEE</p>                    
                </div>
            </div>
        `;

        const printWindow = window.open('', '_blank');
        printWindow.document.write(`
            <!DOCTYPE html>
            <html>
            <head>
                <title>Struk Dapur - MB Bakery & Coffee</title>
                <style>
                    body { 
                        font-family: 'Courier New', monospace; 
                        margin: 0; 
                        padding: 15px;
                        background: white;
                        font-size: 12px;
                    }
                    @media print {
                        body { margin: 0; padding: 10px; }
                        .receipt-print { width: 80mm; margin: 0 auto; }
                        @page { margin: 0; }
                    }
                    .receipt-print {
                        max-width: 80mm;
                        margin: 0 auto;
                    }
                </style>
            </head>
            <body>
                ${receiptContent}
                <script>
                    window.onload = function() {
                        window.print();
                        setTimeout(function() { 
                            window.close(); 
                        }, 500);
                    }
                <\/script>
            </body>
            </html>
        `);
        printWindow.document.close();
        
        showNotification('Struk dapur berhasil dicetak!', 'success');
    }

    // Function untuk cetak struk pembayaran individual (hanya untuk yang sudah bayar)
    function printSingleReceipt(orderId) {
        // Show loading
        showNotification('Mempersiapkan struk pembayaran...', 'info');
        
        // Fetch data pesanan
        fetch(`/admin/orders/${orderId}/receipt-data`)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    printReceiptForOrder(data.order);
                } else {
                    throw new Error(data.message || 'Gagal mengambil data struk');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Terjadi kesalahan: ' + error.message, 'error');
            });
    }

    // Function untuk mencetak struk pembayaran
    function printReceiptForOrder(order) {
        const receiptContent = `
            <div class="receipt-print bg-white p-4 max-w-sm mx-auto font-mono text-sm">
                <div class="text-center mb-3">
                    <h2 class="text-lg font-bold">MB BAKERY & COFFEE</h2>
                    <p class="text-xs">STRUK PEMBAYARAN</p>
                    <p class="text-xs font-semibold text-green-600">MEJA ${order.table.table_number}</p>
                    <p class="text-xs">${new Date().toLocaleDateString('id-ID')} ${new Date().toLocaleTimeString('id-ID')}</p>
                </div>
                
                <div class="border-b border-dashed border-gray-400 mb-2 pb-1">
                    <div class="text-xs">
                        <span class="font-semibold">Pelanggan:</span> ${order.customer_name || 'Tamu'}
                    </div>
                    <div class="text-xs">
                        <span class="font-semibold">Pesanan #:</span> ${order.id}
                    </div>
                    <div class="text-xs">
                        <span class="font-semibold">Kasir:</span> Admin
                    </div>
                </div>
                
                <div class="mb-2">
                    <div class="text-xs font-semibold mb-1 bg-gray-100 p-1 text-center">
                        DAFTAR PESANAN
                    </div>
                    ${order.order_items.map(item => `
                        <div class="flex justify-between text-xs mb-1">
                            <span class="truncate mr-2">${item.menu.name}</span>
                            <span class="whitespace-nowrap">${item.quantity} x ${formatCurrency(item.price)}</span>
                        </div>
                        <div class="flex justify-between text-xs mb-1">
                            <span></span>
                            <span>Rp ${formatCurrency(item.subtotal)}</span>
                        </div>
                    `).join('')}
                </div>
                
                <div class="border-t border-dashed border-gray-400 pt-2 mb-2">
                    <div class="flex justify-between font-semibold text-sm mb-1">
                        <span>TOTAL:</span>
                        <span>Rp ${formatCurrency(order.total_price)}</span>
                    </div>
                </div>
                
                <div class="text-center text-xs mt-3 border-t border-dashed border-gray-400 pt-2">
                    <p class="font-semibold">Terima kasih atas kunjungan Anda!</p>
                    <p>*** MB BAKERY & COFFEE ***</p>
                </div>
            </div>
        `;

        const printWindow = window.open('', '_blank');
        printWindow.document.write(`
            <!DOCTYPE html>
            <html>
            <head>
                <title>Struk Pembayaran - MB Bakery & Coffee</title>
                <style>
                    body { 
                        font-family: 'Courier New', monospace; 
                        margin: 0; 
                        padding: 15px;
                        background: white;
                        font-size: 12px;
                    }
                    @media print {
                        body { margin: 0; padding: 10px; }
                        .receipt-print { width: 80mm; margin: 0 auto; }
                    }
                </style>
            </head>
            <body>
                ${receiptContent}
                <script>
                    window.onload = function() {
                        window.print();
                        setTimeout(function() { 
                            window.close(); 
                        }, 500);
                    }
                <\/script>
            </body>
            </html>
        `);
        printWindow.document.close();
        
        showNotification('Struk pembayaran berhasil dicetak!', 'success');
    }

    // Function untuk update status pesanan individual
    function updateSingleOrderStatus(orderId, newStatus) {
        if (!confirm('Apakah Anda yakin ingin mengubah status pesanan #' + orderId + '?')) {
            return;
        }

        const button = event.target;
        const originalText = button.innerHTML;
        
        button.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i>';
        button.disabled = true;

        fetch(`/admin/orders/${orderId}/update-order-status`, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                status_pesanan: newStatus
            })
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok: ' + response.statusText);
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                showNotification('Status pesanan #' + orderId + ' berhasil diperbarui!', 'success');
                // Reload page setelah 1.5 detik untuk melihat perubahan
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            } else {
                throw new Error(data.message || 'Unknown error occurred');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Terjadi kesalahan: ' + error.message, 'error');
            button.innerHTML = originalText;
            button.disabled = false;
        });
    }

    function calculateChange() {
        const totalPrice = {{ $grandTotal }};
        const amountPaid = parseInt(document.getElementById('amount_paid').value) || 0;
        
        const changeResult = document.getElementById('change_result');
        const insufficientWarning = document.getElementById('insufficient_warning');
        const changeAmount = document.getElementById('change_amount');

        changeResult.classList.add('hidden');
        insufficientWarning.classList.add('hidden');

        if (amountPaid > 0) {
            if (amountPaid >= totalPrice) {
                const change = amountPaid - totalPrice;
                changeAmount.innerHTML = `<span class="text-lg font-bold text-green-600">Rp ${formatCurrency(change)}</span>`;
                changeResult.classList.remove('hidden');
            } else {
                insufficientWarning.classList.remove('hidden');
            }
        }
    }

    function formatCurrency(amount) {
        return amount.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    function printReceipt() {
        // Validasi pembayaran dulu sebelum cetak struk
        const amountPaidInput = document.getElementById('amount_paid');
        const amountPaid = amountPaidInput ? parseInt(amountPaidInput.value) || 0 : 0;
        const totalPrice = {{ $grandTotal }};
        
        if (amountPaid < totalPrice) {
            alert('Uang tidak cukup! Silakan masukkan jumlah yang lebih besar.');
            if (amountPaidInput) {
                amountPaidInput.focus();
            }
            return false;
        }

        // Update payment status terlebih dahulu, baru cetak struk setelah semua status berubah
        updatePaymentStatus(amountPaid);
    }

    function updatePaymentStatus(amountPaid) {
        const printButton = document.querySelector('button[onclick="printReceipt()"]');
        if (printButton) {
            const originalText = printButton.innerHTML;
            printButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-1.5"></i> Memproses...';
            printButton.disabled = true;
        }

        // Update current order payment status
        fetch('{{ route("admin.orders.update-payment-status", $order) }}', {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                status_bayar: 'sudah_bayar'
            })
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok: ' + response.statusText);
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                // Update all unpaid orders payment status
                updateAllUnpaidOrders(amountPaid);
            } else {
                throw new Error(data.message || 'Unknown error occurred');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Terjadi kesalahan: ' + error.message, 'error');
            if (printButton) {
                printButton.innerHTML = originalText;
                printButton.disabled = false;
            }
        });
        
        return true;
    }

    function updateAllUnpaidOrders(amountPaid) {
        const unpaidOrderIds = @json($otherOrders->where('status_bayar', 'belum_bayar')->pluck('id'));
        
        if (unpaidOrderIds.length === 0) {
            completePaymentProcess(amountPaid);
            return;
        }

        const updatePromises = unpaidOrderIds.map(orderId => 
            fetch(`{{ route('admin.orders.update-payment-status', ':orderId') }}`.replace(':orderId', orderId), {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    status_bayar: 'sudah_bayar'
                })
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok: ' + response.statusText);
                }
                return response.json();
            })
        );

        Promise.all(updatePromises)
        .then(results => {
            const allSuccess = results.every(result => result.success);
            if (allSuccess) {
                completePaymentProcess(amountPaid);
            } else {
                throw new Error('Gagal memperbarui beberapa pesanan');
            }
        })
        .catch(error => {
            console.error('Error updating unpaid orders:', error);
            showNotification('Terjadi kesalahan saat memperbarui pesanan: ' + error.message, 'error');
        });
    }

    function completePaymentProcess(amountPaid) {
        updatePaymentStatusDisplay();
        showNotification('Semua pesanan berhasil dibayar! Struk telah dicetak.');
        
        // CETAK STRUK SETELAH SEMUA STATUS SUDAH BERUBAH
        setTimeout(() => {
            printReceiptContent(amountPaid);
            // Reload page after printing to reflect changes
            setTimeout(() => {
                window.location.reload();
            }, 2000);
        }, 1000);
    }

    function updatePaymentStatusDisplay() {
        // Update payment status badge
        const statusElement = document.querySelector('.bg-orange-50 .text-sm');
        if (statusElement) {
            statusElement.textContent = 'Sudah Bayar';
            statusElement.classList.remove('text-red-600');
            statusElement.classList.add('text-green-600');
        }
        
        const paymentBadge = document.querySelector('.bg-orange-50');
        if (paymentBadge) {
            paymentBadge.classList.remove('bg-orange-50', 'border-orange-200');
            paymentBadge.classList.add('bg-green-50', 'border-green-200');
        }
    }

    function resetPayment() {
    if (!confirm('Apakah Anda yakin ingin mereset pembayaran untuk pelanggan {{ $order->customer_name ?? "Tamu" }}?')) {
        return;
    }

    const resetButton = document.querySelector('button[onclick="resetPayment()"]');
    const originalText = resetButton.innerHTML;
    resetButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-1.5"></i> Memproses...';
    resetButton.disabled = true;

    // Reset hanya pesanan pelanggan ini
    fetch('{{ route("admin.orders.reset-payment", $order) }}', {
        method: 'PATCH',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok: ' + response.statusText);
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            showNotification(data.message, 'success');
            setTimeout(() => {
                window.location.reload();
            }, 1500);
        } else {
            throw new Error(data.message || 'Unknown error occurred');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Terjadi kesalahan: ' + error.message, 'error');
        resetButton.innerHTML = originalText;
        resetButton.disabled = false;
    });
}

    function printReceiptContent(amountPaid = null) {
        // Kumpulkan SEMUA pesanan yang SUDAH BAYAR (untuk cetak ulang)
        const paidOrders = [];
        
        // Cek apakah pesanan saat ini sudah bayar
        const isCurrentPaid = @json($order->status_bayar) === 'sudah_bayar';
        
        // Jika ini cetak ulang (amountPaid = null), ambil SEMUA pesanan yang sudah bayar
        if (amountPaid === null) {
            // Ambil pesanan saat ini jika sudah bayar
            if (isCurrentPaid) {
                paidOrders.push({
                    id: {{ $order->id }},
                    items: @json($order->orderItems),
                    total_price: {{ $order->total_price }},
                    created_at: '{{ $order->created_at->format('d/m/Y H:i') }}',
                    is_current: true
                });
            }
            
            // Tambahkan pesanan lain yang SUDAH bayar
            @foreach($otherOrders->where('status_bayar', 'sudah_bayar') as $paidOrder)
                paidOrders.push({
                    id: {{ $paidOrder->id }},
                    items: @json($paidOrder->orderItems),
                    total_price: {{ $paidOrder->total_price }},
                    created_at: '{{ $paidOrder->created_at->format('d/m/Y H:i') }}',
                    is_current: false
                });
            @endforeach
        } else {
            // Jika ini pembayaran baru, ambil pesanan yang BARU SAJA dibayar
            // Tambahkan pesanan saat ini (sudah pasti sudah bayar karena baru di-update)
            paidOrders.push({
                id: {{ $order->id }},
                items: @json($order->orderItems),
                total_price: {{ $order->total_price }},
                created_at: '{{ $order->created_at->format('d/m/Y H:i') }}',
                is_current: true
            });
            
            // Tambahkan pesanan lain yang BELUM bayar sebelumnya (sekarang sudah bayar)
            @foreach($otherOrders->where('status_bayar', 'belum_bayar') as $unpaidOrder)
                paidOrders.push({
                    id: {{ $unpaidOrder->id }},
                    items: @json($unpaidOrder->orderItems),
                    total_price: {{ $unpaidOrder->total_price }},
                    created_at: '{{ $unpaidOrder->created_at->format('d/m/Y H:i') }}',
                    is_current: false
                });
            @endforeach
        }
        
        // Validasi: jika tidak ada pesanan yang sudah bayar
        if (paidOrders.length === 0) {
            alert('Tidak ada pesanan yang sudah dibayar untuk dicetak!');
            return;
        }
        
        // Hitung total HANYA dari pesanan yang sudah bayar
        const totalPrice = paidOrders.reduce((sum, order) => sum + order.total_price, 0);
        
        // Gunakan amountPaid yang diberikan, atau default ke totalPrice (untuk cetak ulang)
        const cashReceived = amountPaid || totalPrice;
        const change = cashReceived - totalPrice;
        
        const receiptContent = `
            <div class="receipt-print bg-white p-4 max-w-sm mx-auto font-mono text-sm">
                <div class="text-center mb-3">
                    <h2 class="text-lg font-bold">MB BAKERY & COFFEE</h2>
                    <p class="text-xs">STRUK PEMBAYARAN</p>
                    <p class="text-xs font-semibold text-green-600">MEJA {{ $order->table->table_number }}</p>
                </div>
                
                <div class="border-b border-dashed border-gray-400 mb-2 pb-1">
                    <div class="flex justify-between text-xs">
                        <span>Tanggal:</span>
                        <span>${new Date().toLocaleDateString('id-ID')} ${new Date().toLocaleTimeString('id-ID')}</span>
                    </div>
                    <div class="flex justify-between text-xs">
                        <span>Meja:</span>
                        <span>{{ $order->table->table_number }}</span>
                    </div>
                    <div class="flex justify-between text-xs">
                        <span>Kasir:</span>
                        <span>Admin</span>
                    </div>
                </div>
                
                <!-- Daftar pesanan yang sudah dibayar -->
                ${paidOrders.map((order, index) => `
                    <div class="mb-2 ${index > 0 ? 'border-t border-dashed border-gray-300 pt-2' : ''}">
                        <div class="text-xs font-semibold mb-1 bg-gray-100 p-1">
                            Pesanan #${order.id} - ${order.created_at}
                        </div>
                        ${order.items.map(item => `
                            <div class="flex justify-between text-xs mb-1">
                                <span class="truncate mr-2">${item.menu.name}</span>
                                <span class="whitespace-nowrap">${item.quantity} x ${formatCurrency(item.price)}</span>
                            </div>
                            <div class="flex justify-between text-xs mb-1">
                                <span></span>
                                <span>Rp ${formatCurrency(item.subtotal)}</span>
                            </div>
                        `).join('')}
                    </div>
                `).join('')}
                
                <div class="border-t border-dashed border-gray-400 pt-2 mb-2">
                    <div class="flex justify-between font-semibold text-sm mb-1">
                        <span>TOTAL:</span>
                        <span>Rp ${formatCurrency(totalPrice)}</span>
                    </div>
                    <div class="flex justify-between text-xs mb-1">
                        <span>Tunai:</span>
                        <span>Rp ${formatCurrency(cashReceived)}</span>
                    </div>
                    <div class="flex justify-between font-semibold text-sm border-t border-dashed border-gray-300 pt-1">
                        <span>KEMBALI:</span>
                        <span class="text-green-600">Rp ${formatCurrency(change)}</span>
                    </div>
                </div>
                
                <div class="text-center text-xs mt-3 border-t border-dashed border-gray-400 pt-2">
                    <p class="font-semibold">Terima kasih atas kunjungan Anda!</p>
                    <p>Selamat menikmati hidangan</p>
                    <p class="mt-2">*** MB BAKERY & COFFEE ***</p>
                </div>
            </div>
        `;

        const printWindow = window.open('', '_blank');
        printWindow.document.write(`
            <!DOCTYPE html>
            <html>
            <head>
                <title>Struk Pembayaran - MB Bakery & Coffee</title>
                <style>
                    body { 
                        font-family: 'Courier New', monospace; 
                        margin: 0; 
                        padding: 15px;
                        background: white;
                        font-size: 12px;
                    }
                    @media print {
                        body { margin: 0; padding: 10px; }
                        .receipt-print { width: 80mm; margin: 0 auto; }
                    }
                </style>
            </head>
            <body>
                ${receiptContent}
                <script>
                    window.onload = function() {
                        window.print();
                        setTimeout(function() { 
                            window.close(); 
                        }, 500);
                    }
                <\/script>
            </body>
            </html>
        `);
        printWindow.document.close();
    }

    function showNotification(message, type = 'info') {
        const existingNotifications = document.querySelectorAll('.fixed.top-4.right-4');
        existingNotifications.forEach(notification => notification.remove());

        const notification = document.createElement('div');
        notification.className = `fixed top-4 right-4 p-3 rounded-lg shadow-lg z-50 text-sm ${
            type === 'success' ? 'bg-green-500 text-white' : 
            type === 'error' ? 'bg-red-500 text-white' : 
            'bg-blue-500 text-white'
        }`;
        notification.innerHTML = `
            <div class="flex items-center">
                <i class="fas ${
                    type === 'success' ? 'fa-check-circle' : 
                    type === 'error' ? 'fa-exclamation-triangle' : 
                    'fa-info-circle'
                } mr-2"></i>
                <span>${message}</span>
            </div>
        `;
        
        document.body.appendChild(notification);
        setTimeout(() => { 
            if (notification.parentNode) {
                notification.remove(); 
            }
        }, 3000);
    }

    // Initialize event listeners
    document.addEventListener('DOMContentLoaded', function() {
        const amountPaidInput = document.getElementById('amount_paid');
        if (amountPaidInput) {
            amountPaidInput.addEventListener('input', calculateChange);
            amountPaidInput.addEventListener('click', function() { this.select(); });
            amountPaidInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    calculateChange();
                    printReceipt();
                }
            });
            
            // Auto-focus on amount paid input
            setTimeout(() => {
                amountPaidInput.focus();
            }, 500);
        }
    });
</script>
@endsection