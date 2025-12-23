<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderDetail extends Model
{
    use HasFactory;

    // Mengizinkan semua kolom diisi kecuali 'id'
    protected $guarded = ['id'];

    /**
     * Relasi ke Order
     * Menghubungkan detail ini kembali ke data order utamanya
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Relasi ke Product
     * Penting agar kita bisa menampilkan Nama Produk atau Foto Produk 
     * di halaman riwayat pesanan/admin.
     */
    public function products()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}