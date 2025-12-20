<?php

// database/migrations/2025_12_19_000000_create_news_categories_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public $withinTransaction = false;
    
    public function up(): void
    {
        Schema::create('news_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // Category nomi
            $table->string('slug')->unique(); // URL uchun slug
            $table->boolean('is_active')->default(true); // faol/inactive
            $table->integer('order')->default(0); // tartib
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('news_categories');
    }
};
