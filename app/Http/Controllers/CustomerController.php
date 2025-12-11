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

    public function submitOrder(Request $request)
    {
        $validated = $request->validate([
            'table_id' => 'required|exists:tables,id',
            'customer_name' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.menu_id' => 'required|exists:menus,id',
            'items.*.quantity' => 'required|integer|min:1'
        ]);

        try {
            DB::beginTransaction();

            $table = Table::findOrFail($validated['table_id']);
            $customerName = $validated['customer_name'] ?? 'Tamu';        
            $recentActiveOrders = Order::where('table_id', $validated['table_id'])
                ->where(function($q) {
                    $q->where('status_bayar', 'belum_bayar')
                    ->orWhere('status_pesanan', 'menunggu');
                })
                ->where('created_at', '>=', now()->subHours(2))
                ->get();

            if ($recentActiveOrders->isNotEmpty()) {
                $isSameCustomer = $recentActiveOrders->contains(function($order) use ($customerName) {                    
                    $existingCustomerName = $order->customer_name ?? 'Tamu';
                    return $existingCustomerName === $customerName;
                });

                if (!$isSameCustomer) {                   
                }
            }

            $totalPrice = 0;
            $orderItems = [];

            foreach ($validated['items'] as $item) {
                $menu = Menu::findOrFail($item['menu_id']);
                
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

                $order = Order::create([
                'table_id' => $validated['table_id'],
                'session_id' => session()->getId(),
                'customer_name' => $customerName,
                'total_price' => $totalPrice,
                'status_bayar' => 'belum_bayar',
                'status_pesanan' => 'menunggu',
                'notes' => $validated['notes']
            ]);

            foreach ($orderItems as $item) {
                $order->orderItems()->create($item);
            }

            Table::where('id', $validated['table_id'])->update(['status' => 'occupied']);
            DB::commit();
            Session::forget('review_data');

            return redirect()->route('customer.success', ['order' => $order->id])
                ->with('success', 'Pesanan berhasil dibuat!');

        } catch (\Exception $e) {
            DB::rollback();
            \Log::error('Order Submit Error: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat memproses pesanan: ' . $e->getMessage())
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