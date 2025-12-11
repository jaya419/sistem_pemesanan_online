<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Order;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Share data ke layout admin
        View::composer('layouts.admin', function ($view) {

            // PERBAIKAN: Hitung total pendapatan dari pesanan yang SUDAH BAYAR
            $totalRevenue = Order::where('status_bayar', 'sudah_bayar')
                ->sum('total_price');
            
            // Share data ke view
            $view->with([        
                'totalRevenue' => $totalRevenue
            ]);
        });
    }
}