<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Menu;
use App\Models\Table;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalOrders = Order::count();
        $unpaidOrders = Order::where('status_bayar', 'belum_bayar')->count();
        $totalRevenue = Order::where('status_bayar', 'sudah_bayar')->sum('total_price');
        $activeOrders = Order::where('status_pesanan', 'menunggu')->count();
        $totalMenus = Menu::where('is_available', true)->count();
        $totalTables = Table::count();
        $todayOrders = Order::whereDate('created_at', today())->count();
        $todayRevenue = Order::where('status_bayar', 'sudah_bayar')
            ->whereDate('created_at', today())
            ->sum('total_price');

        return view('admin.dashboard', compact(
            'totalOrders',
            'unpaidOrders',
            'totalRevenue',
            'activeOrders',
            'totalMenus',
            'totalTables',
            'todayOrders',
            'todayRevenue'
        ));
    }
}