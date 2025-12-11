@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

<!-- Welcome Section -->
<div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-xl shadow-md p-6 text-white mb-6">
    <div class="flex flex-col md:flex-row items-center justify-between">
        <div class="text-center md:text-left mb-4 md:mb-0">
            <h2 class="text-2xl font-bold mb-2">Selamat Datang di Dashboard!</h2>
            <p class="text-blue-100 text-sm">Kelola bisnis bakery dan coffee Anda dengan mudah</p>
        </div>
        <div class="flex items-center space-x-3">
            <div class="bg-white bg-opacity-20 rounded-lg p-3">
                <i class="fas fa-coffee text-2xl"></i>
            </div>
            <div class="bg-white bg-opacity-20 rounded-lg p-3">
                <i class="fas fa-bread-slice text-2xl"></i>
            </div>
        </div>
    </div>
</div>
<!-- Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    <!-- Total Orders Card -->
    <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-md p-5 text-white transform hover:scale-105 transition duration-300">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-blue-100 text-xs font-semibold uppercase mb-1">Total Pesanan</p>
                <p class="text-3xl font-bold mb-1">{{ $totalOrders }}</p>
                <div class="flex items-center text-blue-100 text-xs">
                    <i class="fas fa-chart-line mr-1.5"></i>
                    <span>Semua waktu</span>
                </div>
            </div>
            <div class="bg-white bg-opacity-20 rounded-xl p-3">
                <i class="fas fa-shopping-bag text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Unpaid Orders Card -->
    <div class="bg-gradient-to-br from-red-500 to-red-600 rounded-xl shadow-md p-5 text-white transform hover:scale-105 transition duration-300">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-red-100 text-xs font-semibold uppercase mb-1">Belum Bayar</p>
                <p class="text-3xl font-bold mb-1">{{ $unpaidOrders }}</p>
                <div class="flex items-center text-red-100 text-xs">
                    <i class="fas fa-clock mr-1.5"></i>
                    <span>Perlu pembayaran</span>
                </div>
            </div>
            <div class="bg-white bg-opacity-20 rounded-xl p-3">
                <i class="fas fa-credit-card text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Total Revenue Card -->
    <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-md p-5 text-white transform hover:scale-105 transition duration-300">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-green-100 text-xs font-semibold uppercase mb-1">Total Pendapatan</p>
                <p class="text-2xl font-bold mb-1">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
                <div class="flex items-center text-green-100 text-xs">
                    <i class="fas fa-money-bill-wave mr-1.5"></i>
                    <span>Pesanan sudah bayar</span>
                </div>
            </div>
            <div class="bg-white bg-opacity-20 rounded-xl p-3">
                <i class="fas fa-money-bill-wave text-2xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <a href="{{ route('admin.menus.create') }}" class="bg-white rounded-xl shadow-md p-4 hover:shadow-lg transition-all duration-300 group border border-blue-100 hover:border-blue-300">
        <div class="flex items-center">
            <div class="bg-blue-100 rounded-lg p-3 group-hover:bg-blue-200 transition-all duration-300 group-hover:scale-110">
                <i class="fas fa-plus text-blue-600 text-lg"></i>
            </div>
            <div class="ml-3 flex-1">
                <h3 class="text-sm font-bold text-gray-800 group-hover:text-blue-700 transition">Tambah Menu</h3>
                <p class="text-gray-500 text-xs group-hover:text-gray-600">Buat menu baru</p>
            </div>
            <div class="text-blue-400 group-hover:text-blue-600 transition">
                <i class="fas fa-chevron-right text-sm"></i>
            </div>
        </div>
    </a>

    <a href="{{ route('admin.tables.create') }}" class="bg-white rounded-xl shadow-md p-4 hover:shadow-lg transition-all duration-300 group border border-purple-100 hover:border-purple-300">
        <div class="flex items-center">
            <div class="bg-purple-100 rounded-lg p-3 group-hover:bg-purple-200 transition-all duration-300 group-hover:scale-110">
                <i class="fas fa-qrcode text-purple-600 text-lg"></i>
            </div>
            <div class="ml-3 flex-1">
                <h3 class="text-sm font-bold text-gray-800 group-hover:text-purple-700 transition">Tambah Meja</h3>
                <p class="text-gray-500 text-xs group-hover:text-gray-600">Generate QR Code</p>
            </div>
            <div class="text-purple-400 group-hover:text-purple-600 transition">
                <i class="fas fa-chevron-right text-sm"></i>
            </div>
        </div>
    </a>

    <a href="{{ route('admin.orders.index') }}" class="bg-white rounded-xl shadow-md p-4 hover:shadow-lg transition-all duration-300 group border border-green-100 hover:border-green-300">
        <div class="flex items-center">
            <div class="bg-green-100 rounded-lg p-3 group-hover:bg-green-200 transition-all duration-300 group-hover:scale-110">
                <i class="fas fa-list text-green-600 text-lg"></i>
            </div>
            <div class="ml-3 flex-1">
                <h3 class="text-sm font-bold text-gray-800 group-hover:text-green-700 transition">Kelola Pesanan</h3>
                <p class="text-gray-500 text-xs group-hover:text-gray-600">Lihat semua pesanan</p>
            </div>
            <div class="text-green-400 group-hover:text-green-600 transition">
                <i class="fas fa-chevron-right text-sm"></i>
            </div>
        </div>
    </a>
</div>

<!-- System Status -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <!-- Quick Stats -->
    <div class="bg-white rounded-xl shadow-md p-5 border border-gray-200">
        <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
            <i class="fas fa-chart-bar text-blue-600 mr-2"></i>
            Ringkasan Sistem
        </h3>
        <div class="space-y-3">
            <div class="flex justify-between items-center py-2 border-b border-gray-100">
                <span class="text-gray-600 text-sm">Total Menu Tersedia</span>
                <span class="font-semibold text-blue-600">{{ $totalMenus ?? 0 }}</span>
            </div>
            <div class="flex justify-between items-center py-2 border-b border-gray-100">
                <span class="text-gray-600 text-sm">Total Meja</span>
                <span class="font-semibold text-green-600">{{ $totalTables ?? 0 }}</span>
            </div>
            <div class="flex justify-between items-center py-2 border-b border-gray-100">
                <span class="text-gray-600 text-sm">Pesanan Hari Ini</span>
                <span class="font-semibold text-orange-600">{{ $todayOrders ?? 0 }}</span>
            </div>
            <div class="flex justify-between items-center py-2">
                <span class="text-gray-600 text-sm">Pendapatan Hari Ini</span>
                <span class="font-semibold text-green-600">Rp {{ number_format($todayRevenue ?? 0, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    setInterval(() => {
        fetch('{{ route('admin.dashboard') }}')
            .then(() => {
                console.log('Dashboard data refreshed');
            });
    }, 30000);

    document.addEventListener('DOMContentLoaded', function() {
        const cards = document.querySelectorAll('.bg-white');
        cards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-2px)';
                this.style.transition = 'all 0.2s ease';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
    });
</script>
@endsection