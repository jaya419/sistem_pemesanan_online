<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Table extends Model
{

    const STATUS_AVAILABLE = 'available';
    const STATUS_OCCUPIED = 'occupied'; 
    const STATUS_RESERVED = 'reserved';
    
    public function canAcceptNewCustomer()
    {
        return $this->status === self::STATUS_AVAILABLE;
    }
    
    use HasFactory;

    protected $fillable = ['table_number', 'qr_code', 'status'];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }  
}