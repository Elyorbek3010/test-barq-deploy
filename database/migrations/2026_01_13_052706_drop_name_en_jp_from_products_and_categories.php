<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public $withinTransaction = false;

    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['name_en', 'name_jp']);
        });

        Schema::table('product_categories', function (Blueprint $table) {
            $table->dropColumn(['name_en', 'name_jp']);
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('name_en')->nullable();
            $table->string('name_jp')->nullable();
        });

        Schema::table('product_categories', function (Blueprint $table) {
            $table->string('name_en')->nullable();
            $table->string('name_jp')->nullable();
        });
    }
};
