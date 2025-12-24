<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VacancyCategory extends Model
{
    use HasFactory;

    // Fillable maydonlar
    protected $fillable = [
        'name',
        'name_en',
        'name_jp',
        'description',
        'description_en',
        'description_jp',
        'slug'
    ];

    /**
     * Har bir kategoriya bir nechta vakansiyaga ega bo'lishi mumkin
     */
    public function vacancies()
    {
        return $this->hasMany(Vacancy::class, 'category_id');
    }
}
