<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'quantity',
        'price',
        'user_id',
        'category_id',
    ];

    /**
     * Relasi ke pembuat produk (User)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relasi ke kategori produk
     */
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');   
    }
}