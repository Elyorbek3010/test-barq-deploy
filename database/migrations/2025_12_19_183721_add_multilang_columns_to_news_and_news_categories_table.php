<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public $withinTransaction = false;

    public function up(): void
    {
        // News table
        Schema::table('news', function (Blueprint $table) {
            $table->string('title_en')->nullable()->after('title');
            $table->string('title_jp')->nullable()->after('title_en');
            $table->string('body_path_en')->nullable()->after('body_path');
            $table->string('body_path_jp')->nullable()->after('body_path_en');
        });

        // NewsCategory table
        Schema::table('news_categories', function (Blueprint $table) {
            $table->string('name_en')->nullable()->after('name');
            $table->string('name_jp')->nullable()->after('name_en');
        });
    }

    public function down(): void
    {
        Schema::table('news', function (Blueprint $table) {
            $table->dropColumn(['title_en', 'title_jp', 'body_path_en', 'body_path_jp']);
        });

        Schema::table('news_categories', function (Blueprint $table) {
            $table->dropColumn(['name_en', 'name_jp']);
        });
    }
};
