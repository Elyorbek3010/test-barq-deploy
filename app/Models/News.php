<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    protected $fillable = [
        'title', 'title_en', 'title_jp',
        'slug',
        'image_url',
        'body_path', 'body_path_en', 'body_path_jp',
        'published_at',
        'category_id',
    ];

    public function category()
    {
        return $this->belongsTo(NewsCategory::class, 'category_id');
    }
}
