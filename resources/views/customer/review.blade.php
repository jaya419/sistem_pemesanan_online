<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review Pesanan - Meja {{ $tableData->table_number }}</title>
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
        
        .btn-primary {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(59, 130, 246, 0.4);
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
        
        .quantity-btn {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            transition: all 0.3s ease;
            font-size: 0.75rem;
            cursor: pointer;
            border: none;
            outline: none;
        }
        
        .coffee-bean {
            position: absolute;
            opacity: 0.1;
            animation: rotate 20s linear infinite;
        }
        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        .slide-up {
            animation: slideUp 0.5s ease-out;
        }
        @keyframes slideUp {
            from { 
                opacity: 0;
                transform: translateY(30px);
            }
            to { 
                opacity: 1;
                transform: translateY(0);
            }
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

        .selected-item {
            border: 2px solid #3b82f6;
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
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

        /* Responsive quantity buttons */
        @media (max-width: 640px) {
            .quantity-btn {
                width: 22px;
                height: 22px;
                font-size: 0.7rem;
            }
            
            .price-tag {
                padding: 0.2rem 0.5rem;
                font-size: 0.6rem;
                height: 18px;
                border-radius: 8px;
            }
        }
    </style>
</head>
<body class="min-h-screen">

    <!-- Header Premium -->
    <header class="blue-gradient text-white shadow-2xl sticky top-0 z-50 relative overflow-hidden">
        <div class="header-pattern absolute inset-0"></div>
        <i class="fas fa-mug-hot coffee-bean text-6xl" style="top: -15px; right: -15px;"></i>
        <i class="fas fa-bread-slice coffee-bean text-5xl" style="bottom: -10px; left: -10px; animation-delay: -10s;"></i>
        
        <div class="container mx-auto px-4 py-4 relative z-10">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="bg-blue-100 p-2.5 rounded-xl shadow-lg">
                        <i class="fas fa-coffee text-2xl text-blue-600"></i>
                    </div>
                    <div>
                        <h1 class="main-heading text-xl font-bold tracking-tight text-blue-50">MB Bakery & Coffee</h1>
                        <p class="text-xs text-blue-100 flex items-center mt-0.5">
                            <i class="fas fa-map-marker-alt mr-1"></i>
                            Meja <span class="font-bold ml-1">{{ $tableData->table_number }}</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Review Content -->
    <main class="container mx-auto px-4 py-8 max-w-2xl">
        <!-- Order Items -->
        <div class="bg-white rounded-2xl sm:rounded-3xl shadow-lg sm:shadow-xl p-4 sm:p-6 mb-6 border-2 border-blue-100 slide-up">
            <div class="flex items-center mb-4">
                <div class="light-blue-gradient w-8 h-8 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl flex items-center justify-center mr-3 shadow-lg">
                    <i class="fas fa-shopping-basket text-white text-sm sm:text-base"></i>
                </div>
                <h3 class="poppins text-lg sm:text-xl font-bold text-slate-800">Detail Pesanan</h3>
            </div>
            
            <div class="space-y-3 sm:space-y-4" id="order-items-container">
                @foreach($orderItems as $index => $item)
                <div class="bg-blue-50 rounded-xl sm:rounded-2xl p-3 sm:p-4 border-2 border-blue-200 hover:border-blue-300 transition selected-item" data-index="{{ $index }}" data-menu-id="{{ $item['menu']->id }}">
                    <div class="flex justify-between items-start mb-2 sm:mb-3">
                        <div class="flex-1">
                            <h4 class="font-bold text-base sm:text-lg text-slate-800">{{ $item['menu']->name }}</h4>
                            <p class="text-slate-700 font-semibold text-xs sm:text-sm mt-1">Rp {{ number_format($item['price'], 0, ',', '.') }} per item</p>
                        </div>
                        <div class="price-tag" id="subtotal-{{ $index }}">
                            Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-1 sm:space-x-2 bg-white rounded-full p-1 shadow-inner">
                            <button type="button" onclick="decreaseQuantity({{ $index }})" class="quantity-btn bg-blue-200 text-blue-900 hover:bg-blue-300 transition">−</button>
                            <span id="quantity-{{ $index }}" class="text-sm sm:text-base font-bold w-6 sm:w-8 text-center text-slate-800">{{ $item['quantity'] }}</span>
                            <button type="button" onclick="increaseQuantity({{ $index }})" class="quantity-btn light-blue-gradient text-white hover:opacity-90 transition">+</button>
                        </div>
                        <button type="button" onclick="removeItem({{ $index }})" class="text-red-500 hover:text-red-700 transition text-xs sm:text-sm font-semibold flex items-center">
                            <i class="fas fa-trash mr-1"></i>Hapus
                        </button>
                    </div>
                </div>
                @endforeach
            </div>
            
            <!-- Total -->
            <div class="border-t-2 border-blue-300 pt-3 sm:pt-4 mt-3 sm:mt-4">
                <div class="flex justify-between items-center">
                    <span class="text-base sm:text-lg font-bold text-slate-800">Total Harga</span>
                    <span id="total-price" class="poppins text-xl sm:text-2xl font-extrabold text-slate-800">
                        Rp {{ number_format($totalPrice, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>
        
        <!-- Order Form -->
        <form action="{{ route('customer.submit') }}" method="POST" id="order-form" class="slide-up" style="animation-delay: 0.1s;">
            @csrf
            <input type="hidden" name="table_id" value="{{ $tableData->id }}">
            
            <!-- Hidden items fields will be populated by JavaScript -->
            <div id="hidden-items-container">
                @foreach($orderItems as $index => $item)
                <input type="hidden" name="items[{{ $index }}][menu_id]" value="{{ $item['menu']->id }}" data-index="{{ $index }}" id="hidden-menu-{{ $index }}">
                <input type="hidden" name="items[{{ $index }}][quantity]" value="{{ $item['quantity'] }}" id="hidden-quantity-{{ $index }}" data-index="{{ $index }}">
                @endforeach
            </div>
            
            <div class="bg-white rounded-2xl sm:rounded-3xl shadow-lg sm:shadow-xl p-4 sm:p-6 border-2 border-blue-100 mb-6">
                <div class="space-y-4 sm:space-y-5">
                    <div>
                        <label class="block text-sm font-bold text-slate-800 mb-2 flex items-center">
                            <i class="fas fa-user mr-2 text-blue-600"></i>Nama Pemesan
                        </label>
                        <input type="text" name="customer_name" id="customer_name"
                            class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-blue-50 border-2 border-blue-200 rounded-xl sm:rounded-2xl focus:ring-2 focus:ring-blue-300 focus:border-blue-500 transition text-sm"
                            placeholder="Masukkan nama Anda"
                            value="{{ old('customer_name') }}">
                        @error('customer_name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-bold text-slate-800 mb-2 flex items-center">
                            <i class="fas fa-sticky-note mr-2 text-blue-600"></i>Catatan (Opsional)
                        </label>
                        <textarea name="notes" rows="3"
                            class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-blue-50 border-2 border-blue-200 rounded-xl sm:rounded-2xl focus:ring-2 focus:ring-blue-300 focus:border-blue-500 transition resize-none text-sm"
                            placeholder="Tambahkan catatan khusus untuk pesanan Anda">{{ old('notes') }}</textarea>
                    </div>
                </div>
            </div>
            
            <!-- Submit Button -->
            <button type="submit" class="w-full btn-primary text-white font-bold py-3 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all flex items-center justify-center space-x-2 text-sm">
                <i class="fas fa-check-circle"></i>
                <span>Pesan Sekarang</span>
            </button>
        </form>
    </main>

    <script>
        let orderItems = @json($orderItems);
        let totalPrice = {{ $totalPrice }};
        
        // Fungsi untuk mendapatkan key unik berdasarkan table_id
        function getCustomerNameKey() {
            const tableId = {{ $tableData->id }};
            return `customer_name_table_${tableId}`;
        }

        // Load saved customer name when page loads - TANPA showToast
        document.addEventListener('DOMContentLoaded', function() {
            const customerNameInput = document.getElementById('customer_name');
            const savedName = localStorage.getItem(getCustomerNameKey());
            
            if (savedName) {
                customerNameInput.value = savedName;
            }
        });

        // Save customer name when form is submitted
        document.getElementById('order-form').addEventListener('submit', function(e) {
            const customerNameInput = document.getElementById('customer_name');
            const customerName = customerNameInput.value.trim();
            
            if (customerName) {
                // Simpan nama ke localStorage
                localStorage.setItem(getCustomerNameKey(), customerName);
            }
            
            // Pastikan semua quantity ter-update di hidden fields
            orderItems.forEach((item, index) => {
                const hiddenQuantityInput = document.getElementById(`hidden-quantity-${index}`);
                if (hiddenQuantityInput) {
                    hiddenQuantityInput.value = item.quantity;
                }
            });
            
            // Tampilkan loading state
            const submitBtn = this.querySelector('button[type="submit"]');
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Memproses Pesanan...';
            submitBtn.disabled = true;
        });

        // Opsional: Simpan nama secara real-time saat user mengetik (debounced)
        let saveNameTimeout;
        document.getElementById('customer_name').addEventListener('input', function(e) {
            const name = e.target.value.trim();
            if (name) {
                clearTimeout(saveNameTimeout);
                saveNameTimeout = setTimeout(() => {
                    localStorage.setItem(getCustomerNameKey(), name);
                }, 1000);
            }
        });
        
        function formatRupiah(amount) {
            return 'Rp ' + Number(amount).toLocaleString('id-ID');
        }
        
        function showToast(msg) {
            const toast = document.createElement('div');
            toast.className = 'toast fixed top-24 left-1/2 -translate-x-1/2 light-blue-gradient text-white px-6 py-3 rounded-2xl shadow-2xl z-50 font-semibold text-sm border-2 border-blue-300';
            toast.innerHTML = `<i class="fas fa-info-circle mr-2"></i>${msg}`;
            document.body.appendChild(toast);
            setTimeout(() => toast.remove(), 3000);
        }
        
        function increaseQuantity(index) {
            if (!orderItems[index]) {
                return;
            }
            
            orderItems[index].quantity = parseInt(orderItems[index].quantity) + 1;
            
            const quantityDisplay = document.getElementById(`quantity-${index}`);
            if (quantityDisplay) {
                quantityDisplay.textContent = orderItems[index].quantity;
            }
            
            const hiddenQuantityInput = document.getElementById(`hidden-quantity-${index}`);
            if (hiddenQuantityInput) {
                hiddenQuantityInput.value = orderItems[index].quantity;
            }
            
            recalculateTotals();
            
            showToast(`${orderItems[index].menu.name} ditambah menjadi ${orderItems[index].quantity}`);
        }
        
        function decreaseQuantity(index) {
            if (!orderItems[index]) {
                return;
            }
            
            const currentQty = parseInt(orderItems[index].quantity);
            
            if (currentQty > 1) {
                orderItems[index].quantity = currentQty - 1;
                
                const quantityDisplay = document.getElementById(`quantity-${index}`);
                if (quantityDisplay) {
                    quantityDisplay.textContent = orderItems[index].quantity;
                }
                
                const hiddenQuantityInput = document.getElementById(`hidden-quantity-${index}`);
                if (hiddenQuantityInput) {
                    hiddenQuantityInput.value = orderItems[index].quantity;
                }
                
                recalculateTotals();
                
                showToast(`${orderItems[index].menu.name} dikurangi menjadi ${orderItems[index].quantity}`);
            } else {
                showToast('Quantity minimal 1 item');
            }
        }

    async function submitOrder() {
        const response = await fetch('{{ route("customer.check-active-orders", $tableData->id) }}');
        const data = await response.json();
        
        if (data.has_active_orders) {
            const userChoice = confirm(
                'Ada pesanan aktif di meja ini. Apakah Anda pelanggan baru?\n\n' +
                'Klik OK jika Anda pelanggan baru (akan membuat pesanan terpisah)\n' +
                'Klik Cancel jika ini tambahan pesanan untuk pelanggan yang sama'
            );
            
            if (userChoice) {
                // Pelanggan baru - lanjutkan dengan submit normal
                document.getElementById('order-form').submit();
            } else {
                // Tambahan pesanan - mungkin redirect ke halaman tambahan pesanan
                alert('Fitur tambahan pesanan akan segera tersedia');
            }
        } else {
            document.getElementById('order-form').submit();
        }
    }  
        function removeItem(index) {
            if (orderItems.length <= 1) {
                showToast('Pesanan harus memiliki minimal satu item');
                return;
            }
            
            // Langsung hapus tanpa konfirmasi
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route("customer.review") }}';
            
            // CSRF token
            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = '{{ csrf_token() }}';
            form.appendChild(csrfToken);
            
            // Table ID
            const tableInput = document.createElement('input');
            tableInput.type = 'hidden';
            tableInput.name = 'table_id';
            tableInput.value = '{{ $tableData->id }}';
            form.appendChild(tableInput);
            
            // Items tanpa item yang dihapus
            orderItems.forEach((item, idx) => {
                if (idx !== index) {
                    const newIndex = idx < index ? idx : idx - 1;
                    
                    const menuInput = document.createElement('input');
                    menuInput.type = 'hidden';
                    menuInput.name = `items[${newIndex}][menu_id]`;
                    menuInput.value = item.menu.id;
                    form.appendChild(menuInput);
                    
                    const quantityInput = document.createElement('input');
                    quantityInput.type = 'hidden';
                    quantityInput.name = `items[${newIndex}][quantity]`;
                    quantityInput.value = item.quantity;
                    form.appendChild(quantityInput);
                }
            });
            
            document.body.appendChild(form);
            form.submit();
        }
        
        function recalculateTotals() {
            let newTotal = 0;
            
            orderItems.forEach((item, index) => {
                item.subtotal = item.price * item.quantity;
                newTotal += item.subtotal;
                
                const subtotalElement = document.getElementById(`subtotal-${index}`);
                if (subtotalElement) {
                    subtotalElement.textContent = formatRupiah(item.subtotal);
                }
            });
            
            totalPrice = newTotal;
            document.getElementById('total-price').textContent = formatRupiah(totalPrice);
        }

        // Tampilkan pesan sukses/error jika ada
        @if(session('success'))
            showToast('{{ session('success') }}');
        @endif

        @if(session('error'))
            showToast('{{ session('error') }}');
        @endif
    </script>
</body>
</html>