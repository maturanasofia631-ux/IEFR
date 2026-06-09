<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'categories';
    protected $fillable = ['name'];

    // Una categoría tiene muchos productos
    public function products()
    {
        return $this->hasMany(Product::class, 'category_id');
    }
}