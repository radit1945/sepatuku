<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasFactory;

    // Mengizinkan semua kolom diisi kecuali 'id'
    protected $guarded = ['id'];

    /**
     * Relasi ke model Category
     */
    public function category(): BelongsTo
    {
        // Gunakan nama 'category' (singular) agar lebih standar untuk BelongsTo
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }
}