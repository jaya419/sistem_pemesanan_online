@extends('layouts.admin')

@section('title', 'Kelola Pesanan')
@section('page-title', 'Kelola Pesanan')

@section('content')
<div class="mb-4 bg-gradient-to-r from-blue-600 to-purple-600 rounded-xl shadow-md p-5">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-xl font-bold text-white mb-1 flex items-center">
                <i class="fas fa-shopping-bag mr-2"></i>
                Kelola Daftar Pesanan Pelanggan
            </h1>
            <p class="text-blue-100 text-xs">Kelola dan pantau semua pesanan yang sedang aktif</p>
        </div>
    </div>
</div>

<!-- Notifikasi -->
@if(session('success'))
<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4">
    {{ session('success') }}
</div>
@endif

<!-- Stats Overview -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-3 mb-4">
    <div class="bg-gradient-to-br from-red-500 to-red-600 rounded-lg p-3 text-white shadow-md">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-red-100 text-xs font-semibold mb-0.5">Belum Bayar</p>
                <p class="text-2xl font-bold">
                    @php
                        $totalUnpaid = 0;
                        foreach($paginatedOrders as $order) {
                            $totalUnpaid += $order->unpaid_count ?? ($order->status_bayar == 'belum_bayar' ? 1 : 0);
                        }
                    @endphp
                    {{ $totalUnpaid }}
                </p>
            </div>
            <div class="bg-white bg-opacity-20 rounded-lg p-2">
                <i class="fas fa-credit-card text-base"></i>
            </div>
        </div>
    </div>

    <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-lg p-3 text-white shadow-md">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-green-100 text-xs font-semibold mb-0.5">Sudah Bayar</p>
                <p class="text-2xl font-bold">
                    @php
                        $totalPaid = 0;
                        foreach($paginatedOrders as $order) {
                            $totalPaid += $order->paid_count ?? ($order->status_bayar == 'sudah_bayar' ? 1 : 0);
                        }
                    @endphp
                    {{ $totalPaid }}
                </p>
            </div>
            <div class="bg-white bg-opacity-20 rounded-lg p-2">
                <i class="fas fa-check-circle text-base"></i>
            </div>
        </div>
    </div>

    <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg p-3 text-white shadow-md">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-purple-100 text-xs font-semibold mb-0.5">Total Pendapatan</p>
                <p class="text-2xl font-bold">
                    @php
                        $totalRevenue = App\Models\Order::where('status_bayar', 'sudah_bayar')->sum('total_price');
                    @endphp
                    Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                </p>
            </div>
            <div class="bg-white bg-opacity-20 rounded-lg p-2">
                <i class="fas fa-money-bill-wave text-base"></i>
            </div>
        </div>
    </div>
</div>

