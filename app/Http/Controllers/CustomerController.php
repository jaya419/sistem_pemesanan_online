<?php

namespace App\Http\Controllers;

use App\Models\Table;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class CustomerController extends Controller
{
    public function order(Request $request, $table)
    {
        $tableData = Table::findOrFail($table);
        $menus = Menu::orderBy('category')
            ->orderBy('name')
            ->get();

        return view('customer.order', compact('tableData', 'menus'));
    }

    public function reviewOrder(Request $request)
    {
        $validated = $request->validate([
            'table_id' => 'required|exists:tables,id',
            'items' => 'required|array|min:1',
            'items.*.menu_id' => 'required|exists:menus,id',
            'items.*.quantity' => 'required|integer|min:1'
        ]);

        $tableData = Table::findOrFail($validated['table_id']);
        $orderItems = [];
        $totalPrice = 0;

        foreach ($validated['items'] as $item) {
            $menu = Menu::findOrFail($item['menu_id']);
            
            if (!$menu->is_available) {
                return redirect()->route('customer.order', $tableData->id)
                    ->with('error', "Menu {$menu->name} sedang tidak tersedia. Silakan pilih menu lain.")
                    ->withInput();
            }
            
            $subtotal = $menu->price * $item['quantity'];
            $totalPrice += $subtotal;

            $orderItems[] = [
                'menu' => $menu,
                'quantity' => $item['quantity'],
                'price' => $menu->price,
                'subtotal' => $subtotal
            ];
        }

        Session::put('review_data', [
            'tableData' => $tableData,
            'orderItems' => $orderItems,
            'totalPrice' => $totalPrice
        ]);

        return view('customer.review', compact('tableData', 'orderItems', 'totalPrice'));
    }

    public function myOrders()
    {
        $sessionId = session()->getId();
        
        // Ambil semua pesanan dengan session_id yang sama
        $orders = Order::with(['table', 'orderItems.menu'])
            ->where('session_id', $sessionId)
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('customer.my-orders', compact('orders'));
    }

    public function showReview(Request $request)
    {        
        $reviewData = Session::get('review_data');
        
        if (!$reviewData) {
            return redirect()->route('customer.order', ['table' => 1])
                ->with('error', 'Tidak ada data pesanan untuk direview. Silakan buat pesanan terlebih dahulu.');
        }

        $tableData = $reviewData['tableData'];
        $orderItems = $reviewData['orderItems'];
        $totalPrice = $reviewData['totalPrice'];

        return view('customer.review', compact('tableData', 'orderItems', 'totalPrice'));
    }

    public function destroy($order)
{
    try {
        DB::beginTransaction();
        
        $order = Order::with('orderItems')->findOrFail($order);
        
        // Validasi: Hanya bisa hapus pesanan dengan status belum bayar dan menunggu
        if ($order->status_bayar != 'belum_bayar' || $order->status_pesanan != 'menunggu') {
            return redirect()->route('customer.my-orders')
                ->with('error', 'Hanya pesanan dengan status Menunggu yang dapat dihapus.');
        }
        
        // Validasi: Pastikan order milik session yang sama
        if ($order->session_id != session()->getId()) {
            return redirect()->route('customer.my-orders')
                ->with('error', 'Anda tidak memiliki izin untuk menghapus pesanan ini.');
        }
        
        // Simpan table_id untuk update status meja nanti
        $tableId = $order->table_id;
        
        // Hapus order items terlebih dahulu
        $order->orderItems()->delete();
        
        // Hapus order
        $order->delete();
        
        // Cek apakah masih ada pesanan aktif di meja yang sama
        $activeOrders = Order::where('table_id', $tableId)
            ->where(function($q) {
                $q->where('status_bayar', 'belum_bayar')
                  ->orWhere('status_pesanan', 'menunggu')
                  ->orWhere('status_pesanan', 'diproses');
            })
            ->exists();
        
        // Jika tidak ada pesanan aktif, update status meja menjadi available
        if (!$activeOrders) {
            Table::where('id', $tableId)->update(['status' => 'available']);
        }
        
        DB::commit();
        
        return redirect()->route('customer.my-orders')
            ->with('success', 'Pesanan berhasil dihapus.');
            
    } catch (\Exception $e) {
        DB::rollback();
        \Log::error('Delete Order Error: ' . $e->getMessage());
        
        return redirect()->route('customer.my-orders')
            ->with('error', 'Terjadi kesalahan saat menghapus pesanan.');
    }
}


    public function submitOrder(Request $request)
{
    $validated = $request->validate([
        'table_id' => 'required|exists:tables,id',
        'customer_name' => [
            'nullable',
            'string',
            'max:255',
            'regex:/^[a-zA-Z\s]+$/' // Hanya huruf dan spasi
        ],
        'notes' => 'nullable|string',
        'items' => 'required|array|min:1',
        'items.*.menu_id' => 'required|exists:menus,id',
        'items.*.quantity' => 'required|integer|min:1'
    ], [
        'customer_name.regex' => 'Nama pelanggan hanya boleh mengandung huruf dan spasi.'
    ]);

    try {
        DB::beginTransaction();

        $table = Table::findOrFail($validated['table_id']);
        $customerName = $validated['customer_name'] ?? 'Tamu';
        
        // Cek apakah ada pesanan aktif dalam 2 jam terakhir
        $recentActiveOrders = Order::where('table_id', $validated['table_id'])
            ->where(function($q) {
                $q->where('status_bayar', 'belum_bayar')
                  ->orWhere('status_pesanan', 'menunggu');
            })
            ->where('created_at', '>=', now()->subHours(2))
            ->get();

        // Jika ada pesanan aktif, cek apakah customer sama
        if ($recentActiveOrders->isNotEmpty()) {
            $isSameCustomer = $recentActiveOrders->contains(function($order) use ($customerName) {                    
                $existingCustomerName = $order->customer_name ?? 'Tamu';
                return $existingCustomerName === $customerName;
            });

            if (!$isSameCustomer) {
                // Optional: Tambahkan logic jika customer berbeda
                // Bisa redirect dengan warning atau tetap lanjutkan
                \Log::info('Different customer ordering at same table', [
                    'table_id' => $validated['table_id'],
                    'existing_customers' => $recentActiveOrders->pluck('customer_name'),
                    'new_customer' => $customerName
                ]);
            }
        }

        $totalPrice = 0;
        $orderItems = [];

        // Hitung total harga dan siapkan items
        foreach ($validated['items'] as $item) {
            $menu = Menu::findOrFail($item['menu_id']);
            
            // Cek ketersediaan menu
            if (!$menu->is_available) {
                DB::rollback();
                return redirect()->back()
                    ->with('error', "Menu {$menu->name} sedang tidak tersedia. Silakan pilih menu lain.")
                    ->withInput();
            }
            
            $subtotal = $menu->price * $item['quantity'];
            $totalPrice += $subtotal;

            $orderItems[] = [
                'menu_id' => $menu->id,
                'quantity' => $item['quantity'],
                'price' => $menu->price,
                'subtotal' => $subtotal
            ];
        }

        // Buat order baru
        $order = Order::create([
            'table_id' => $validated['table_id'],
            'session_id' => session()->getId(),
            'customer_name' => $customerName,
            'total_price' => $totalPrice,
            'status_bayar' => 'belum_bayar',
            'status_pesanan' => 'menunggu',
            'notes' => $validated['notes'] ?? null
        ]);

        // Simpan order items
        foreach ($orderItems as $item) {
            $order->orderItems()->create($item);
        }

        // Update status meja menjadi occupied
        Table::where('id', $validated['table_id'])->update(['status' => 'occupied']);
        
        // Simpan table_id ke session untuk digunakan di halaman my-orders
        session(['current_table' => $validated['table_id']]);
        
        // Commit transaksi
        DB::commit();
        
        // Hapus data review dari session
        Session::forget('review_data');

        // Redirect ke halaman sukses
        return redirect()->route('customer.success', ['order' => $order->id])
            ->with('success', 'Pesanan berhasil dibuat!');

    } catch (\Exception $e) {
        DB::rollback();
        \Log::error('Order Submit Error: ' . $e->getMessage());
        \Log::error('Order Submit Stack Trace: ' . $e->getTraceAsString());
        
        return redirect()->back()
            ->with('error', 'Terjadi kesalahan saat memproses pesanan. Silakan coba lagi.')
            ->withInput();
    }
}

    public function checkActiveOrders(Table $table)
    {
        $activeOrders = Order::where('table_id', $table->id)
            ->where('status_bayar', 'belum_bayar')
            ->where('created_at', '>=', now()->subHours(2))
            ->exists();

        return response()->json([
            'has_active_orders' => $activeOrders,
            'table_number' => $table->table_number
        ]);
    }

    public function checkTableStatus($tableId)
    {
        $table = Table::findOrFail($tableId);
        
        $activeOrders = Order::where('table_id', $tableId)
            ->where(function($q) {
                $q->where('status_bayar', 'belum_bayar')
                ->orWhere('status_pesanan', 'menunggu');
            })
            ->where('created_at', '>=', now()->subHours(2))
            ->get();

        return response()->json([
            'table_number' => $table->table_number,
            'has_active_orders' => $activeOrders->isNotEmpty(),
            'active_customers' => $activeOrders->pluck('customer_name')->unique()->values(),
            'table_status' => $table->status
        ]);
    }

    public function success($order)
    {
        $orderData = Order::with(['table', 'orderItems.menu'])->findOrFail($order);
        return view('customer.success', compact('orderData'));
    }

    public function checkStatus($order)
    {
        $orderData = Order::with(['table', 'orderItems.menu'])->findOrFail($order);
        return view('customer.status', compact('orderData'));
    }
}