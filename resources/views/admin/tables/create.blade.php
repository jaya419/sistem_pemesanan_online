@extends('layouts.admin')

@section('title', 'Tambah Meja Baru')
@section('page-title', 'Tambah Meja Baru')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl shadow-md overflow-hidden border border-gray-200">
        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-5 py-3">
            <div class="flex items-center">
                <div class="bg-white bg-opacity-20 rounded-lg p-2 mr-2">
                    <i class="fas fa-plus-circle text-white text-base"></i>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-white">Tambah Meja Baru</h2>
                    <p class="text-blue-100 text-xs">Tambahkan meja baru untuk sistem pemesanan</p>
                </div>
            </div>
        </div>

        <form action="{{ route('admin.tables.store') }}" method="POST" class="p-5">
            @csrf
            
            <div class="mb-5">
                <label for="table_number" class="block text-gray-700 font-bold mb-2 text-xs flex items-center">
                    <i class="fas fa-hashtag mr-2 text-blue-600"></i>
                    Nomor Meja <span class="text-red-500 ml-1">*</span>
                </label>
                <input type="text" 
                    id="table_number" 
                    name="table_number" 
                    value="{{ old('table_number') }}"
                    class="w-full px-3 py-2 text-sm border-2 border-gray-200 rounded-lg focus:border-blue-500 focus:outline-none transition duration-300 @error('table_number') border-red-500 @enderror"
                    placeholder="Contoh: 1, A1, VIP-1"
                    required>
                @error('table_number')
                    <p class="text-red-500 text-xs mt-1.5 flex items-center">
                        <i class="fas fa-exclamation-circle mr-1.5"></i>{{ $message }}
                    </p>
                @enderror
                
                <!-- Info Box -->
                <div class="bg-blue-50 rounded-lg p-2.5 mt-2.5 border border-blue-200">
                    <div class="flex items-start">
                        <i class="fas fa-info-circle text-blue-500 mt-0.5 mr-2"></i>
                        <div>
                            <p class="text-blue-700 text-xs font-medium mb-0.5">QR Code akan otomatis dibuat</p>
                            <p class="text-blue-600 text-xs">Setelah meja ditambahkan, sistem akan generate QR Code untuk pemesanan</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Preview Info -->
            <div class="bg-blue-50 rounded-lg p-3 border border-blue-200 mb-5">
                <div class="flex items-center mb-2">
                    <i class="fas fa-qrcode text-blue-500 mr-2"></i>
                    <h4 class="text-blue-800 font-bold text-xs">Fitur QR Code</h4>
                </div>
                <ul class="text-blue-700 text-xs space-y-1">
                    <li class="flex items-center">
                        <i class="fas fa-check text-green-500 mr-1.5 text-xs"></i>
                        Pelanggan dapat scan QR Code untuk memesan
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-check text-green-500 mr-1.5 text-xs"></i>
                        Otomatis terdeteksi nomor meja
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-check text-green-500 mr-1.5 text-xs"></i>
                        Dapat di-download untuk dicetak
                    </li>
                </ul>
            </div>

            <!-- Buttons -->
            <div class="flex gap-2 mt-4 pt-3 border-t border-gray-200">
                <button type="submit" class="flex-1 bg-blue-600 text-white font-bold py-2 px-3 rounded-lg hover:bg-blue-700 transition duration-300 flex items-center justify-center gap-1.5 text-xs">
                    <i class="fas fa-save"></i>
                    Simpan Meja
                </button>
                <a href="{{ route('admin.tables.index') }}" class="flex-1 bg-gray-300 text-gray-700 font-bold py-2 px-3 rounded-lg hover:bg-gray-400 transition duration-300 flex items-center justify-center gap-1.5 text-xs">
                    <i class="fas fa-times"></i>
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection