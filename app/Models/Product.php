<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Tambahkan ini agar bisa di-input lewat API
    protected $fillable = [
        'name',
        'price',
        'stock',
        'sku',
    ];
}