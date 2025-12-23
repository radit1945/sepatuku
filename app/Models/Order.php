<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'total_price',
        'address',
        'discount',
        'status',
        'payment_method' // Wajib ditambahkan agar tidak error SQL 1364 lagi
    ];

    /**
     * Relasi ke User (Satu order milik satu user)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke OrderDetail (Satu order punya banyak produk detail)
     */
    public function orderDetails()
    {
        return $this->hasMany(OrderDetail::class);
    }
}