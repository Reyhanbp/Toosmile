<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('doctor_page_settings', function (Blueprint $table) {
            $table->id();
            $table->string('hero_eyebrow', 100);
            $table->string('hero_title', 180);
            $table->text('hero_description');
            $table->string('section_eyebrow', 120);
            $table->string('section_title', 180);
            $table->string('hero_background', 30)->default('white');
            $table->string('content_background', 30)->default('light-blue');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doctor_page_settings');
    }
};
