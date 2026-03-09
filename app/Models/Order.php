<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'table_id',
        'session_id',
        'customer_name',
        'total_price',
        'status_pesanan',
        'status_bayar',
        'notes'
    ];

    protected $casts = [
        'total_price' => 'decimal:2'
    ];

    public function table()
    {
        return $this->belongsTo(Table::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

     public function scopeActiveCustomer($query, $tableId)
    {
        return $query->where('table_id', $tableId)
            ->where(function($q) {
                $q->where('status_bayar', 'belum_bayar')
                  ->orWhere('status_pesanan', 'menunggu');
            })
            ->latest()
            ->first();
    }

    public function scopeActiveOrders($query, $tableId)
    {
        return $query->where('table_id', $tableId)
            ->where(function($q) {
                $q->where('status_bayar', 'belum_bayar')
                  ->orWhere('status_pesanan', 'menunggu');
            })
            ->get();
    }
}