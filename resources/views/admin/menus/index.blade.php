@extends('layouts.admin')

@section('title', 'Kelola Menu')
@section('page-title', 'Kelola Menu Makanan & Minuman')

@section('content')
<div class="mb-4 bg-gradient-to-r from-blue-600 to-purple-600 rounded-xl shadow-md p-5">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-xl font-bold text-white mb-1 flex items-center">
                <i class="fas fa-utensils mr-2"></i>
                Kelola Menu
            </h1>
            <p class="text-blue-100 text-xs">Kelola menu makanan, minuman, dan snack coffee & bakery</p>
        </div>
        <a href="{{ route('admin.menus.create') }}" class="bg-white text-blue-600 px-3 py-2 rounded-lg hover:bg-blue-50 inline-flex items-center shadow-lg transition duration-300 text-xs font-bold">
            <i class="fas fa-plus mr-1.5"></i> 
            <span>Tambah Menu</span>
        </a>
    </div>
</div>

<!-- Filter Section -->
<div class="bg-white rounded-xl shadow-md p-3 mb-4 border border-gray-200">
    <div class="flex flex-col md:flex-row gap-3 items-center justify-between">
        <div class="flex flex-col sm:flex-row gap-2 w-full md:w-auto">
            <!-- Filter Kategori -->
            <div class="flex-1">
                <label class="block text-gray-700 font-bold mb-1.5 text-xs">Filter Kategori</label>
                <select id="filter-kategori" class="w-full px-2.5 py-1.5 border-2 border-gray-200 rounded-lg focus:border-blue-500 focus:outline-none transition duration-300 text-xs">
                    <option value="semua" {{ request('kategori') == 'semua' || !request('kategori') ? 'selected' : '' }}>Semua Menu</option>
                    <option value="makanan" {{ request('kategori') == 'makanan' ? 'selected' : '' }}>Makanan</option>
                    <option value="minuman" {{ request('kategori') == 'minuman' ? 'selected' : '' }}>Minuman</option>
                </select>
            </div>

            <!-- Filter Ketersediaan -->
            <div class="flex-1">
                <label class="block text-gray-700 font-bold mb-1.5 text-xs">Filter Ketersediaan</label>
                <select id="filter-ketersediaan" class="w-full px-2.5 py-1.5 border-2 border-gray-200 rounded-lg focus:border-blue-500 focus:outline-none transition duration-300 text-xs">
                    <option value="semua" {{ request('ketersediaan') == 'semua' || !request('ketersediaan') ? 'selected' : '' }}>Semua Status</option>
                    <option value="tersedia" {{ request('ketersediaan') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="habis" {{ request('ketersediaan') == 'habis' ? 'selected' : '' }}>Habis</option>
                </select>
            </div>
        </div>


    </div>
</div>

<!-- Stats Overview -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3 mb-4">

 

    <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-lg p-3 text-white shadow-md">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-green-100 text-xs font-semibold mb-0.5">Menu Tersedia</p>
                <p class="text-2xl font-bold">{{ $menuTersedia }}</p>
            </div>
            <div class="bg-white bg-opacity-20 rounded-lg p-2">
                <i class="fas fa-check-circle text-base"></i>
            </div>
        </div>
    </div>

    <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg p-3 text-white shadow-md">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-purple-100 text-xs font-semibold mb-0.5">Makanan</p>
                <p class="text-2xl font-bold">{{ $menuMakanan }}</p>
            </div>
            <div class="bg-white bg-opacity-20 rounded-lg p-2">
                <i class="fas fa-burger text-base"></i>
            </div>
        </div>
    </div>

    <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-lg p-3 text-white shadow-md">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-orange-100 text-xs font-semibold mb-0.5">Minuman</p>
                <p class="text-2xl font-bold">{{ $menuMinuman }}</p>
            </div>
            <div class="bg-white bg-opacity-20 rounded-lg p-2">
                <i class="fas fa-mug-hot text-base"></i>
            </div>
        </div>
    </div>
</div>

<!-- Menus Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
    @forelse($menus as $menu)
    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1 border border-gray-200">
        <!-- Image -->
        <div class="relative h-36 bg-gradient-to-br from-gray-100 to-gray-200 overflow-hidden">
            @if($menu->image)
                <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}" class="w-full h-full object-cover transition-transform duration-300 hover:scale-110">
            @else
                <div class="w-full h-full flex items-center justify-center">
                    @if($menu->category == 'makanan')
                        <i class="fas fa-burger text-gray-300 text-4xl"></i>
                    @else
                        <i class="fas fa-mug-hot text-gray-300 text-4xl"></i>
                    @endif
                </div>
            @endif
            
            <!-- Category Badge -->
            <div class="absolute top-2 left-2">
                @if($menu->category == 'makanan')
                    <span class="px-2 py-0.5 rounded-full text-xs font-bold text-white bg-purple-500 shadow-md">
                        <i class="fas fa-burger mr-1"></i>Makanan
                    </span>
                @else
                    <span class="px-2 py-0.5 rounded-full text-xs font-bold text-white bg-orange-500 shadow-md">
                        <i class="fas fa-mug-hot mr-1"></i>Minuman
                    </span>
                @endif
            </div>

            <!-- Availability Badge -->
            <div class="absolute top-2 right-2">
                @if($menu->is_available)
                    <span class="px-2 py-0.5 rounded-full text-xs font-bold text-white bg-green-500 shadow-md">
                        <i class="fas fa-check mr-1"></i>Tersedia
                    </span>
                @else
                    <span class="px-2 py-0.5 rounded-full text-xs font-bold text-white bg-red-500 shadow-md">
                        <i class="fas fa-times mr-1"></i>Habis
                    </span>
                @endif
            </div>

            <!-- Price Overlay -->
            <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/70 to-transparent p-2">
                <span class="text-base font-bold text-white">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
            </div>
        </div>

        <!-- Content -->
        <div class="p-3">
            <h3 class="font-bold text-gray-800 mb-1.5 line-clamp-2 text-sm">{{ $menu->name }}</h3>
            <p class="text-gray-600 text-xs mb-2 h-8 overflow-hidden leading-relaxed">
                {{ $menu->description ?: 'Tidak ada deskripsi' }}
            </p>
            
            <!-- Actions -->
            <div class="flex gap-2">
                <a href="{{ route('admin.menus.edit', $menu) }}" 
                   class="flex-1 bg-blue-500 text-white px-2.5 py-1.5 rounded-lg hover:bg-blue-600 text-center transition duration-300 flex items-center justify-center gap-1 text-xs font-medium">
                    <i class="fas fa-edit"></i>
                    <span>Edit</span>
                </a>
                <form action="{{ route('admin.menus.destroy', $menu) }}" method="POST" class="flex-1" onsubmit="return confirm('Yakin ingin menghapus menu ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full bg-red-500 text-white px-2.5 py-1.5 rounded-lg hover:bg-red-600 transition duration-300 flex items-center justify-center gap-1 text-xs font-medium">
                        <i class="fas fa-trash"></i>
                        <span>Hapus</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-full">
        <div class="bg-white rounded-xl shadow-md p-6 text-center border border-gray-200">
            <div class="bg-blue-100 rounded-full w-14 h-14 flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-mug-hot text-blue-400 text-2xl"></i>
            </div>
            <h3 class="text-base font-bold text-gray-600 mb-2">Belum Ada Menu</h3>
            <p class="text-gray-500 mb-3 text-xs">Mulai tambahkan menu coffee & bakery pertama Anda</p>
            <a href="{{ route('admin.menus.create') }}" class="inline-flex items-center bg-blue-600 text-white px-3 py-2 rounded-lg hover:bg-blue-700 transition duration-300 font-medium text-xs">
                <i class="fas fa-plus mr-1.5"></i> Tambah Menu Pertama
            </a>
        </div>
    </div>
    @endforelse
</div>

<!-- Pagination -->
@if($menus->hasPages())
<div class="mt-6 bg-white rounded-lg shadow-sm p-3 border border-gray-200">
    {{ $menus->appends(request()->query())->links() }}
</div>
@endif

<script>
    // Filter functionality
    document.addEventListener('DOMContentLoaded', function() {
        const filterKategori = document.getElementById('filter-kategori');
        const filterKetersediaan = document.getElementById('filter-ketersediaan');

        function applyFilters() {
            const kategori = filterKategori.value;
            const ketersediaan = filterKetersediaan.value;
            
            const url = new URL(window.location.href);
            const params = new URLSearchParams();
            
            if (kategori !== 'semua') params.set('kategori', kategori);
            if (ketersediaan !== 'semua') params.set('ketersediaan', ketersediaan);
            
            window.location.href = '{{ route('admin.menus.index') }}?' + params.toString();
        }

        filterKategori.addEventListener('change', applyFilters);
        filterKetersediaan.addEventListener('change', applyFilters);
    });
</script>

<style>
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
@endsection