<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\View;

class AdminController extends Controller
{
    public function __construct()
    {
        View::composer('layouts.admin', function ($view) {            
            $pendingOrders = Order::where('status_pesanan', 'menunggu')->count();
            $totalRevenue = Order::where('status_bayar', 'sudah_bayar')
                ->sum('total_price');

            $recentOrders = Order::latest()->limit(50)->get();
            $paginatedOrders = $recentOrders->take(10);
            $latestOrderId = $recentOrders->max('id') ?? 0;
            $totalOrdersCount = $recentOrders->count();

            $view->with([
                'pendingOrders' => $pendingOrders,
                'totalRevenue' => $totalRevenue,
                'paginatedOrders' => $paginatedOrders,
                'latestOrderId' => $latestOrderId,
                'totalOrdersCount' => $totalOrdersCount
            ]);
        });
    } 
}