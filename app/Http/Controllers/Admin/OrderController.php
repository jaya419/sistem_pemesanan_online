<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Table;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use App\Exports\ExportExcel;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['table', 'orderItems.menu']);

        if ($request->has('status_pesanan') && $request->status_pesanan != '') {
            $query->where('status_pesanan', $request->status_pesanan);
        }

        if ($request->has('status_bayar') && $request->status_bayar != '') {
            $query->where('status_bayar', $request->status_bayar);
        }

        $orders = $query->latest()->get();

        $groupedOrders = $orders->groupBy(function($order) {
            return $order->table_id . '-' . $this->getSessionKey($order);
        })->map(function ($customerOrders) {

            $latestOrder = $customerOrders->sortByDesc('created_at')->first();
            $totalAllOrders = $customerOrders->sum('total_price');
            $orderCount = $customerOrders->count();
            $unpaidCount = $customerOrders->where('status_bayar', 'belum_bayar')->count();
            $paidCount = $customerOrders->where('status_bayar', 'sudah_bayar')->count();
            $waitingCount = $customerOrders->where('status_pesanan', 'menunggu')->count();
            $completedCount = $customerOrders->where('status_pesanan', 'selesai')->count();
            $latestOrder->total_all_orders = $totalAllOrders;
            $latestOrder->order_count = $orderCount;
            $latestOrder->unpaid_count = $unpaidCount;
            $latestOrder->paid_count = $paidCount;
            $latestOrder->waiting_count = $waitingCount;
            $latestOrder->completed_count = $completedCount;
            
            return $latestOrder;
        })->values();

        $page = $request->get('page', 1);
        $perPage = 15;
        $paginatedOrders = new \Illuminate\Pagination\LengthAwarePaginator(
            $groupedOrders->forPage($page, $perPage),
            $groupedOrders->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        if ($request->has('ajax')) {
            return response()->json([
                'total' => $groupedOrders->count(),
                'latest_id' => $orders->max('id') ?? 0,
            ]);
        }

        return view('admin.orders.index', compact('paginatedOrders'));
    }

    private function getSessionKey(Order $order)
    {
        $timeWindow = $order->created_at->format('Y-m-d-H');
        $customerKey = $order->customer_name ?? 'Tamu';
        return $timeWindow . '-' . $customerKey;
    }

    public function show(Order $order)
    {
        try {
            $order->load(['table', 'orderItems.menu']);        
            $sessionKey = $this->getSessionKey($order);    
            $latestOrder = Order::where('table_id', $order->table_id)
                ->with(['orderItems.menu', 'table'])
                ->get()
                ->filter(function($ord) use ($sessionKey) {
                    return $this->getSessionKey($ord) === $sessionKey;
                })
                ->sortByDesc('created_at')
                ->first();

            if ($latestOrder && $latestOrder->id != $order->id) {
                $order = $latestOrder;
                $order->load(['table', 'orderItems.menu']);
            }

            $otherOrders = Order::where('table_id', $order->table_id)
                ->with(['orderItems.menu', 'table'])
                ->get()
                ->filter(function($ord) use ($sessionKey, $order) {
                    return $this->getSessionKey($ord) === $sessionKey && $ord->id != $order->id;
                })
                ->sortByDesc('created_at')
                ->values();

            $totalUnpaidOrders = $otherOrders->where('status_bayar', 'belum_bayar')->count();
            $hasPaidOrders = $otherOrders->where('status_bayar', 'sudah_bayar')->count() > 0;

            return view('admin.orders.show', compact('order', 'otherOrders', 'totalUnpaidOrders', 'hasPaidOrders'));

        } catch (\Exception $e) {
            return $this->showFallback($order);
        }
    }

    private function showFallback(Order $order)
    {
        $order->load(['table', 'orderItems.menu']);
        $otherOrders = Order::where('table_id', $order->table_id)
            ->where('customer_name', $order->customer_name)
            ->where('id', '!=', $order->id)
            ->with(['orderItems.menu', 'table'])
            ->latest()
            ->get();

        $totalUnpaidOrders = $otherOrders->where('status_bayar', 'belum_bayar')->count();
        $hasPaidOrders = $otherOrders->where('status_bayar', 'sudah_bayar')->count() > 0;

        return view('admin.orders.show', compact('order', 'otherOrders', 'totalUnpaidOrders', 'hasPaidOrders'));
    }

    public function getKitchenReceiptData(Order $order)
    {
        try {
            $order->load(['table', 'orderItems.menu']);
            $receiptData = [
                'id' => $order->id,
                'customer_name' => $order->customer_name,
                'total_price' => $order->total_price,
                'status_bayar' => $order->status_bayar,
                'status_pesanan' => $order->status_pesanan,
                'created_at' => $order->created_at,
                'notes' => $order->notes,
                'table' => [
                    'table_number' => $order->table->table_number
                ],
                'order_items' => $order->orderItems->map(function ($item) {
                    return [
                        'menu' => [
                            'name' => $item->menu->name
                        ],
                        'quantity' => $item->quantity,
                        'price' => $item->price,
                        'subtotal' => $item->subtotal,
                        'notes' => $item->notes
                    ];
                })->toArray()
            ];

            return response()->json([
                'success' => true,
                'order' => $receiptData
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function updatePaymentStatus(Request $request, Order $order)
    {
        try {
            $validated = $request->validate([
                'status_bayar' => 'required|in:belum_bayar,sudah_bayar'
            ]);

            $order->update([
                'status_bayar' => $validated['status_bayar']
            ]);

            $this->updateTableStatus($order->table);

            return response()->json([
                'success' => true,
                'message' => 'Status pembayaran berhasil diperbarui!',
                'status_bayar' => $order->status_bayar,
                'table_status' => $order->table->fresh()->status
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function updateOrderStatus(Request $request, Order $order)
    {
        try {
            $validated = $request->validate([
                'status_pesanan' => 'required|in:menunggu,selesai'
            ]);

            $order->update([
                'status_pesanan' => $validated['status_pesanan']
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Status pesanan berhasil diperbarui!',
                'status_pesanan' => $order->status_pesanan
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function resetPayment(Request $request, Order $order)
    {
        try {
            DB::beginTransaction();
            $paidOrders = Order::where('table_id', $order->table_id)
                ->where('customer_name', $order->customer_name)
                ->where('status_bayar', 'sudah_bayar')
                ->get();

            $resetCount = 0;
            foreach ($paidOrders as $paidOrder) {
                $paidOrder->update([
                    'status_bayar' => 'belum_bayar'
                ]);
                $resetCount++;
            }

            $this->updateTableStatus($order->table);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => $resetCount . ' pesanan dari ' . ($order->customer_name ?? 'Tamu') . ' berhasil direset!',
                'status_bayar' => 'belum_bayar',
                'table_status' => $order->table->fresh()->status,
                'reset_count' => $resetCount
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    private function updateTableStatus(Table $table)
    {
        $unpaidOrdersCount = Order::where('table_id', $table->id)
            ->where('status_bayar', 'belum_bayar')
            ->count();

        if ($unpaidOrdersCount > 0) {
            $table->update(['status' => 'occupied']);
        } else {
            $table->update(['status' => 'available']);
        }
    }

    public function getReceiptData(Order $order)
    {
        try {
            $order->load(['table', 'orderItems.menu']);
            $receiptData = [
                'id' => $order->id,
                'customer_name' => $order->customer_name,
                'total_price' => $order->total_price,
                'status_bayar' => $order->status_bayar,
                'created_at' => $order->created_at,
                'table' => [
                    'table_number' => $order->table->table_number
                ],
                'order_items' => $order->orderItems->map(function ($item) {
                    return [
                        'menu' => [
                            'name' => $item->menu->name
                        ],
                        'quantity' => $item->quantity,
                        'price' => $item->price,
                        'subtotal' => $item->subtotal,
                        'notes' => $item->notes
                    ];
                })->toArray()
            ];

            return response()->json([
                'success' => true,
                'order' => $receiptData
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function resetTodayOrders(Request $request)
    {
        try {
            DB::beginTransaction();

            $today = Carbon::today();
            Log::info('Starting reset today orders for date: ' . $today);

            $todayOrders = Order::with(['table', 'orderItems.menu'])
                ->whereDate('created_at', $today)
                ->orderBy('created_at', 'desc')
                ->get();

            Log::info('Found ' . $todayOrders->count() . ' orders for today');

            if ($todayOrders->isEmpty()) {
                Log::info('No orders found for today');
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak ada pesanan hari ini untuk direset!'
                ], 400);
            }

            try {
                $fileName = 'data-pesanan-' . $today->format('Y-m-d') . '-' . time() . '.xlsx';
                $exportData = $todayOrders->map(function($order) {
                    return [
                        'id' => $order->id,
                        'created_at' => $order->created_at,
                        'table_number' => $order->table->table_number,
                        'customer_name' => $order->customer_name ?? 'Tamu',
                        'total_price' => $order->total_price,
                        'status_bayar' => $order->status_bayar,
                        'order_items' => $order->orderItems->map(function($item) {
                            return [
                                'menu_name' => $item->menu->name,
                                'quantity' => $item->quantity,
                                'price' => $item->price,
                                'subtotal' => $item->subtotal,
                            ];
                        })->toArray()
                    ];
                });

                $export = new ExportExcel($exportData);
                Log::info('Exporting to file: ' . $fileName);

                $exportPath = 'exports/';
                if (!Storage::disk('public')->exists($exportPath)) {
                    Storage::disk('public')->makeDirectory($exportPath);
                }

                $filePath = $exportPath . $fileName;
                Excel::store($export, $filePath, 'public');
                
                Log::info('File exported successfully: ' . $filePath);
            } catch (\Exception $exportError) {
                Log::error('Export failed: ' . $exportError->getMessage());
                throw new \Exception('Gagal mengekspor data ke Excel: ' . $exportError->getMessage());
            }

            $deletedCount = Order::whereDate('created_at', $today)->delete();
            Log::info('Deleted ' . $deletedCount . ' orders');
            DB::commit();
            Log::info('Reset today orders completed successfully');

            return response()->json([
                'success' => true,
                'message' => $deletedCount . ' pesanan hari ini berhasil direset! Data telah disimpan ke file Excel.',
                'deleted_count' => $deletedCount,
                'file_name' => $fileName
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Reset Today Orders error: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function downloadTodayExport(Request $request)
    {
        try {
            $today = Carbon::today();
            
            $todayOrders = Order::with(['table', 'orderItems.menu'])
                ->whereDate('created_at', $today)
                ->orderBy('created_at', 'desc')
                ->get();

            if ($todayOrders->isEmpty()) {
                return redirect()->route('admin.orders.index')
                    ->with('error', 'Tidak ada data pesanan hari ini untuk diexport!');
            }

            $exportData = $todayOrders->map(function($order) {
                return [
                    'id' => $order->id,
                    'created_at' => $order->created_at,
                    'table_number' => $order->table->table_number,
                    'customer_name' => $order->customer_name ?? 'Tamu',
                    'total_price' => $order->total_price,
                    'status_bayar' => $order->status_bayar,
                    'order_items' => $order->orderItems->map(function($item) {
                        return [
                            'menu_name' => $item->menu->name,
                            'quantity' => $item->quantity,
                            'price' => $item->price,
                            'subtotal' => $item->subtotal,
                        ];
                    })->toArray()
                ];
            });

            $export = new ExportExcel($exportData);
            
            return Excel::download($export, 'data-pesanan-' . $today->format('Y-m-d') . '.xlsx');

        } catch (\Exception $e) {
            Log::error('Download today export error: ' . $e->getMessage());
            return redirect()->route('admin.orders.index')
                ->with('error', 'Terjadi kesalahan saat mengekspor data: ' . $e->getMessage());
        }
    }
}