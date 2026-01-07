<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public $withinTransaction = false;

    public function up(): void
    {
        // product_categories ga ustunlar qo'shish
        Schema::table('product_categories', function (Blueprint $table) {
            $table->string('name_en')->after('id');
            $table->string('name_jp')->after('name_en');
            $table->text('description')->nullable()->after('name_jp');
            $table->text('description_en')->nullable()->after('name_jp');
            $table->text('description_jp')->nullable()->after('name_jp');
        });

        // products ga ustunlar qo'shish
        Schema::table('products', function (Blueprint $table) {
            $table->string('name_en')->after('category_id');
            $table->string('name_jp')->after('name_en');
            $table->text('description_en')->after('name_jp');
            $table->text('description_jp')->after('description_en');
        });
    }

    public function down(): void
    {
        // product_categories dan ustunlarni o'chirish
        Schema::table('product_categories', function (Blueprint $table) {
            $table->dropColumn(['name_en', 'name_jp', 'description', 'description_en', 'description_jp']);
        });

        // products dan ustunlarni o'chirish
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['name_en', 'name_jp', 'description_en', 'description_jp']);
        });
    }
};
