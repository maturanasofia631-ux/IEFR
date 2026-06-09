<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';
    protected $fillable = ['name', 'price', 'category_id'];

    // Un producto pertenece a una categoría
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
}