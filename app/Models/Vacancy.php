<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vacancy extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'title_en',
        'title_jp',
        'slug',
        'description',
        'description_en',
        'description_jp',
        'currency',
        'min_salary',
        'max_salary',
        'status',
        'experience',
        'education',
        'type_employment',
        'format_employment',
        'internship',
        'location',
        'category_id',
    ];

    // Relationship bilan category
    public function category()
    {
        return $this->belongsTo(VacancyCategory::class, 'category_id');
    }
}
