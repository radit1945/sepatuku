<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    /**
     * Properti ini mengizinkan kolom 'name' diisi secara massal.
     * Ini akan memperbaiki error MassAssignmentException yang kamu alami.
     */
    protected $fillable = ['name'];

    /**
     * Relasi: Satu kategori memiliki banyak produk.
     * Ini penting agar sistem filter (Men/Women/Kids) bisa bekerja menarik data produk.
     */
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}