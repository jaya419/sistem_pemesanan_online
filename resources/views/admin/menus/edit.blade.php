@extends('layouts.admin')

@section('title', 'Edit Menu')
@section('page-title', 'Edit Menu')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-amber-200">
        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-6 py-4">
            <div class="flex items-center">
                <div class="bg-white bg-opacity-20 rounded-xl p-2 mr-3">
                    <i class="fas fa-edit text-white text-lg"></i>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-white cafe-font">Edit Menu</h2>
                    <p class="text-blue-100 text-sm">Perbarui informasi menu coffee & bakery</p>
                </div>
            </div>
        </div>

        <form action="{{ route('admin.menus.update', $menu) }}" method="POST" enctype="multipart/form-data" class="p-6">
            @csrf
            @method('PUT')

            <div class="space-y-4">
                <!-- Name -->
                <div>
                    <label for="name" class="block text-gray-700 font-bold mb-2 text-sm">
                        Nama Menu <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="name" name="name" value="{{ old('name', $menu->name) }}"
                        class="w-full px-3 py-2 border-2 border-blue-200 rounded-lg focus:border-blue-500 focus:outline-none transition duration-300 @error('name') border-red-500 @enderror"
                        required>
                    @error('name')
                        <p class="text-red-500 text-xs mt-1 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Category -->
                <div>
                    <label for="category" class="block text-gray-700 font-bold mb-2 text-sm">
                        Kategori <span class="text-red-500">*</span>
                    </label>
                    <select id="category" name="category" class="w-full px-3 py-2 border-2 border-blue-200 rounded-lg focus:border-blue-500 focus:outline-none transition duration-300 @error('category') border-red-500 @enderror" required>
                        <option value="makanan" {{ old('category', $menu->category) == 'makanan' ? 'selected' : '' }}>Makanan</option>
                        <option value="minuman" {{ old('category', $menu->category) == 'minuman' ? 'selected' : '' }}>Minuman</option>
                    </select>
                    @error('category')
                        <p class="text-red-500 text-xs mt-1 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Description -->
                <div>
                    <label for="description" class="block text-gray-700 font-bold mb-2 text-sm">
                        Deskripsi Menu
                    </label>
                    <textarea id="description" name="description" rows="3"
                        class="w-full px-3 py-2 border-2 border-blue-200 rounded-lg focus:border-blue-500 focus:outline-none transition duration-300">{{ old('description', $menu->description) }}</textarea>
                </div>

                <!-- Price -->
                <div>
                    <label for="price" class="block text-gray-700 font-bold mb-2 text-sm">
                        Harga <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500 font-semibold text-sm">Rp</span>
                        <input type="number" id="price" name="price" value="{{ old('price', $menu->price) }}" min="0" step="1000"
                            class="w-full pl-10 pr-3 py-2 border-2 border-blue-200 rounded-lg focus:border-blue-500 focus:outline-none transition duration-300" required>
                    </div>
                </div>

                <!-- Current Image -->
                @if($menu->image)
                <div>
                    <label class="block text-gray-700 font-bold mb-2 text-sm">
                        Gambar Saat Ini
                    </label>
                    <div class="border-2 border-blue-200 rounded-lg p-3 bg-blue-50">
                        <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}" class="w-full h-32 object-cover rounded-lg shadow-md">
                        <p class="text-gray-600 text-xs mt-2 text-center">Gambar menu saat ini</p>
                    </div>
                </div>
                @endif

                <!-- New Image Upload -->
                <div>
                    <label for="image" class="block text-gray-700 font-bold mb-2 text-sm">
                        Ganti Gambar (Opsional)
                    </label>
                    <div class="border-2 border-dashed border-blue-300 rounded-lg p-4 text-center hover:border-blue-500 transition duration-300 bg-blue-50">
                        <input type="file" id="image" name="image" accept="image/*" class="hidden" onchange="previewNewImage(event)">
                        <label for="image" class="cursor-pointer">
                            <div id="new-preview-container" class="mb-3">
                                <div class="bg-blue-100 rounded-full w-12 h-12 flex items-center justify-center mx-auto mb-2">
                                    <i class="fas fa-cloud-upload-alt text-blue-400 text-lg"></i>
                                </div>
                                <p class="text-gray-700 font-medium mb-1 text-xs">Upload gambar baru</p>
                                <p class="text-gray-500 text-xs">JPG, PNG, WEBP (Max: 2MB)</p>
                            </div>
                            <img id="new-preview-image" class="hidden mx-auto max-h-32 rounded-lg shadow-md">
                        </label>
                    </div>
                </div>

            <!-- Availability -->
            <div class="bg-blue-50 rounded-lg p-4 border border-blue-200">
                <label class="flex items-center cursor-pointer">
                    <input type="checkbox" name="is_available" value="1" 
                        {{ old('is_available', $menu->is_available) ? 'checked' : '' }}
                        class="w-4 h-4 text-blue-600 border-blue-300 rounded focus:ring-blue-500">
                    <span class="ml-3 text-gray-700 font-medium text-sm">Menu tersedia untuk dipesan</span>
                </label>
                <p class="text-gray-500 text-xs mt-1 ml-7">Nonaktifkan jika menu sedang tidak tersedia</p>
            </div>

            <!-- Buttons -->
            <div class="flex gap-3 mt-6 pt-4 border-t border-blue-200">
                <button type="submit" class="flex-1 bg-blue-600 text-white font-bold py-2 px-4 rounded-lg hover:bg-blue-700 transition duration-300 flex items-center justify-center gap-2 text-sm">
                    <i class="fas fa-save"></i>
                    Update Menu
                </button>
                <a href="{{ route('admin.menus.index') }}" class="flex-1 bg-gray-300 text-gray-700 font-bold py-2 px-4 rounded-lg hover:bg-gray-400 transition duration-300 flex items-center justify-center gap-2 text-sm">
                    <i class="fas fa-times"></i>
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    function previewNewImage(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('new-preview-container').classList.add('hidden');
                const preview = document.getElementById('new-preview-image');
                preview.src = e.target.result;
                preview.classList.remove('hidden');
            }
            reader.readAsDataURL(file);
        }
    }
</script>
@endsection