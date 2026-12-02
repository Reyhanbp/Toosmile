<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('home_page_settings', function (Blueprint $table) {
            $table->id();
            $table->string('hero_eyebrow', 180);
            $table->string('hero_title', 255);
            $table->text('hero_description');
            $table->string('hero_image_path')->nullable();
            $table->string('services_heading', 255);
            $table->string('doctors_heading', 255);
            $table->string('promotion_heading', 255);
            $table->string('articles_heading', 255);
            $table->string('reviews_heading', 255);
            $table->string('about_heading', 255);
            $table->string('cta_heading', 255);
            $table->text('cta_description');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('home_page_settings');
    }
};
