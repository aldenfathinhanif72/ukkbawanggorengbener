<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'description', 'price', 'stock', 'sold', 'variant', 'image',
    ];

    // Tambahkan method ini
    public function isOutOfStock()
    {
        return $this->stock <= 0;
    }
}