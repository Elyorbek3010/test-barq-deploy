<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'name_en',
        'name_jp',
        'description',
        'description_en',
        'description_jp',
        'slug'
    ];

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
