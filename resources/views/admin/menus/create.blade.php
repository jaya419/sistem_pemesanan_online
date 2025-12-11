@extends('layouts.admin')

@section('title', 'Tambah Menu')
@section('page-title', 'Tambah Menu Baru')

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
                    <h2 class="text-lg font-bold text-white">Tambah Menu Baru</h2>
                    <p class="text-blue-100 text-xs">Tambahkan menu coffee & bakery baru ke sistem</p>
                </div>
            </div>
        </div>

        <form action="{{ route('admin.menus.store') }}" method="POST" enctype="multipart/form-data" class="p-5">
            @csrf

            <div class="space-y-3">
                <!-- Name -->
                <div>
                    <label for="name" class="block text-gray-700 font-bold mb-1.5 text-xs">
                        Nama Menu <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}"
                        class="w-full px-3 py-2 text-sm border-2 border-gray-200 rounded-lg focus:border-blue-500 focus:outline-none transition duration-300 @error('name') border-red-500 @enderror"
                        placeholder="Contoh: Cappuccino Special" required>
                    @error('name')
                        <p class="text-red-500 text-xs mt-1 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Category -->
                <div>
                    <label for="category" class="block text-gray-700 font-bold mb-1.5 text-xs">
                        Kategori <span class="text-red-500">*</span>
                    </label>
                    <select id="category" name="category" class="w-full px-3 py-2 text-sm border-2 border-gray-200 rounded-lg focus:border-blue-500 focus:outline-none transition duration-300 @error('category') border-red-500 @enderror" required>
                        <option value="">Pilih Kategori</option>
                        <option value="makanan" {{ old('category') == 'makanan' ? 'selected' : '' }}>Makanan</option>
                        <option value="minuman" {{ old('category') == 'minuman' ? 'selected' : '' }}>Minuman</option>
                    </select>
                    @error('category')
                        <p class="text-red-500 text-xs mt-1 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Description -->
                <div>
                    <label for="description" class="block text-gray-700 font-bold mb-1.5 text-xs">
                        Deskripsi Menu
                    </label>
                    <textarea id="description" name="description" rows="3"
                        class="w-full px-3 py-2 text-sm border-2 border-gray-200 rounded-lg focus:border-blue-500 focus:outline-none transition duration-300 @error('description') border-red-500 @enderror"
                        placeholder="Deskripsi detail tentang menu...">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="text-red-500 text-xs mt-1 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Price -->
                <div>
                    <label for="price" class="block text-gray-700 font-bold mb-1.5 text-xs">
                        Harga <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500 font-semibold text-xs">Rp</span>
                        <input type="number" id="price" name="price" value="{{ old('price') }}" min="0" step="1000"
                            class="w-full pl-9 pr-3 py-2 text-sm border-2 border-gray-200 rounded-lg focus:border-blue-500 focus:outline-none transition duration-300 @error('price') border-red-500 @enderror"
                            placeholder="0" required>
                    </div>
                    @error('price')
                        <p class="text-red-500 text-xs mt-1 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Image Upload -->
                <div>
                    <label class="block text-gray-700 font-bold mb-1.5 text-xs">
                        Gambar Menu
                    </label>
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-3 text-center hover:border-blue-500 transition duration-300 bg-gray-50">
                        <input type="file" id="image" name="image" accept="image/*" class="hidden" onchange="previewImage(event)">
                        <label for="image" class="cursor-pointer">
                            <div id="preview-container" class="mb-2">
                                <div class="bg-blue-100 rounded-full w-10 h-10 flex items-center justify-center mx-auto mb-1.5">
                                    <i class="fas fa-cloud-upload-alt text-blue-400 text-base"></i>
                                </div>
                                <p class="text-gray-700 font-medium mb-0.5 text-xs">Klik untuk upload gambar</p>
                                <p class="text-gray-500 text-xs">JPG, PNG, WEBP (Max: 2MB)</p>
                            </div>
                            <img id="preview-image" class="hidden mx-auto max-h-32 rounded-lg shadow-md">
                        </label>
                    </div>
                    @error('image')
                        <p class="text-red-500 text-xs mt-1 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Availability -->
                <div class="bg-blue-50 rounded-lg p-3 border border-blue-200">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" name="is_available" value="1" 
                            {{ old('is_available', true) ? 'checked' : '' }}
                            class="w-4 h-4 text-blue-600 border-blue-300 rounded focus:ring-blue-500">
                        <span class="ml-2 text-gray-700 font-medium text-xs">Menu tersedia untuk dipesan</span>
                    </label>
                    <p class="text-gray-500 text-xs mt-1 ml-6">Nonaktifkan jika menu sedang tidak tersedia</p>
                </div>

                <!-- Buttons -->
                <div class="flex gap-2 mt-4 pt-3 border-t border-gray-200">
                    <button type="submit" class="flex-1 bg-blue-600 text-white font-bold py-2 px-3 rounded-lg hover:bg-blue-700 transition duration-300 flex items-center justify-center gap-1.5 text-xs">
                        <i class="fas fa-save"></i>
                        Simpan Menu
                    </button>
                    <a href="{{ route('admin.menus.index') }}" class="flex-1 bg-gray-300 text-gray-700 font-bold py-2 px-3 rounded-lg hover:bg-gray-400 transition duration-300 flex items-center justify-center gap-1.5 text-xs">
                        <i class="fas fa-times"></i>
                        Batal
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    function previewImage(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('preview-container').classList.add('hidden');
                const preview = document.getElementById('preview-image');
                preview.src = e.target.result;
                preview.classList.remove('hidden');
            }
            reader.readAsDataURL(file);
        }
    }
</script>
@endsection