<!-- Filter Section -->
<div class="bg-white rounded-xl shadow-md p-3 mb-4 border border-gray-200">
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-3">
        <form method="GET" class="flex flex-col sm:flex-row gap-2 items-center">
            <label class="font-bold text-gray-700 text-xs">Filter:</label>
            
            <!-- Filter Status Bayar -->
            <select name="status_bayar" class="flex-1 sm:flex-none px-3 py-1.5 text-xs border-2 border-gray-200 rounded-lg focus:border-blue-500 focus:outline-none transition duration-300" onchange="this.form.submit()">
                <option value="">Semua Status Bayar</option>
                <option value="belum_bayar" {{ request('status_bayar') == 'belum_bayar' ? 'selected' : '' }}>Belum Bayar</option>
                <option value="sudah_bayar" {{ request('status_bayar') == 'sudah_bayar' ? 'selected' : '' }}>Sudah Bayar</option>
            </select>

            <!-- Filter Status Pesanan -->
            <select name="status_pesanan" class="flex-1 sm:flex-none px-3 py-1.5 text-xs border-2 border-gray-200 rounded-lg focus:border-blue-500 focus:outline-none transition duration-300" onchange="this.form.submit()">
                <option value="">Semua Status Pesanan</option>
                <option value="menunggu" {{ request('status_pesanan') == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                <option value="selesai" {{ request('status_pesanan') == 'selesai' ? 'selected' : '' }}>Selesai</option>
            </select>
            
            <!-- Reset Filter -->
            @if(request('status_bayar') || request('status_pesanan'))
            <a href="{{ route('admin.orders.index') }}" class="bg-gray-300 text-gray-700 px-3 py-1.5 rounded-lg text-xs font-semibold hover:bg-gray-400 transition duration-300 inline-flex items-center">
                <i class="fas fa-times mr-1"></i> Reset Filter
            </a>
            @endif
        </form>

        <div class="flex gap-2">
            <!-- Tombol Reset Hari Ini -->
            <button onclick="showResetModal()" 
                    class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-lg text-xs font-semibold transition duration-300 inline-flex items-center shadow-md">
                <i class="fas fa-sync-alt mr-2"></i> Reset daftar hari ini
            </button>

            <!-- Tombol Download Excel Hari Ini -->
            <a href="{{ route('admin.orders.export-today') }}" 
               onclick="return checkTodayExport()"
               class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-xs font-semibold transition duration-300 inline-flex items-center shadow-md">
                <i class="fas fa-download mr-2"></i> Expor data ke excel
            </a>
        </div>
    </div>

    <!-- Active Filters Display -->
    @if(request('status_bayar') || request('status_pesanan'))
    <div class="mt-2 flex flex-wrap gap-1">
        @if(request('status_bayar'))
        <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full inline-flex items-center">
            Bayar: {{ request('status_bayar') == 'belum_bayar' ? 'Belum Bayar' : 'Sudah Bayar' }}
        </span>
        @endif
        @if(request('status_pesanan'))
        <span class="bg-purple-100 text-purple-800 text-xs px-2 py-1 rounded-full inline-flex items-center">
            Pesanan: {{ request('status_pesanan') == 'menunggu' ? 'Menunggu' : 'Selesai' }}
        </span>
        @endif
    </div>
    @endif
</div>

<!-- Orders Table -->
<div class="bg-white rounded-xl shadow-md overflow-hidden border border-gray-200">
    <div class="overflow-x-auto">
        <table class="min-w-full">
            <thead class="bg-blue-50">
                <tr>
                    <th class="px-4 py-2.5 text-left text-xs font-semibold text-blue-800 uppercase tracking-wider">Nomor Meja</th>
                    <th class="px-4 py-2.5 text-left text-xs font-semibold text-blue-800 uppercase tracking-wider">Pelanggan</th>
                    <th class="px-4 py-2.5 text-left text-xs font-semibold text-blue-800 uppercase tracking-wider">Total</th>
                    <th class="px-4 py-2.5 text-left text-xs font-semibold text-blue-800 uppercase tracking-wider">Status Bayar</th>
                    <th class="px-4 py-2.5 text-left text-xs font-semibold text-blue-800 uppercase tracking-wider">Status Pesanan</th>
                    <th class="px-4 py-2.5 text-left text-xs font-semibold text-blue-800 uppercase tracking-wider">Waktu Pesan</th>
                    <th class="px-4 py-2.5 text-left text-xs font-semibold text-blue-800 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($paginatedOrders as $order)
                <tr class="hover:bg-blue-50 transition duration-200">
                    <td class="px-4 py-3 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="bg-blue-100 rounded-lg p-1.5 mr-2">
                                <i class="fas fa-table text-blue-600 text-xs"></i>
                            </div>
                            <div>
                                <span class="font-semibold text-gray-700 text-sm block">Meja {{ $order->table->table_number }}</span>
                                <span class="text-xs text-gray-500">ID: {{ $order->id }}</span>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="bg-green-100 rounded-lg p-1.5 mr-2">
                                <i class="fas fa-user text-green-600 text-xs"></i>
                            </div>
                            <span class="text-gray-700 text-sm">{{ $order->customer_name ?? 'Tamu' }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <div class="text-right">
                            @if(isset($order->total_all_orders) && $order->order_count > 1)
                                <span class="font-bold text-orange-600 text-sm block">
                                    Rp {{ number_format($order->total_all_orders, 0, ',', '.') }}
                                </span>                               
                            @else
                                <span class="font-bold text-orange-600 text-sm">
                                    Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                </span>
                            @endif
                        </div>
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        @php
                            $paymentColors = [
                                'belum_bayar' => 'bg-red-100 text-red-800 border border-red-200',
                                'sudah_bayar' => 'bg-green-100 text-green-800 border border-green-200'
                            ];
                            $paymentIcons = [
                                'belum_bayar' => 'fa-times-circle',
                                'sudah_bayar' => 'fa-check-circle'
                            ];
                            $paymentLabels = [
                                'belum_bayar' => 'Belum Bayar',
                                'sudah_bayar' => 'Sudah Bayar'
                            ];
                        @endphp
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $paymentColors[$order->status_bayar] }} inline-flex items-center shadow-sm">
                            <i class="fas {{ $paymentIcons[$order->status_bayar] }} mr-1"></i>
                            {{ $paymentLabels[$order->status_bayar] }}
                        </span>
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        @php
                            $orderStatusColors = [
                                'menunggu' => 'bg-yellow-100 text-yellow-800 border border-yellow-200',
                                'selesai' => 'bg-green-100 text-green-800 border border-green-200'
                            ];
                            $orderStatusIcons = [
                                'menunggu' => 'fa-clock',
                                'selesai' => 'fa-check-circle'
                            ];
                            $orderStatusLabels = [
                                'menunggu' => 'Menunggu',
                                'selesai' => 'Selesai'
                            ];
                        @endphp
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $orderStatusColors[$order->status_pesanan] }} inline-flex items-center shadow-sm">
                            <i class="fas {{ $orderStatusIcons[$order->status_pesanan] }} mr-1"></i>
                            {{ $orderStatusLabels[$order->status_pesanan] }}
                        </span>
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <span class="text-gray-600 text-xs">
                            {{ $order->created_at->format('d/m/Y H:i') }}
                        </span>
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <div class="flex flex-col gap-1.5">
                            <a href="{{ route('admin.orders.show', $order) }}" 
                               class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition duration-200 inline-flex items-center shadow-md justify-center">
                                <i class="fas fa-eye mr-1.5"></i>Detail
                            </a>                        
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-4 py-12 text-center">
                        <div class="flex flex-col items-center justify-center">
                            <div class="bg-blue-100 rounded-full w-12 h-12 flex items-center justify-center mb-3">
                                <i class="fas fa-inbox text-blue-400 text-2xl"></i>
                            </div>
                            <p class="text-base font-semibold text-gray-500 mb-1">Tidak ada pesanan aktif</p>
                            <p class="text-xs text-gray-400">Semua pesanan sudah selesai atau coba ubah filter</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination -->
@if($paginatedOrders->hasPages())
<div class="mt-6 bg-white rounded-lg shadow-sm p-3 border border-gray-200">
    {{ $paginatedOrders->links() }}
</div>
@endif

<!-- Modal Structure -->
<div id="resetModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md transform transition-all duration-300 scale-95">
        <!-- Header -->
        <div class="bg-gradient-to-r from-orange-500 to-orange-600 p-6 rounded-t-2xl">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="bg-white bg-opacity-20 p-2 rounded-lg mr-3">
                        <i class="fas fa-exclamation-triangle text-white text-xl"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-white">Reset Data Hari Ini</h2>
                        <p class="text-orange-100 text-sm mt-1">Konfirmasi reset daftar pesanan</p>
                    </div>
                </div>
                <button onclick="closeResetModal()" class="text-white hover:text-orange-200 transition-colors">
                    <i class="fas fa-times text-lg"></i>
                </button>
            </div>
        </div>

        <!-- Content -->
        <div class="p-6">
            <div class="bg-orange-50 border border-orange-200 rounded-xl p-4 mb-4">
                <div class="flex items-start">
                    <i class="fas fa-info-circle text-orange-500 text-lg mt-0.5 mr-3"></i>
                    <div>
                        <h3 class="font-semibold text-orange-800 text-sm mb-1">PERHATIAN!</h3>
                        <p class="text-orange-700 text-xs leading-relaxed">
                            Tombol reset hanya digunakan ketika toko akan tutup. Semua data pesanan hari ini akan direset dan diekspor ke Excel terlebih dahulu.
                        </p>
                    </div>
                </div>
            </div>

            <div class="bg-gray-50 rounded-xl p-4 mb-6">
                <div class="flex items-center text-gray-600 text-sm mb-2">
                    <i class="fas fa-download text-blue-500 mr-2"></i>
                    <span>Data akan diekspor ke file Excel</span>
                </div>
                <div class="flex items-center text-gray-600 text-sm mb-2">
                    <i class="fas fa-trash text-red-500 mr-2"></i>
                    <span>Semua daftar pesanan hari ini akan dihapus</span>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex space-x-3">
                <button onclick="closeResetModal()" 
                        class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 py-3 px-4 rounded-xl font-semibold transition-all duration-200 flex items-center justify-center">
                    <i class="fas fa-times mr-2"></i>
                    Batal
                </button>
                <button onclick="proceedReset()" 
                        class="flex-1 bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 text-white py-3 px-4 rounded-xl font-semibold transition-all duration-200 flex items-center justify-center shadow-lg">
                    <i class="fas fa-sync-alt mr-2"></i>
                    Reset Sekarang
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Loading Modal -->
<div id="loadingModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md transform transition-all duration-300 scale-95">
        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-500 to-blue-600 p-6 rounded-t-2xl">
            <div class="flex items-center">
                <div class="bg-white bg-opacity-20 p-2 rounded-lg mr-3">
                    <i class="fas fa-sync-alt text-white text-xl"></i>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-white">Memproses Reset</h2>
                    <p class="text-blue-100 text-sm mt-1">Sedang mengekspor dan menghapus data</p>
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="p-6">
            <div class="flex flex-col items-center justify-center py-4">
                <!-- Loading Spinner -->
                <div class="relative mb-6">
                    <div class="w-20 h-20 border-4 border-blue-200 border-t-blue-600 rounded-full animate-spin"></div>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <i class="fas fa-sync-alt text-blue-600 text-2xl"></i>
                    </div>
                </div>
                
                <!-- Progress Bar -->
                <div class="w-full bg-gray-200 rounded-full h-2 mb-4">
                    <div id="progressBar" class="bg-blue-500 h-2 rounded-full transition-all duration-300" style="width: 0%"></div>
                </div>
                
                <p class="text-gray-600 text-sm text-center">
                    Sedang mengekspor data ke Excel dan menghapus pesanan...
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Success Modal -->
<div id="successModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md transform transition-all duration-300 scale-95">
        <!-- Header -->
        <div class="bg-gradient-to-r from-green-500 to-green-600 p-6 rounded-t-2xl">
            <div class="flex items-center">
                <div class="bg-white bg-opacity-20 p-2 rounded-lg mr-3">
                    <i class="fas fa-check-circle text-white text-xl"></i>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-white">Reset Berhasil!</h2>
                    <p class="text-green-100 text-sm mt-1">Data berhasil direset</p>
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="p-6">
            <div class="flex flex-col items-center justify-center py-4">
                <div class="bg-green-100 rounded-full p-4 mb-4">
                    <i class="fas fa-check text-green-600 text-3xl"></i>
                </div>
                
                <p id="successMessage" class="text-gray-700 text-sm text-center mb-2">
                    Data berhasil direset!
                </p>
                
                <div class="bg-green-50 border border-green-200 rounded-xl p-3 w-full mt-4">
                    <div class="flex items-center justify-center text-green-700">
                        <i class="fas fa-info-circle mr-2"></i>
                        <span class="text-sm">Halaman akan refresh otomatis...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Error Modal -->
