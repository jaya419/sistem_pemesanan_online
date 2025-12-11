<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Carbon\Carbon;

class ExportExcel implements FromArray, WithHeadings, WithTitle
{
    protected $ordersData;
    protected $date;
    protected $totalRevenue;

    public function __construct($ordersData)
    {
        $this->ordersData = $ordersData;
        $this->date = Carbon::today();
        $this->calculateTotalRevenue();
    }

    private function calculateTotalRevenue()
    {
        $this->totalRevenue = 0;
        foreach ($this->ordersData as $order) {
            if ($order['status_bayar'] === 'sudah_bayar') {
                $this->totalRevenue += $order['total_price'];
            }
        }
    }

    public function array(): array
    {
        $data = [];
        
        foreach ($this->ordersData as $order) {
            $hasItems = !empty($order['order_items']);
            
            if ($hasItems) {
                foreach ($order['order_items'] as $index => $item) {
                    $data[] = [
                        $index === 0 ? $order['id'] : '',
                        $index === 0 ? Carbon::parse($order['created_at'])->format('d/m/Y') : '',
                        $index === 0 ? Carbon::parse($order['created_at'])->format('H:i') : '',
                        $index === 0 ? $order['table_number'] : '',
                        $index === 0 ? $order['customer_name'] : '',
                        $index === 0 ? 'Rp ' . number_format($order['total_price'], 0, ',', '.') : '',
                        $index === 0 ? ($order['status_bayar'] === 'sudah_bayar' ? 'Sudah Bayar' : 'Belum Bayar') : '',
                        $item['menu_name'],
                        $item['quantity'],
                        'Rp ' . number_format($item['price'], 0, ',', '.'),
                        'Rp ' . number_format($item['subtotal'], 0, ',', '.'),
                    ];
                }
            } else {
                $data[] = [
                    $order['id'],
                    Carbon::parse($order['created_at'])->format('d/m/Y'),
                    Carbon::parse($order['created_at'])->format('H:i'),
                    $order['table_number'],
                    $order['customer_name'],
                    'Rp ' . number_format($order['total_price'], 0, ',', '.'),
                    $order['status_bayar'] === 'sudah_bayar' ? 'Sudah Bayar' : 'Belum Bayar',
                    '-', '-', '-', '-'
                ];
            }
        }
        
        $data[] = ['', '', '', '', '', '', '', '', '', '', ''];
        $data[] = [
            '', '', '', '', '', '',
            'TOTAL PENDAPATAN:',
            '', '', '',
            'Rp ' . number_format($this->totalRevenue, 0, ',', '.')
        ];
        
        return $data;
    }

    public function headings(): array
    {
        return [
            'ID Pesanan',
            'Tanggal Pesan', 
            'Waktu Pesan',
            'Nomor Meja',
            'Nama Pelanggan',
            'Total Harga',
            'Status Bayar',
            'Menu Dipesan',
            'Jumlah',
            'Harga per Item',
            'Subtotal'
        ];
    }

    public function title(): string
    {
        return 'Pesanan ' . $this->date->format('d-m-Y');
    }
}