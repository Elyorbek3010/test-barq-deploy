<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category_id',
        'description',
        'slug',
        'base_price',
    ];

    // Category bilan relation
    public function productCategory()
    {
        return $this->belongsTo(ProductCategory::class);
    }

    // Agar specs bilan bog‘lash kerak bo‘lsa
    // public function productSpecs()
    // {
    //     return $this->hasMany(ProductSpec::class);
    // }

    // // Variants
    // public function productVariants()
    // {
    //     return $this->hasMany(ProductVariant::class);
    // }
}