<div id="errorModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md transform transition-all duration-300 scale-95">
        <!-- Header -->
        <div class="bg-gradient-to-r from-red-500 to-red-600 p-6 rounded-t-2xl">
            <div class="flex items-center">
                <div class="bg-white bg-opacity-20 p-2 rounded-lg mr-3">
                    <i class="fas fa-exclamation-triangle text-white text-xl"></i>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-white">Reset Gagal!</h2>
                    <p class="text-red-100 text-sm mt-1">Terjadi kesalahan</p>
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="p-6">
            <div class="flex flex-col items-center justify-center py-4">
                <div class="bg-red-100 rounded-full p-4 mb-4">
                    <i class="fas fa-times text-red-600 text-3xl"></i>
                </div>
                
                <p id="errorMessage" class="text-gray-700 text-sm text-center mb-2">
                    Terjadi kesalahan saat reset data.
                </p>
                
                <button onclick="closeErrorModal()" 
                        class="w-full bg-red-500 hover:bg-red-600 text-white py-3 px-4 rounded-xl font-semibold transition-all duration-200 flex items-center justify-center mt-4">
                    <i class="fas fa-times mr-2"></i>
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// Modal Functions
function showResetModal() {
    const modal = document.getElementById('resetModal');
    modal.classList.remove('hidden');
    setTimeout(() => {
        modal.querySelector('.bg-white').classList.remove('scale-95');
        modal.querySelector('.bg-white').classList.add('scale-100');
    }, 50);
}

function closeResetModal() {
    const modal = document.getElementById('resetModal');
    modal.querySelector('.bg-white').classList.remove('scale-100');
    modal.querySelector('.bg-white').classList.add('scale-95');
    setTimeout(() => {
        modal.classList.add('hidden');
    }, 300);
}

function showLoadingModal() {
    const modal = document.getElementById('loadingModal');
    modal.classList.remove('hidden');
    setTimeout(() => {
        modal.querySelector('.bg-white').classList.remove('scale-95');
        modal.querySelector('.bg-white').classList.add('scale-100');
    }, 50);

    // Animate progress bar
    const progressBar = document.getElementById('progressBar');
    let progress = 0;
    const interval = setInterval(() => {
        progress += Math.random() * 10;
        if (progress > 85) progress = 85;
        progressBar.style.width = progress + '%';
    }, 200);
    
    window.progressInterval = interval;
}

