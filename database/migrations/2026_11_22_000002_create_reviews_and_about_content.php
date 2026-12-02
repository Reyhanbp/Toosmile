<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->string('reviewer_name', 150);
            $table->string('reviewer_label', 120)->default('Pasien Toosmile');
            $table->text('content');
            $table->unsignedTinyInteger('rating')->default(5);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
        DB::table('reviews')->insert([
            ['reviewer_name' => 'Rina A.', 'reviewer_label' => 'Pasien Toosmile', 'content' => 'Dokternya ramah dan menjelaskan proses scaling dengan jelas. Kliniknya bersih dan nyaman.', 'rating' => 5, 'is_active' => true],
            ['reviewer_name' => 'Bima P.', 'reviewer_label' => 'Pasien Toosmile', 'content' => 'Saya merasa lebih tenang saat konsultasi. Semua pilihan perawatan dijelaskan dengan baik.', 'rating' => 5, 'is_active' => true],
            ['reviewer_name' => 'Sari M.', 'reviewer_label' => 'Pasien Toosmile', 'content' => 'Proses booking mudah dan staf membantu saya memilih jadwal yang sesuai.', 'rating' => 5, 'is_active' => true],
        ]);

        Schema::create('review_page_settings', function (Blueprint $table) {
            $table->id(); $table->string('hero_eyebrow', 120); $table->string('hero_title', 255); $table->text('hero_description');
            $table->string('hero_background', 30)->default('white'); $table->string('hero_image_path')->nullable();
            $table->string('section_eyebrow', 120); $table->string('section_title', 255); $table->string('section_background', 30)->default('light-blue');
            $table->string('cta_title', 255); $table->text('cta_description'); $table->timestamps();
        });

        Schema::create('about_page_settings', function (Blueprint $table) {
            $table->id(); $table->string('hero_eyebrow', 120); $table->string('hero_title', 255); $table->text('hero_description');
            $table->string('hero_background', 30)->default('white'); $table->string('hero_image_path')->nullable(); $table->string('section_background', 30)->default('light-blue');
            $table->string('intro_eyebrow', 120); $table->string('intro_title', 255); $table->text('intro_description'); $table->string('cta_label', 120); $table->string('values_title', 255); $table->timestamps();
        });
        Schema::create('about_values', function (Blueprint $table) {
            $table->id(); $table->string('title', 180); $table->text('description')->nullable(); $table->unsignedInteger('sort_order')->default(0); $table->boolean('is_active')->default(true); $table->timestamps();
        });
        DB::table('about_values')->insert([
            ['title' => 'Penjelasan perawatan yang terbuka dan mudah dipahami.', 'description' => null, 'sort_order' => 1, 'is_active' => true],
            ['title' => 'Lingkungan klinik yang bersih, steril, dan nyaman.', 'description' => null, 'sort_order' => 2, 'is_active' => true],
            ['title' => 'Rencana perawatan personal berdasarkan hasil pemeriksaan dokter.', 'description' => null, 'sort_order' => 3, 'is_active' => true],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('about_values'); Schema::dropIfExists('about_page_settings');
        Schema::dropIfExists('review_page_settings'); Schema::dropIfExists('reviews');
    }
};
