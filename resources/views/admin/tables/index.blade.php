@extends('layouts.admin')

@section('title', 'Kelola Meja & QR Code')
@section('page-title', 'Kelola Meja & QR Code')

@section('content')
<div class="mb-4 bg-gradient-to-r from-blue-600 to-purple-600 rounded-xl shadow-md p-5">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-xl font-bold text-white mb-1 flex items-center">
                <i class="fas fa-table mr-2"></i>
                Kelola Meja & QR Code
            </h1>
            <p class="text-blue-100 text-xs">Kelola meja dan generate QR Code untuk pemesanan</p>
        </div>
        <div class="flex gap-2">
            @if($tables->count() > 0)
            <!-- TAMBAHKAN TOMBOL RESET STATUS DI SINI -->
            <form action="{{ route('admin.tables.reset-status') }}" method="POST" 
                  onsubmit="return confirm('Yakin ingin mereset semua status meja? Semua meja terisi akan menjadi tersedia.')">
                @csrf
                <button type="submit" 
                        class="bg-yellow-500 text-white px-3 py-2 rounded-lg hover:bg-yellow-600 inline-flex items-center shadow-lg transition duration-300 text-xs font-bold">
                    <i class="fas fa-sync-alt mr-1.5"></i> 
                    <span>Reset Status Meja</span>
                </button>
            </form>
            
            <a href="{{ route('admin.tables.download-all') }}" 
               class="bg-white text-blue-600 px-3 py-2 rounded-lg hover:bg-blue-50 inline-flex items-center shadow-lg transition duration-300 text-xs font-bold">
                <i class="fas fa-download mr-1.5"></i> 
                <span>Download Semua QR</span>
            </a>
            @endif
            <a href="{{ route('admin.tables.create') }}" 
               class="bg-white text-blue-600 px-3 py-2 rounded-lg hover:bg-blue-50 inline-flex items-center shadow-lg transition duration-300 text-xs font-bold">
                <i class="fas fa-plus mr-1.5"></i> 
                <span>Tambah Meja Baru</span>
            </a>
        </div>
    </div>
</div>

<!-- Stats Overview -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-3 mb-4">
    <!-- TAMBAHKAN STATISTIK MEJA TERISI -->
    <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg p-3 text-white shadow-md">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-blue-100 text-xs font-semibold mb-0.5">Total Meja</p>
                <p class="text-2xl font-bold">{{ $tables->total() }}</p>
            </div>
            <div class="bg-white bg-opacity-20 rounded-lg p-2">
                <i class="fas fa-table text-base"></i>
            </div>
        </div>
    </div>

    <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-lg p-3 text-white shadow-md">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-green-100 text-xs font-semibold mb-0.5">Meja Tersedia</p>
                <p class="text-2xl font-bold">{{ $tables->where('status', 'available')->count() }}</p>
            </div>
            <div class="bg-white bg-opacity-20 rounded-lg p-2">
                <i class="fas fa-check-circle text-base"></i>
            </div>
        </div>
    </div>

    <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-lg p-3 text-white shadow-md">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-orange-100 text-xs font-semibold mb-0.5">Meja Terisi</p>
                <p class="text-2xl font-bold">{{ $tables->where('status', 'occupied')->count() }}</p>
            </div>
            <div class="bg-white bg-opacity-20 rounded-lg p-2">
                <i class="fas fa-users text-base"></i>
            </div>
        </div>
    </div>

    <!-- TAMBAHKAN STATISTIK RESET -->
    <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-lg p-3 text-white shadow-md">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-yellow-100 text-xs font-semibold mb-0.5">Aksi Cepat</p>
                <p class="text-sm font-bold">Reset Status</p>
            </div>
            <div class="bg-white bg-opacity-20 rounded-lg p-2">
                <i class="fas fa-sync-alt text-base"></i>
            </div>
        </div>
    </div>
</div>