function closeLoadingModal() {
    const modal = document.getElementById('loadingModal');
    modal.querySelector('.bg-white').classList.remove('scale-100');
    modal.querySelector('.bg-white').classList.add('scale-95');
    setTimeout(() => {
        modal.classList.add('hidden');
    }, 300);
    clearInterval(window.progressInterval);
}

function showSuccessModal(message) {
    const modal = document.getElementById('successModal');
    document.getElementById('successMessage').textContent = message;
    modal.classList.remove('hidden');
    setTimeout(() => {
        modal.querySelector('.bg-white').classList.remove('scale-95');
        modal.querySelector('.bg-white').classList.add('scale-100');
    }, 50);
}

function closeSuccessModal() {
    const modal = document.getElementById('successModal');
    modal.querySelector('.bg-white').classList.remove('scale-100');
    modal.querySelector('.bg-white').classList.add('scale-95');
    setTimeout(() => {
        modal.classList.add('hidden');
    }, 300);
}

function showErrorModal(message) {
    const modal = document.getElementById('errorModal');
    document.getElementById('errorMessage').textContent = message;
    modal.classList.remove('hidden');
    setTimeout(() => {
        modal.querySelector('.bg-white').classList.remove('scale-95');
        modal.querySelector('.bg-white').classList.add('scale-100');
    }, 50);
}

function closeErrorModal() {
    const modal = document.getElementById('errorModal');
    modal.querySelector('.bg-white').classList.remove('scale-100');
    modal.querySelector('.bg-white').classList.add('scale-95');
    setTimeout(() => {
        modal.classList.add('hidden');
    }, 300);
}

// Reset Function
function proceedReset() {
    closeResetModal();
    showLoadingModal();

    fetch('{{ route("admin.orders.reset-today") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    })
    .then(response => {
        if (!response.ok) {
            return response.json().then(err => { throw new Error(err.message || 'Network response was not ok'); });
        }
        return response.json();
    })
    .then(data => {
        closeLoadingModal();
        if (data.success) {
            showSuccessModal(data.message);
            setTimeout(() => {
                window.location.reload();
            }, 3000);
        } else {
            throw new Error(data.message || 'Unknown error occurred');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        closeLoadingModal();
        showErrorModal(error.message);
    });
}

// Close modals when clicking outside
document.addEventListener('click', function(e) {
    if (e.target.id === 'resetModal') closeResetModal();
    if (e.target.id === 'loadingModal') closeLoadingModal();
    if (e.target.id === 'errorModal') closeErrorModal();
});

// Close modals with ESC key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeResetModal();
        closeErrorModal();
    }
});

// Other Functions
function checkTodayExport() {
    const link = document.querySelector('a[href="{{ route("admin.orders.export-today") }}"]');
    const originalText = link.innerHTML;
    link.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Memeriksa file...';
    return true;
}

function printKitchenReceipt(orderId) {
    showNotification('Mempersiapkan struk dapur...', 'info');
    
    fetch(`/admin/orders/${orderId}/receipt-data`, {
        headers: {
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
                    <span class="font-semibold">Meja:</span> ${order.table.table_number}
                </div>
                <div class="text-xs">
                    <span class="font-semibold">Pesanan #:</span> ${order.id}
                </div>
            </div>
            
            <!-- Daftar Menu untuk Dapur -->
            <div class="mb-2">
                <div class="text-xs font-semibold mb-1 bg-gray-100 p-1 text-center">
                    DAFTAR PESANAN - DAPUR
                </div>
                ${order.order_items.map(item => `
                    <div class="border-b border-dashed border-gray-200 pb-1 mb-1">
                        <div class="flex justify-between text-xs mb-0.5">
                            <span class="font-semibold">${item.quantity}x ${item.menu.name}</span>
                        </div>
                        ${item.notes ? `
                        <div class="text-xs text-red-600 mb-0.5 font-semibold">
                            ${item.notes}
                        </div>
                        ` : ''}
                    </div>
                `).join('')}
            </div>
            
            <div class="text-center text-xs mt-3 border-t border-dashed border-gray-400 pt-2">
                <p class="font-semibold">--- UNTUK DAPUR ---</p>
                <p>Segera proses pesanan</p>
                <p class="mt-1">***</p>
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
    }, 5000);
}
</script>
@endsection