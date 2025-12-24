<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public $withinTransaction = false;

    public function up(): void
    {
        Schema::create('vacancies', function (Blueprint $table) {
            $table->id();

            // Multilingual title
            $table->string('title');
            $table->string('title_en');
            $table->string('title_jp');

            // URL slug
            $table->string('slug')->unique();

            // Description (.md fayl R2 ga saqlanadi)
            $table->string('description');
            $table->string('description_en')->nullable();
            $table->string('description_jp')->nullable();

            // Currency
            $table->enum('currency', ['UZS', 'USD', 'JPY']);

            // Salary
            $table->integer('min_salary');
            $table->integer('max_salary');

            // Status
            $table->enum('status', ['Active', 'Inactive', 'Closed'])->default('Active');

            // Experience
            $table->enum('experience', ['No experience', '1-3 years', '3-6 years', 'More than 6 years']);

            // Education
            $table->enum('education', ['Not required', 'Secondary', 'Higher']);

            // Type of employment
            $table->enum('type_employment', ['Full', 'Part-time', 'Project']);

            // Format of employment
            $table->enum('format_employment', ["Employers location", 'Remote', 'Hybrid', 'Travel']);

            // Internship
            $table->boolean('internship')->default(false);

            // Location (O‘zbekiston hududlari + Remote + Other)
            $table->enum('location', [
                'Andijan',
                'Bukhara',
                'Fergana',
                'Jizzakh',
                'Karakalpakstan',
                'Kashkadarya',
                'Khorezm',
                'Navoi',
                'Namangan',
                'Samarkand',
                'Sirdarya',
                'Surkhandarya',
                'Tashkent',
                'Tashkent City',
                'Remote',
                'Other'
            ])->default('Remote');

            // Category foreign key
            $table->foreignId('category_id')
                ->constrained('vacancy_categories')
                ->onDelete('cascade');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vacancies');
    }
};
