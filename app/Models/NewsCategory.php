<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NewsCategory extends Model
{
    protected $fillable = [
        'name', 'name_en', 'name_jp',
        'slug', 'is_active', 'order'
    ];
        
    // Relationship: bir categoryda bir nechta yangilik bo‘lishi mumkin
    public function news()
    {
        return $this->hasMany(News::class, 'category_id');
    }
}