<!-- Tables Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
    @forelse($tables as $table)
    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1 border border-gray-200">
        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-600 to-purple-600 px-3 py-2.5 text-center">
            <h3 class="text-lg font-bold text-white">Meja {{ $table->table_number }}</h3>
            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold mt-1.5 inline-block {{ $table->status == 'available' ? 'bg-green-500 text-white shadow-md' : 'bg-red-500 text-white shadow-md' }}">
                <i class="fas {{ $table->status == 'available' ? 'fa-check' : 'fa-users' }} mr-1"></i>
                {{ $table->status == 'available' ? 'Tersedia' : 'Terisi' }}
            </span>
        </div>

        <!-- QR Code -->
        <div class="p-3 bg-gray-50 border-b border-gray-200">
            @if($table->qr_code)
            <div class="bg-white p-2 rounded-lg shadow-sm border border-gray-200">
                <img src="{{ asset('storage/' . $table->qr_code) }}" 
                     alt="QR Code Meja {{ $table->table_number }}" 
                     class="w-full h-auto mx-auto rounded-lg">
                <p class="text-center text-gray-600 text-xs mt-1.5">Scan untuk memesan</p>
            </div>
            @else
            <div class="bg-blue-100 p-4 rounded-lg border-2 border-dashed border-blue-300 text-center">
                <i class="fas fa-qrcode text-blue-400 text-2xl mb-1.5"></i>
                <p class="text-blue-600 text-xs font-medium">QR Code belum dibuat</p>
            </div>
            @endif
        </div>

        <!-- Actions -->
        <div class="p-3 space-y-2">
            @if($table->qr_code)
            <a href="{{ route('admin.tables.download', $table) }}" 
               class="w-full bg-green-500 text-white px-2.5 py-1.5 rounded-lg hover:bg-green-600 transition duration-300 flex items-center justify-center gap-1.5 text-xs font-medium">
                <i class="fas fa-download"></i>
                <span>Download QR</span>
            </a>
            @else
            <form action="{{ route('admin.tables.regenerate', $table) }}" method="POST" class="w-full">
                @csrf
                <button type="submit" 
                        class="w-full bg-blue-500 text-white px-2.5 py-1.5 rounded-lg hover:bg-blue-600 transition duration-300 flex items-center justify-center gap-1.5 text-xs font-medium">
                    <i class="fas fa-qrcode"></i>
                    <span>Generate QR</span>
                </button>
            </form>
            @endif

            <form action="{{ route('admin.tables.destroy', $table) }}" method="POST" 
                onsubmit="return confirm('Yakin ingin menghapus meja ini?')" class="w-full">
                @csrf
                @method('DELETE')
                <button type="submit" 
                        class="w-full bg-red-500 text-white px-2.5 py-1.5 rounded-lg hover:bg-red-600 transition duration-300 flex items-center justify-center gap-1.5 text-xs font-medium">
                    <i class="fas fa-trash"></i>
                    <span>Hapus Meja</span>
                </button>
            </form>
        </div>
    </div>
    @empty
    <div class="col-span-full">
        <div class="bg-white rounded-xl shadow-md p-6 text-center border border-gray-200">
            <div class="bg-blue-100 rounded-full w-14 h-14 flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-table text-blue-400 text-2xl"></i>
            </div>
            <h3 class="text-base font-bold text-gray-600 mb-2">Belum Ada Meja</h3>
            <p class="text-gray-500 mb-3 text-xs">Mulai tambahkan meja pertama untuk sistem pemesanan</p>
            <a href="{{ route('admin.tables.create') }}" class="inline-flex items-center bg-blue-600 text-white px-3 py-2 rounded-lg hover:bg-blue-700 transition duration-300 font-medium text-xs">
                <i class="fas fa-plus mr-1.5"></i> Tambah Meja Pertama
            </a>
        </div>
    </div>
    @endforelse
</div>

<!-- Pagination -->
@if($tables->hasPages())
<div class="mt-6 bg-white rounded-lg shadow-sm p-3 border border-gray-200">
    {{ $tables->links() }}
</div>
@endif
@endsection